@extends('layouts.app')

@section('title', $product->name . ' - Detail Produk')

@section('styles')
<style>
  /* ========== VARIABEL ========== */
  .product-detail-page {
    --green: #105746;
    --green-dark: #0d4538;
    --cream: #FFF7E2;
    --gold: #C18A32;
    --ink: #1a1a1a;
    --muted: #444;
    --radius-lg: 20px;
    --radius-md: 14px;
    --radius-sm: 12px;
    --shadow-sm: 0 2px 8px rgba(0, 0, 0, .06);
    --shadow-md: 0 4px 18px rgba(0, 0, 0, .06);

    background: var(--cream);
    min-height: 85vh;
    padding-bottom: 70px;
  }

  /* ========== BREADCRUMB ========== */
  .breadcrumb-wrap { padding: 30px 0 15px; }
  .breadcrumb-custom { font-size: .9rem; color: #666; }
  .breadcrumb-custom a { color: var(--green); text-decoration: none; font-weight: 500; }
  .breadcrumb-custom a:hover { text-decoration: underline; }

  /* ========== GALERI ========== */
  .main-product-row { padding: 10px 0 40px; }

  .main-img-wrap {
    height: 480px;
    background: #fff;
    border: 1px solid rgba(0, 0, 0, .04);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    overflow: hidden;
  }
  .main-img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: opacity .25s ease;
  }

  .thumb-row { display: flex; gap: 16px; margin-top: 16px; }
  .thumb-item {
    flex: 1;
    height: 110px;
    background: #fff;
    border: 2px solid transparent;
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    cursor: pointer;
    transition: all .2s;
  }
  .thumb-item:hover,
  .thumb-item.active { border-color: var(--green); transform: translateY(-2px); }
  .thumb-item img { display: block; width: 100%; height: 100%; object-fit: cover; }

  /* ========== INFO PRODUK ========== */
  .product-main-title,
  .related-title {
    font-family: serif, 'Times New Roman', Times;
    font-weight: 800;
    color: var(--ink);
  }
  .product-main-title { font-size: 2.5rem; line-height: 1.2; margin-bottom: 8px; }

  .product-main-price { font-size: 2rem; font-weight: 800; color: var(--ink); margin-bottom: 24px; }

  .product-desc-box { font-size: 1.05rem; line-height: 1.6; color: var(--muted); margin-bottom: 36px; }

  /* ========== JUMLAH & TOMBOL ========== */
  .purchase-action-row { display: flex; flex-wrap: wrap; align-items: stretch; gap: 16px; }

  .qty-counter {
    display: inline-flex;
    align-items: center;
    min-width: 150px;
    height: 52px;
    padding: 0 12px;
    background: #fff;
    border: 1.5px solid #d5d5d5;
    border-radius: var(--radius-sm);
    box-shadow: 0 2px 6px rgba(0, 0, 0, .02);
  }
  .qty-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 100%;
    background: transparent;
    border: none;
    font-size: 1.4rem;
    font-weight: 600;
    color: #333;
    cursor: pointer;
    user-select: none;
    transition: color .15s;
  }
  .qty-btn:hover { color: var(--green); }
  .qty-input {
    flex: 1;
    width: 50px;
    background: transparent;
    border: none;
    outline: none;
    text-align: center;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--ink);
  }

  .btn-action-col { display: flex; flex-direction: column; flex: 1; gap: 12px; min-width: 240px; }

  .btn-tambah-keranjang,
  .btn-beli-sekarang {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 52px;
    border-radius: var(--radius-sm);
    font-size: 1.05rem;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
  }
  .btn-tambah-keranjang {
    background: var(--green);
    color: #fff;
    border: none;
    box-shadow: 0 4px 14px rgba(16, 87, 70, .25);
    transition: background .2s, transform .15s;
  }
  .btn-tambah-keranjang:hover { background: var(--green-dark); color: #fff; }

  .btn-beli-sekarang {
    background: #fff;
    color: var(--green);
    border: 2px solid var(--green);
    transition: all .2s;
  }
  .btn-beli-sekarang:hover { background: var(--green); color: #fff; }

  /* ========== SPESIFIKASI ========== */
  .spec-badges-row { display: flex; flex-wrap: wrap; gap: 16px; margin-top: 36px; }
  .spec-badge-box {
    flex: 1;
    min-width: 140px;
    padding: 16px 20px;
    background: #fff;
    border-radius: var(--radius-md);
    box-shadow: 0 2px 10px rgba(0, 0, 0, .04);
  }
  .spec-badge-label {
    margin-bottom: 4px;
    font-size: .8rem;
    font-weight: 600;
    color: #888;
    text-transform: uppercase;
    letter-spacing: .5px;
  }
  .spec-badge-value { font-size: 1rem; font-weight: 700; color: var(--ink); }

  /* ========== INFORMASI & ULASAN ========== */
  .detail-extra-box {
    margin-top: 24px;
    padding: 28px;
    background: #fff;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
  }
  .detail-extra-title { margin-bottom: 16px; font-size: 1.25rem; font-weight: 700; color: var(--ink); }

  .review-card { padding: 1rem; background: #fdfcf7; border: 1px solid #eee; border-radius: 12px; }
  .review-rating { color: #FFB81C; }
  .review-date { font-size: .75rem; }

  /* ========== PRODUK TERKAIT ========== */
  .related-section { padding-top: 40px; }
  .related-title { font-size: 2rem; margin-bottom: 24px; }

  .related-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    background: #fff;
    border: 1px solid rgba(0, 0, 0, .04);
    border-radius: var(--radius-lg);
    box-shadow: 0 4px 16px rgba(0, 0, 0, .06);
    overflow: hidden;
    text-decoration: none;
    transition: transform .22s, box-shadow .22s;
  }
  .related-card:hover { transform: translateY(-5px); box-shadow: 0 8px 24px rgba(0, 0, 0, .12); }

  .related-card-img-wrap { padding: 14px 14px 0; }
  .related-card-img {
    display: block;
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: var(--radius-md);
  }
  .related-card-body { padding: 16px 18px 20px; }
  .related-card-title { margin-bottom: 6px; font-size: 1.05rem; font-weight: 700; color: var(--ink); }
  .related-card-price { font-size: 1.15rem; font-weight: 700; color: var(--gold); }

  /* ========== RESPONSIF ========== */
  @media (max-width: 767px) {
    .main-img-wrap { height: 320px; }
    .thumb-item { height: 80px; }
    .product-main-title { font-size: 1.8rem; }
    .product-main-price { font-size: 1.6rem; }
    .purchase-action-row { flex-direction: column; }
    .qty-counter { width: 100%; }
  }
</style>
@endsection

@section('content')
@php
  $placeholder = 'https://via.placeholder.com/600x600?text=Produk';

  $mainImage = $product->image
      ? asset('storage/' . $product->image)
      : $placeholder;

  $gallery = is_array($product->gallery ?? null)
      ? array_map(function ($image) {
          return asset('storage/' . $image);
      }, $product->gallery)
      : [];

  $defaultDesc = 'Produk khas unggulan UMKM Kota Tanjungpinang dengan kualitas terbaik yang memadukan warisan seni tradisional dan sentuhan modern.';

  // Produk terkait: prioritas sekategori, fallback ke produk aktif lainnya.
  // Saran: pindahkan query ini ke controller.
  $relatedQuery = \App\Models\Product::where('status', 'active')->where('id', '!=', $product->id);

  $relatedProducts = (clone $relatedQuery)
      ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
      ->take(3)
      ->get();

  if ($relatedProducts->isEmpty()) {
      $relatedProducts = $relatedQuery->take(3)->get();
  }
@endphp

<div class="product-detail-page">

  {{-- BREADCRUMB --}}
  <div class="container breadcrumb-wrap">
    <div class="breadcrumb-custom">
      <a href="{{ route('home') }}">Home</a> ›
      <a href="{{ route('marketplace') }}">Marketplace</a> ›
      <span>Detail Produk</span>
    </div>
  </div>

  <div class="container">

    {{-- DETAIL UTAMA --}}
    <div class="row g-5 main-product-row">

      {{-- Kiri: Galeri --}}
      <div class="col-lg-6">
        <div class="main-img-wrap">
          <img id="mainProductImg" src="{{ $mainImage }}" class="main-img" alt="{{ $product->name }}">
        </div>

        <div class="thumb-row">
          @foreach (array_merge([$mainImage], $gallery) as $imgUrl)
            <div class="thumb-item {{ $loop->first ? 'active' : '' }}"
                 data-src="{{ $imgUrl }}"
                 onclick="switchImage(this)">
              <img src="{{ $imgUrl }}" alt="{{ $product->name }}">
            </div>
          @endforeach
        </div>
      </div>

      {{-- Kanan: Info & Pembelian --}}
      <div class="col-lg-6 d-flex flex-column justify-content-center">
        <h1 class="product-main-title">{{ $product->name }}</h1>

        <div class="product-main-price">
          Rp {{ number_format($product->price, 0, ',', '.') }}
        </div>

        <div class="product-desc-box">
          {{ $product->description ?: $defaultDesc }}
        </div>

        @auth
          @if ($product->stock > 0)
            <form id="purchaseForm" method="POST" action="{{ route('cart.add', $product->id) }}">
              @csrf
              <div class="purchase-action-row">

                {{-- Kontrol jumlah --}}
                <div class="qty-counter">
                  <button type="button" class="qty-btn" onclick="changeQty(-1)">-</button>
                  <input type="number" id="qtyInput" name="quantity" class="qty-input"
                         value="1" min="1" max="{{ $product->stock }}" readonly>
                  <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
                </div>

                {{-- Tombol aksi --}}
                <div class="btn-action-col">
                  <button type="submit" class="btn-tambah-keranjang">Tambah ke Keranjang</button>
                  <button type="button" class="btn-beli-sekarang"
                          onclick="buyNow('{{ route('buy-now', $product->id) }}')">
                    Beli Sekarang
                  </button>
                </div>
              </div>
            </form>
          @else
            <div class="alert alert-warning py-3 rounded-4">
              <strong>Stok Habis!</strong> Produk ini sedang tidak tersedia untuk saat ini.
            </div>
          @endif
        @else
          <div class="purchase-action-row">
            <div class="btn-action-col">
              <a href="{{ route('login') }}" class="btn-tambah-keranjang">Login untuk Membeli</a>
            </div>
          </div>
        @endauth

        {{-- Spesifikasi --}}
        <div class="spec-badges-row">
          <div class="spec-badge-box">
            <div class="spec-badge-label">Penjual / UMKM</div>
            <div class="spec-badge-value">{{ $product->umkm->name ?? 'UMKM Tanjungpinang' }}</div>
          </div>

          <div class="spec-badge-box">
            <div class="spec-badge-label">Kategori</div>
            <div class="spec-badge-value">{{ $product->category->name ?? 'Lokal' }}</div>
          </div>

          <div class="spec-badge-box">
            <div class="spec-badge-label">Ketersediaan</div>
            <div class="spec-badge-value text-success">
              {{ $product->stock > 0 ? $product->stock . ' Tersedia' : 'Habis' }}
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- INFORMASI & ULASAN --}}
    <div class="detail-extra-box">
      <h3 class="detail-extra-title">Informasi Produk & Toko</h3>

      <p class="text-muted mb-4">{{ $product->description }}</p>

      <hr class="my-4" style="border-color: #eee;">

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="h5 fw-bold mb-0">Ulasan Pembeli ({{ $product->reviewCount() }})</h4>
        <a href="{{ route('reviews.index', $product->id) }}"
           class="text-decoration-none fw-semibold" style="color: #105746;">
          Lihat Semua
        </a>
      </div>

      @forelse ($product->reviews->take(2) as $review)
        @if ($loop->first)<div class="row g-3">@endif

        <div class="col-md-6">
          <div class="review-card">
            <div class="d-flex justify-content-between mb-1">
              <strong>{{ $review->user->name }}</strong>
              <span class="review-rating"><i class="fas fa-star"></i> {{ $review->rating }}</span>
            </div>
            <p class="mb-1 text-muted small">{{ $review->comment }}</p>
            <small class="text-muted review-date">{{ $review->created_at->diffForHumans() }}</small>
          </div>
        </div>

        @if ($loop->last)</div>@endif
      @empty
        <p class="text-muted small mb-0">Belum ada ulasan untuk produk ini.</p>
      @endforelse
    </div>

    {{-- PRODUK TERKAIT --}}
    <div class="related-section">
      <h2 class="related-title">Produk Terkait</h2>

      <div class="row g-4">
        @forelse ($relatedProducts as $rel)
          <div class="col-md-4">
            <a href="{{ route('products.detail', $rel->slug) }}" class="related-card">
              <div class="related-card-img-wrap">
                <img
                  src="{{ $rel->image ? asset('storage/' . $rel->image) : 'https://via.placeholder.com/400x250?text=Produk' }}"
                  class="related-card-img"
                  alt="{{ $rel->name }}"
                >
              </div>
              <div class="related-card-body">
                <div class="related-card-title">{{ $rel->name }}</div>
                <div class="related-card-price">Rp {{ number_format($rel->price, 0, ',', '.') }}</div>
              </div>
            </a>
          </div>
        @empty
          <p class="text-muted">Tidak ada produk terkait saat ini.</p>
        @endforelse
      </div>
    </div>

  </div>
</div>
@endsection

@section('scripts')
<script>
  const MAX_STOCK = {{ (int) $product->stock }};
  const qtyInput  = document.getElementById('qtyInput');

  function switchImage(thumb) {
    const mainImg = document.getElementById('mainProductImg');

    mainImg.style.opacity = '0.4';
    setTimeout(() => {
      mainImg.src = thumb.dataset.src;
      mainImg.style.opacity = '1';
    }, 150);

    document.querySelectorAll('.thumb-item').forEach(el => el.classList.remove('active'));
    thumb.classList.add('active');
  }

  function changeQty(step) {
    if (!qtyInput) return;
    const current = parseInt(qtyInput.value) || 1;
    qtyInput.value = Math.min(Math.max(current + step, 1), MAX_STOCK);
  }

  function buyNow(action) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = action;
    form.innerHTML = `
      <input type="hidden" name="_token" value="{{ csrf_token() }}">
      <input type="hidden" name="quantity" value="${qtyInput.value}">
    `;
    document.body.appendChild(form);
    form.submit();
  }
</script>
@endsection