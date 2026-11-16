@extends('layouts.app')

@section('title', 'Buat Review')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h2 class="mb-2">Buat Review</h2>
                    <p class="text-muted mb-4">
                        Berikan penilaian dan komentar untuk produk yang sudah kamu beli.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali data yang kamu masukkan:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('reviews.store', $order->id) }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                Pilih Produk yang Ingin Diulas
                            </label>

                            @foreach ($order->items as $item)
                                <div class="card mb-2">
                                    <div class="card-body">
                                        <div class="form-check">
                                            <input
                                                class="form-check-input"
                                                type="radio"
                                                name="product_id"
                                                id="product{{ $item->product_id }}"
                                                value="{{ $item->product_id }}"
                                                {{ old('product_id', $loop->first ? $item->product_id : '') == $item->product_id ? 'checked' : '' }}
                                                required
                                            >

                                            <label
                                                class="form-check-label"
                                                for="product{{ $item->product_id }}"
                                            >
                                                <strong>
                                                    {{ $item->product_name ?? $item->product?->name ?? 'Produk' }}
                                                </strong>

                                                <br>

                                                <small class="text-muted">
                                                    Jumlah: {{ $item->quantity }}
                                                </small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                Rating Produk
                            </label>

                            <div class="d-flex gap-3 align-items-center">
                                @for ($i = 5; $i >= 1; $i--)
                                    <label class="text-center" style="cursor: pointer;">
                                        <input
                                            type="radio"
                                            name="rating"
                                            value="{{ $i }}"
                                            {{ old('rating', 5) == $i ? 'checked' : '' }}
                                            required
                                        >

                                        <span class="text-warning">
                                            {{ $i }} <i class="fas fa-star"></i>
                                        </span>
                                    </label>
                                @endfor
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="comment" class="form-label fw-bold">
                                Komentar
                            </label>

                            <textarea
                                name="comment"
                                id="comment"
                                class="form-control"
                                rows="4"
                                maxlength="1000"
                                placeholder="Ceritakan pengalaman kamu menggunakan produk ini..."
                            >{{ old('comment') }}</textarea>

                            <small class="text-muted">
                                Maksimal 1.000 karakter.
                            </small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>
                                Kirim Review
                            </button>

                            <a
                                href="{{ route('orders.show', $order->id) }}"
                                class="btn btn-outline-secondary"
                            >
                                Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
