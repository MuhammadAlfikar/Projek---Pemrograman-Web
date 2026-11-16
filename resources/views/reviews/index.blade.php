@extends('layouts.app')

@section('title', 'Ulasan Produk - ' . $product->name)

@section('styles')
<style>
    .review-page {
        background: #FFF7E2;
        min-height: 85vh;
        padding-bottom: 70px;
    }

    .breadcrumb-wrap {
        padding: 30px 0 15px;
    }

    .breadcrumb-custom {
        font-size: .9rem;
        color: #666;
    }

    .breadcrumb-custom a {
        color: #105746;
        text-decoration: none;
        font-weight: 500;
    }

    .review-header {
        margin-bottom: 28px;
    }

    .review-header h1 {
        font-size: 2.6rem;
        font-weight: 800;
        color: #1a1a1a;
        font-family: serif, 'Times New Roman', Times;
    }

    .review-main-card {
        background: #fff;
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,.05);
        border: 1px solid rgba(0,0,0,.04);
    }

    .rating-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 40px;
        flex-wrap: wrap;
        padding-bottom: 30px;
    }

    .rating-score-box {
        text-align: center;
        min-width: 180px;
    }

    .big-score {
        font-size: 4.8rem;
        font-weight: 800;
        line-height: 1;
        color: #1a1a1a;
    }

    .big-stars,
    .review-stars {
        color: #FFB81C;
    }

    .big-stars {
        font-size: 1.4rem;
        margin: 12px 0;
    }

    .review-total-text {
        font-size: 1.15rem;
        font-weight: 700;
    }

    .distribution-box {
        flex: 1;
        min-width: 260px;
        max-width: 480px;
    }

    .dist-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .dist-num {
        width: 38px;
    }

    .dist-num i {
        color: #FFB81C;
    }

    .dist-bar-track {
        flex: 1;
        height: 12px;
        background: #e9ecef;
        border-radius: 999px;
        overflow: hidden;
    }

    .dist-bar-fill {
        height: 100%;
        background: #FFB81C;
        border-radius: 999px;
    }

    .dist-percent {
        width: 48px;
        text-align: right;
    }

    .action-btn-row {
        padding-bottom: 30px;
        margin-bottom: 10px;
    }

    .btn-tulis-ulasan {
        display: inline-block;
        background: #105746;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 28px;
        font-size: 1.05rem;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-tulis-ulasan:hover {
        background: #0d4538;
        color: #fff;
    }

    .review-form-box {
        background: #faf8f2;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e9e3d0;
    }

    .star-select-wrap {
        display: flex;
        gap: 8px;
        font-size: 1.6rem;
        color: #d5d5d5;
        cursor: pointer;
        margin-bottom: 14px;
    }

    .star-select-wrap .active {
        color: #FFB81C;
    }

    .review-list-item {
        display: flex;
        gap: 20px;
        padding: 24px 0;
        border-top: 1px solid #f0f0f0;
    }

    .reviewer-avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        object-fit: cover;
        background: #e9ecef;
        flex-shrink: 0;
    }

    .reviewer-content {
        flex: 1;
    }

    .reviewer-top {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        flex-wrap: wrap;
        gap: 8px;
    }

    .reviewer-name {
        font-size: 1.15rem;
        font-weight: 700;
    }

    .review-date {
        font-size: .9rem;
        color: #888;
    }

    .review-stars {
        margin: 8px 0;
    }

    .review-text {
        line-height: 1.5;
        color: #333;
    }

    @media (max-width: 767px) {
        .review-main-card {
            padding: 24px 18px;
        }

        .rating-summary-row {
            flex-direction: column;
            align-items: stretch;
            gap: 20px;
        }

        .big-score {
            font-size: 3.8rem;
        }

        .review-list-item {
            gap: 14px;
        }

        .reviewer-avatar {
            width: 48px;
            height: 48px;
        }
    }
</style>
@endsection

