<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Notifications\OrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout()
    {
        $buyNow = session('buy_now');

        if ($buyNow) {
            $product = Product::with('umkm')->findOrFail($buyNow['product_id']);

            if ($product->status !== 'active' || $product->stock < $buyNow['quantity']) {
                return redirect()->route('cart.index')
                    ->with('error', 'Produk tidak tersedia atau stok tidak mencukupi.');
            }

            $virtualCart = new Cart([
                'product_id' => $product->id,
                'quantity' => $buyNow['quantity'],
            ]);

            $virtualCart->setRelation('product', $product);
            $carts = collect([$virtualCart]);
        } else {
            $carts = Cart::with('product.umkm')
                ->where('user_id', Auth::id())
                ->get();
        }

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kosong.');
        }

        foreach ($carts as $cart) {
            if (! $cart->product || $cart->product->status !== 'active') {
                return redirect()->route('cart.index')
                    ->with('error', 'Ada produk yang sudah tidak tersedia.');
            }
        }

        $subtotal = $carts->sum(
            fn ($cart) => $cart->product->price * $cart->quantity
        );

        return view('orders.checkout', [
            'carts' => $carts,
            'subtotal' => $subtotal,
            'user' => Auth::user(),
        ]);
    }

    public function process(Request $req)
    {
        if ($req->session()->pull('checkout_submitted', false)) {
            return redirect()->route('orders.index')
                ->with('error', 'Pesanan sudah diproses.');
        }

        $validated = $req->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_area' => 'required|in:tanjungpinang,kijang,bintan_lainnya,luar_daerah',
            'payment_method' => 'required|in:cod,bank_transfer,qris',
            'notes' => 'nullable|string',
        ]);

        $shippingCosts = [
            'tanjungpinang' => 0,
            'kijang' => 10000,
            'bintan_lainnya' => 15000,
            'luar_daerah' => 30000,
        ];

        $shippingCost = $shippingCosts[$validated['shipping_area']];

        try {
            $order = DB::transaction(function () use ($validated, $shippingCost) {
                $buyNow = session('buy_now');

                if ($buyNow) {
                    $product = Product::whereKey($buyNow['product_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $virtualCart = new Cart([
                        'product_id' => $product->id,
                        'quantity' => (int) $buyNow['quantity'],
                    ]);

                    $virtualCart->setRelation('product', $product);
                    $carts = collect([$virtualCart]);
                } else {
                    $cartRows = Cart::where('user_id', Auth::id())
                        ->lockForUpdate()
                        ->get();

                    if ($cartRows->isEmpty()) {
                        throw new \RuntimeException('Keranjang kosong.');
                    }

                    $productIds = $cartRows->pluck('product_id')->unique()->sort()->values();

                    $products = Product::whereIn('id', $productIds)
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

                    $carts = $cartRows;

                    foreach ($carts as $cart) {
                        $cart->setRelation('product', $products->get($cart->product_id));
                    }
                }

                if ($carts->isEmpty()) {
                    throw new \RuntimeException('Keranjang kosong.');
                }

                foreach ($carts as $cart) {
                    $product = $cart->product;

                    if (! $product || $product->status !== 'active') {
                        throw new \RuntimeException('Produk tidak tersedia.');
                    }

                    if ($cart->quantity < 1 || $product->stock < $cart->quantity) {
                        throw new \RuntimeException(
                            'Stok ' . $product->name . ' tidak mencukupi.'
                        );
                    }
                }

                $subtotal = $carts->sum(
                    fn ($cart) => $cart->product->price * $cart->quantity
                );

                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                    'user_id' => Auth::id(),
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'total' => $subtotal + $shippingCost,
                    'shipping_name' => $validated['shipping_name'],
                    'shipping_phone' => $validated['shipping_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'unpaid',
                    'status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($carts as $cart) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $cart->product_id,
                        'umkm_id' => $cart->product->umkm_id,
                        'product_name' => $cart->product->name,
                        'quantity' => $cart->quantity,
                        'price' => $cart->product->price,
                        'subtotal' => $cart->product->price * $cart->quantity,
                        'status' => 'pending',
                    ]);

                    $cart->product->decrement('stock', $cart->quantity);
                }

                if ($buyNow) {
                    session()->forget('buy_now');
                } else {
                    Cart::where('user_id', Auth::id())->delete();
                }

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $req->session()->put('checkout_submitted', true);

        Auth::user()->notify(
            new OrderNotification(
                $order,
                'Pesanan berhasil dibuat dan menunggu konfirmasi.'
            )
        );

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show($id)
    {
        $order = Order::with('items.product.umkm', 'items.umkm')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    public function downloadPaymentProof($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->findOrFail($id);

        if (! $order->payment_proof) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        $disk = str_starts_with(
            $order->payment_proof,
            'payment-proofs-private/'
        ) ? 'local' : 'public';

        if (! Storage::disk($disk)->exists($order->payment_proof)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk($disk)->download(
            $order->payment_proof
        );
    }
    
    public function cancel($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $order = Order::with('items')
                    ->where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($order->status !== 'pending') {
                    throw new \RuntimeException(
                        'Pesanan hanya bisa dibatalkan saat masih menunggu konfirmasi.'
                    );
                }

                if (in_array($order->payment_status, ['paid', 'waiting_verification'], true)) {
                    throw new \RuntimeException(
                        'Pesanan yang sudah dibayar atau sedang menunggu verifikasi tidak dapat dibatalkan.'
                    );
                }

                foreach ($order->items as $item) {
                    $product = Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }

                $order->items()->update([
                    'status' => 'cancelled',
                ]);

                $order->update([
                    'status' => 'cancelled',
                    'payment_status' => 'failed',
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $order = Order::findOrFail($id);

        Auth::user()->notify(
            new OrderNotification($order, 'Pesanan berhasil dibatalkan.')
        );

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function uploadPaymentProof(Request $req, $id)
    {
        $validated = $req->validate([
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $order = Order::where('user_id', Auth::id())
            ->findOrFail($id);

        if (! in_array($order->payment_method, ['bank_transfer', 'qris'], true)) {
            return back()->with(
                'error',
                'Bukti pembayaran hanya diperlukan untuk Transfer Bank atau QRIS.'
            );
        }

        if ($order->status === 'cancelled') {
            return back()->with('error', 'Pesanan yang dibatalkan tidak dapat dibayar.');
        }

        if ($order->payment_status === 'paid') {
            return back()->with('error', 'Pesanan ini sudah lunas.');
        }

        if ($order->payment_status === 'waiting_verification') {
            return back()->with(
                'error',
                'Bukti pembayaran sedang diperiksa oleh admin.'
            );
        }

        $path = $validated['payment_proof']->store('payment-proofs-private', 'local');

        try {
            DB::transaction(function () use ($order, $path) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $lockedOrder->status === 'cancelled' ||
                    $lockedOrder->payment_status === 'paid' ||
                    $lockedOrder->payment_status === 'waiting_verification'
                ) {
                    throw new \RuntimeException(
                        'Status pesanan berubah. Silakan muat ulang halaman.'
                    );
                }

                $oldProof = $lockedOrder->payment_proof;

                $lockedOrder->update([
                    'payment_proof' => $path,
                    'payment_status' => 'waiting_verification',
                ]);

                if ($oldProof) {
                    $oldDisk = str_starts_with($oldProof, 'payment-proofs-private/')
                        ? 'local'
                        : 'public';

                    Storage::disk($oldDisk)->delete($oldProof);
                }
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);

            throw $e;
        }

        $order->refresh();

        Auth::user()->notify(
            new OrderNotification(
                $order,
                'Bukti pembayaran berhasil dikirim dan menunggu verifikasi.'
            )
        );

        return back()->with(
            'success',
            'Bukti pembayaran berhasil dikirim dan menunggu verifikasi.'
        );
    }

    public function index()
    {
        $orders = Order::with('items')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function orderSuccess($id)
    {
        $order = Order::with('items.product.umkm')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('orders.success', compact('order'));
    }

    public function orderStatus()
    {
        $orders = Order::with('items.product.umkm')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.status', compact('orders'));
    }

    public function orderHistory()
    {
        $orders = Order::with('items.product.umkm')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.history', compact('orders'));
    }
}
