@extends('layouts.app')

@section('title', 'Ulasan Produk')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Ulasan Produk</h3>

    <p class="text-muted">
        Berikut ulasan pelanggan untuk produk yang kamu jual.
    </p>

    <div class="card">
        <div class="card-body">
            @forelse($reviews as $review)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="mb-1">
                                {{ $review->product->name }}
                            </h5>
                            <small class="text-muted">
                                Oleh {{ $review->user->name }}
                            </small>
                        </div>

                        <small class="text-muted">
                            {{ $review->created_at->format('d/m/Y') }}
                        </small>
                    </div>

                    <div class="my-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->rating)
                                <span class="text-warning">★</span>
                            @else
                                <span class="text-secondary">★</span>
                            @endif
                        @endfor

                        <strong class="ms-1">
                            {{ $review->rating }}/5
                        </strong>
                    </div>

                    <p class="mb-0">
                        {{ $review->comment ?: 'Tidak ada komentar.' }}
                    </p>
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    Belum ada ulasan untuk produk kamu.
                </div>
            @endforelse

            <div class="mt-3">
                {{ $reviews->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