@section('content')
<div class="review-page">

    <div class="container breadcrumb-wrap">
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">Home</a> &rsaquo;
            <a href="{{ route('marketplace') }}">Marketplace</a> &rsaquo;
            <a href="{{ route('products.detail', $product->slug) }}">
                {{ $product->name }}
            </a> &rsaquo;
            <span>Ulasan</span>
        </div>
    </div>

    <div class="container" style="max-width: 960px;">

        <div class="review-header">
            <h1>Ulasan Produk</h1>
            <p>Lihat pengalaman pembeli lainnya.</p>
        </div>

        <div class="review-main-card">

            @php
                $totalReviews = $product->reviewCount();
                $avgScore = $product->avgRating();

                $allReviews = $product->reviews;
                $counts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];

                foreach ($allReviews as $r) {
                    $rating = (int) $r->rating;

                    if (isset($counts[$rating])) {
                        $counts[$rating]++;
                    }
                }
            @endphp

            <div class="rating-summary-row">

                <div class="rating-score-box">
                    <div class="big-score">
                        {{ number_format($avgScore, 1) }}
                    </div>

                    <div class="big-stars">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= round($avgScore))
                                <i class="fas fa-star"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </div>

                    <div class="review-total-text">
                        ({{ $totalReviews }} ulasan)
                    </div>
                </div>

                <div class="distribution-box">
                    @for ($star = 5; $star >= 1; $star--)
                        @php
                            $count = $counts[$star];
                            $percentage = $totalReviews > 0
                                ? round(($count / $totalReviews) * 100)
                                : 0;
                        @endphp

                        <div class="dist-row">
                            <span class="dist-num">
                                {{ $star }} <i class="fas fa-star"></i>
                            </span>

                            <div class="dist-bar-track">
                                <div class="dist-bar-fill"
                                     style="width: {{ $percentage }}%;">
                                </div>
                            </div>

                            <span class="dist-percent">
                                {{ $percentage }}%
                            </span>
                        </div>
                    @endfor
                </div>

            </div>

            {{-- FORM TULIS ULASAN --}}
            <div class="action-btn-row">

                @auth
                    @php
                        $userOrder = \App\Models\Order::where('user_id', Auth::id())
                            ->where('status', 'completed')
                            ->whereHas('items', function ($query) use ($product) {
                                $query->where('product_id', $product->id);
                            })
                            ->latest()
                            ->first();
                    @endphp

                    <button type="button"
                            class="btn-tulis-ulasan"
                            onclick="toggleReviewForm()">
                        Tulis Ulasan
                    </button>

                    <div id="reviewFormContainer"
                         class="review-form-box mt-3"
                         style="display: none;">

                        @if ($userOrder)

                            <h5 class="fw-bold mb-3 text-dark">
                                Tulis Ulasan Anda
                            </h5>

                            <form action="{{ route('reviews.store', $userOrder->id) }}"
                                  method="POST">
                                @csrf

                                <input type="hidden"
                                       name="product_id"
                                       value="{{ $product->id }}">

                                <input type="hidden"
                                       id="ratingInput"
                                       name="rating"
                                       value="5">

                                <div class="mb-2">
                                    <label class="form-label small fw-bold">
                                        Pilih Rating Bintang:
                                    </label>

                                    <div class="star-select-wrap" id="starPicker">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star active"
                                               data-val="{{ $i }}"></i>
                                        @endfor
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">
                                        Komentar / Pengalaman:
                                    </label>

                                    <textarea name="comment"
                                              class="form-control"
                                              rows="3"
                                              maxlength="1000"
                                              placeholder="Ceritakan pengalaman Anda terkait kualitas produk..."
                                              required></textarea>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit"
                                            class="btn-tulis-ulasan"
                                            style="padding: 8px 20px; font-size: .95rem;">
                                        Kirim Ulasan
                                    </button>

                                    <button type="button"
                                            class="btn btn-outline-secondary"
                                            onclick="toggleReviewForm()"
                                            style="border-radius: 12px;">
                                        Batal
                                    </button>
                                </div>

                            </form>

                        @else

                            <div class="alert alert-warning mb-0 rounded-3">
                                <i class="fas fa-info-circle me-1"></i>
                                Anda hanya dapat memberikan ulasan setelah
                                pesanan produk ini selesai.
                            </div>

                        @endif

                    </div>

                @else

                    <a href="{{ route('login') }}" class="btn-tulis-ulasan">
                        Tulis Ulasan
                    </a>

                @endauth

            </div>

            {{-- DAFTAR ULASAN --}}
            <div class="reviews-container">

                @forelse ($reviews as $rev)

                    <div class="review-list-item">

                        <img
                            src="{{ $rev->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($rev->user->name) . '&background=105746&color=fff' }}"
                            class="reviewer-avatar"
                            alt="{{ $rev->user->name }}"
                        >

                        <div class="reviewer-content">

                            <div class="reviewer-top">
                                <div class="reviewer-name">
                                    {{ $rev->user->name }}
                                </div>

                                <div class="review-date">
                                    {{ $rev->created_at
                                        ? $rev->created_at->translatedFormat('d F Y')
                                        : '-' }}
                                </div>
                            </div>

                            <div class="review-stars">
                                @for ($s = 1; $s <= 5; $s++)
                                    @if ($s <= $rev->rating)
                                        <i class="fas fa-star"></i>
                                    @else
                                        <i class="far fa-star" style="color: #d5d5d5;"></i>
                                    @endif
                                @endfor
                            </div>

                            <p class="review-text">
                                {{ $rev->comment ?: 'Pembeli tidak meninggalkan komentar tertulis.' }}
                            </p>

                        </div>
                    </div>

                @empty

                    <div class="text-center py-5 text-muted">
                        <i class="far fa-comment-dots mb-3"
                           style="font-size: 3rem; color: #d5d5d5;"></i>

                        <p class="mb-0">
                            Belum ada ulasan untuk produk ini.
                        </p>
                    </div>

                @endforelse

            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $reviews->links() }}
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleReviewForm() {
        const box = document.getElementById('reviewFormContainer');

        if (box) {
            box.style.display =
                box.style.display === 'none' ? 'block' : 'none';
        }
    }

    const stars = document.querySelectorAll('#starPicker i');
    const ratingInput = document.getElementById('ratingInput');

    stars.forEach(star => {
        star.addEventListener('click', function () {
            const value = parseInt(this.dataset.val);

            if (ratingInput) {
                ratingInput.value = value;
            }

            stars.forEach(item => {
                const itemValue = parseInt(item.dataset.val);

                if (itemValue <= value) {
                    item.classList.add('active', 'fas');
                    item.classList.remove('far');
                } else {
                    item.classList.remove('active', 'fas');
                    item.classList.add('far');
                }
            });
        });
    });
</script>
@endsection
