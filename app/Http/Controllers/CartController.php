<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Menampilkan keranjang milik pengguna yang sedang login.
     */
    public function index()
    {
        $carts = Cart::with('product.umkm')
            ->where('user_id', Auth::id())
            ->get();

        // Hindari error jika produk terkait tidak tersedia.
        $subtotal = $carts->sum(function ($cart) {
            if (! $cart->product) {
                return 0;
            }

            return $cart->product->price * $cart->quantity;
        });

        return view('cart.index', compact('carts', 'subtotal'));
    }

    /**
     * Menambahkan produk ke keranjang.
     */
    public function add(Request $req, $productId)
    {
        $validated = $req->validate([
            'quantity' => 'sometimes|required|integer|min:1',
        ]);

        $qty = (int) ($validated['quantity'] ?? 1);

        $result = DB::transaction(function () use ($productId, $qty) {

            // Kunci produk agar pemeriksaan stok lebih aman.
            $product = Product::where('status', 'active')
                ->lockForUpdate()
                ->findOrFail($productId);

            $cart = Cart::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            $newQty = ($cart ? $cart->quantity : 0) + $qty;

            if ($newQty > $product->stock) {
                return false;
            }

            if ($cart) {
                $cart->update([
                    'quantity' => $newQty,
                ]);
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $qty,
                ]);
            }

            return true;
        });

        if (! $result) {
            return back()->with(
                'error',
                'Jumlah produk melebihi stok yang tersedia.'
            );
        }

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Membeli produk secara langsung.
     */
    public function buyNow(Request $req, $productId)
    {
        $validated = $req->validate([
            'quantity' => 'sometimes|required|integer|min:1',
        ]);

        $qty = (int) ($validated['quantity'] ?? 1);

        $product = Product::where('status', 'active')
            ->findOrFail($productId);

        if ($product->stock < $qty) {
            return back()->with(
                'error',
                'Stok produk tidak mencukupi.'
            );
        }

        session([
            'buy_now' => [
                'product_id' => $product->id,
                'quantity' => $qty,
            ],
        ]);

        return redirect()->route('checkout');
    }

    /**
     * Memperbarui jumlah produk dalam keranjang.
     */
    public function update(Request $req, $id)
    {
        $validated = $req->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $qty = (int) $validated['quantity'];

        $cart = Cart::where('user_id', Auth::id())
            ->findOrFail($id);

        $result = DB::transaction(function () use ($cart, $qty) {

            // Kunci produk terlebih dahulu.
            $product = Product::where('status', 'active')
                ->lockForUpdate()
                ->find($cart->product_id);

            if (! $product) {
                return 'inactive';
            }

            // Ambil ulang keranjang dengan penguncian.
            $lockedCart = Cart::where('user_id', Auth::id())
                ->lockForUpdate()
                ->findOrFail($cart->id);

            if ($qty > $product->stock) {
                return 'stock';
            }

            $lockedCart->update([
                'quantity' => $qty,
            ]);

            return 'success';
        });

        if ($result === 'inactive') {
            return back()->with(
                'error',
                'Produk sudah tidak tersedia atau tidak aktif.'
            );
        }

        if ($result === 'stock') {
            return back()->with(
                'error',
                'Jumlah produk melebihi stok yang tersedia.'
            );
        }

        return back()->with(
            'success',
            'Keranjang berhasil diperbarui.'
        );
    }

    /**
     * Menghapus produk dari keranjang.
     */
    public function remove($id)
    {
        $deleted = Cart::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();

        if (! $deleted) {
            return back()->with(
                'error',
                'Produk tidak ditemukan dalam keranjang.'
            );
        }

        return back()->with(
            'success',
            'Produk berhasil dihapus dari keranjang.'
        );
    }
}
