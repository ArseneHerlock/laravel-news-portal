@extends('layouts.public')

@section('title', 'Huit — Báo Điện Tử & Tin Tức Công Nghệ')

@section('content')
  <!-- Dải Tin nóng -->
  @if($breakingPosts->isNotEmpty())
    <div class="border-bottom bg-body-tertiary py-2">
      <div class="container d-flex align-items-center gap-3 overflow-hidden">
        <span class="badge bg-danger text-uppercase px-2 py-1 flex-shrink-0 d-inline-flex align-items-center gap-1" style="font-size: 11px;">
          <x-mc-icon name="redstone-torch" :size="14" />Tin nóng
        </span>
        <div class="d-flex gap-4 overflow-auto text-nowrap small mc-ticker-scroll">
          @foreach($breakingPosts as $bp)
            <a href="{{ route('blogs.show', $bp->slug) }}" class="fw-medium">
              <span class="text-primary me-1">▪</span>{{ $bp->title }}
            </a>
          @endforeach
        </div>
      </div>
    </div>
  @endif

  <!-- CỤM TRANG NHẤT (Above-the-Fold Newspaper Front Page - Phong cách Minecraft) -->
  <section class="py-4">
    <div class="container">
      @php
        $mainHero = $featuredPosts->first();
        $subFeatured = $featuredPosts->slice(1, 3);
      @endphp

      <div class="row g-4">
        <!-- Cột Trang nhất chính (8 cột) -->
        <div class="col-lg-8">
          @if($mainHero)
            <article class="mc-panel p-3 mb-4">
              <div class="row g-3 align-items-center">
                <div class="col-md-7">
                  <a href="{{ route('blogs.show', $mainHero->slug) }}" class="d-block">
                    <img src="{{ $mainHero->image_url }}" alt="{{ $mainHero->title }}" class="news-lead-img" />
                  </a>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                  <div>
                    <div class="mb-2">
                      <a href="{{ route('blogs.index', ['category' => $mainHero->category?->slug]) }}" class="news-kicker">
                        {{ $mainHero->category?->name ?? 'Tiêu điểm' }}
                      </a>
                      <span class="news-meta ms-2"><x-mc-icon name="clock" :size="13" class="me-1" />Đã duyệt {{ $mainHero->lifetime_text }}</span>
                    </div>
                    <h1 class="h3 fw-bold mb-2 lh-sm">
                      <a href="{{ route('blogs.show', $mainHero->slug) }}">{{ $mainHero->title }}</a>
                    </h1>
                    <p class="small text-muted mb-3">{{ Str::limit($mainHero->summary, 165) }}</p>
                  </div>

                  <div class="news-meta pt-2 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ route('blogs.author', $mainHero->author?->username) }}" class="fw-semibold text-body">
                      {{ $mainHero->author?->name }}
                    </a>
                    <span>
                      {{ ($mainHero->published_at ?? $mainHero->created_at)->format('d/m/Y') }} • {{ number_format($mainHero->views_count) }} lượt xem
                    </span>
                  </div>
                </div>
              </div>
            </article>
          @endif

          @if($subFeatured->isNotEmpty())
            <div class="row g-3 pt-2">
              @foreach($subFeatured as $sub)
                <div class="col-md-4 news-sub-col">
                  <article class="h-100">
                    <a href="{{ route('blogs.show', $sub->slug) }}" class="d-block mb-2">
                      <img src="{{ $sub->image_url }}" alt="{{ $sub->title }}" class="news-sub-img" />
                    </a>
                    <div class="mb-1">
                      <a href="{{ route('blogs.index', ['category' => $sub->category?->slug]) }}" class="news-kicker">
                        {{ $sub->category?->name ?? 'Tin tức' }}
                      </a>
                    </div>
                    <h3 class="h6 fw-bold mb-1 lh-sm">
                      <a href="{{ route('blogs.show', $sub->slug) }}">{{ Str::limit($sub->title, 72) }}</a>
                    </h3>
                    <div class="news-meta">
                      {{ ($sub->published_at ?? $sub->created_at)->format('d/m/Y') }} • {{ $sub->reading_time }} phút
                    </div>
                  </article>
                </div>
              @endforeach
            </div>
          @endif
        </div>

        <!-- Cột Xem nhiều nhất bên phải Trang nhất (4 cột) -->
        <div class="col-lg-4 news-col-divider">
          <div class="section-heading">
            <h2><x-mc-icon name="emerald" :size="18" class="me-2" />Xem nhiều nhất</h2>
            <a href="{{ route('blogs.index', ['sort' => 'popular']) }}" class="small text-muted">Tất cả</a>
          </div>

          <div class="d-flex flex-column">
            @foreach($popularPosts->take(5) as $index => $pop)
              <article class="d-flex gap-3 align-items-start {{ ! $loop->last ? 'pb-3 mb-3 border-bottom' : '' }}">
                <span class="news-rank-num {{ $index === 0 ? 'news-rank-top' : '' }}">{{ $index + 1 }}</span>
                <div class="min-w-0">
                  <a href="{{ route('blogs.index', ['category' => $pop->category?->slug]) }}" class="news-kicker d-block mb-1">
                    {{ $pop->category?->name }}
                  </a>
                  <h3 class="h6 fw-bold mb-1 lh-sm" style="font-size: 0.94rem;">
                    <a href="{{ route('blogs.show', $pop->slug) }}">{{ Str::limit($pop->title, 78) }}</a>
                  </h3>
                  <div class="news-meta">
                    <i class="far fa-eye me-1"></i>{{ number_format($pop->views_count) }} lượt xem • {{ $pop->reading_time }} phút
                  </div>
                </div>
              </article>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Đường kẻ phân tầng -->
  <div class="container">
    <hr class="mc-divider my-2" />
  </div>

  <!-- DÒNG CHẢY TIN TỨC -->
  <section class="py-4">
    <div class="container">
      <div class="row g-4">
        <!-- Luồng Tin mới nhất (8 cột) -->
        <div class="col-lg-8">
          <div class="section-heading">
            <h2><x-mc-icon name="book" :size="18" class="me-2" />Tin mới nhất &amp; Phân tích</h2>
            <a href="{{ route('blogs.index') }}" class="small fw-semibold text-primary">
              Xem tất cả <i class="fas fa-angle-right ms-1"></i>
            </a>
          </div>

          <div>
            @foreach($latestPosts as $post)
              <article class="news-feed-item">
                <div class="d-flex gap-3 align-items-start">
                  <a href="{{ route('blogs.show', $post->slug) }}" class="flex-shrink-0">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="news-feed-thumb" />
                  </a>
                  <div class="min-w-0 flex-grow-1">
                    <div class="d-flex align-items-center gap-2 mb-1">
                      <a href="{{ route('blogs.index', ['category' => $post->category?->slug]) }}" class="news-kicker">
                        {{ $post->category?->name ?? 'Tổng hợp' }}
                      </a>
                      <span class="news-meta">• Đã duyệt {{ $post->lifetime_text }}</span>
                    </div>
                    <h3 class="h5 fw-bold mb-1 lh-sm">
                      <a href="{{ route('blogs.show', $post->slug) }}">{{ $post->title }}</a>
                    </h3>
                    <p class="small text-muted mb-2 d-none d-sm-block">{{ Str::limit($post->summary, 150) }}</p>
                    <div class="news-meta d-flex flex-wrap gap-3">
                      <a href="{{ route('blogs.author', $post->author?->username) }}" class="fw-medium">
                        {{ $post->author?->name }}
                      </a>
                      <span><i class="far fa-calendar-alt me-1"></i>{{ ($post->published_at ?? $post->created_at)->format('d/m/Y') }}</span>
                      <span><i class="far fa-eye me-1"></i>{{ number_format($post->views_count) }}</span>
                    </div>
                  </div>
                </div>
              </article>
            @endforeach
          </div>

          @if($bannerAd)
            <div class="my-4">
              <a href="{{ $bannerAd->redirect_url ?: route('blogs.index') }}" class="d-block position-relative overflow-hidden border border-dark border-2">
                <img src="{{ asset($bannerAd->banner_image ?: config('huit.defaults.ad_banner')) }}" alt="{{ $bannerAd->title }}" class="img-fluid w-100" style="max-height: 150px; object-fit: cover;" />
                <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background: linear-gradient(transparent, rgba(17,24,39,0.88));">
                  <span class="badge bg-primary me-2">Sự kiện</span>
                  <strong class="small">{{ $bannerAd->title }}</strong>
                </div>
              </a>
            </div>
          @endif

          <!-- Đề xuất cá nhân hóa & Wilson Score -->
          <div class="section-heading mt-4">
            <h2><x-mc-icon name="emerald" :size="16" class="me-2" />Đề xuất dành cho bạn</h2>
          </div>
          <div class="row g-3">
            @foreach($recommendedPosts->take(4) as $rec)
              <div class="col-md-6">
                <article class="d-flex gap-3 align-items-start pb-3 border-bottom h-100">
                  <a href="{{ route('blogs.show', $rec->slug) }}" class="flex-shrink-0">
                    <img src="{{ $rec->image_url }}" alt="{{ $rec->title }}" class="horizontal-thumb" />
                  </a>
                  <div>
                    <a href="{{ route('blogs.index', ['category' => $rec->category?->slug]) }}" class="news-kicker d-block mb-1">
                      {{ $rec->category?->name }}
                    </a>
                    <h4 class="h6 fw-bold mb-1 lh-sm" style="font-size: 0.92rem;">
                      <a href="{{ route('blogs.show', $rec->slug) }}">{{ Str::limit($rec->title, 65) }}</a>
                    </h4>
                    <span class="news-meta">{{ ($rec->published_at ?? $rec->created_at)->format('d/m/Y') }}</span>
                  </div>
                </article>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Cột phụ bên phải (4 cột) -->
        <div class="col-lg-4 news-col-divider">
          <div class="mb-4">
            <div class="section-heading">
              <h3><x-mc-icon name="chest" :size="16" class="me-2" />Chuyên mục</h3>
            </div>
            <div class="list-group list-group-flush">
              @foreach($categories as $cat)
                <a href="{{ route('blogs.index', ['category' => $cat->slug]) }}"
                   class="list-group-item list-group-item-action bg-transparent d-flex justify-content-between align-items-center px-0 py-2">
                  <span class="fw-medium small">{{ $cat->name }}</span>
                  <span class="mc-count-badge">{{ $cat->posts_count }}</span>
                </a>
              @endforeach
            </div>
          </div>

          <div class="mb-4">
            <div class="section-heading">
              <h3>Chủ đề nóng</h3>
            </div>
            <div class="d-flex flex-wrap gap-2">
              @foreach($tags as $tag)
                <a href="{{ route('blogs.index', ['tag' => $tag->slug]) }}" class="mc-tag">
                  <span class="mc-tag-gem"></span>#{{ $tag->name }}
                </a>
              @endforeach
            </div>
          </div>

          <div class="p-4 bg-editorial-ink text-white">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="d-flex align-items-center gap-2">
                <x-mc-icon name="torch" :size="20" />
                <span class="small text-uppercase fw-bold text-warning">{{ $globalSettings['newsletter_kicker'] }}</span>
              </div>
              <x-mc-icon name="torch" :size="20" />
            </div>
            <h4 class="h5 text-white fw-bold mb-2 news-serif">{{ $globalSettings['newsletter_title'] }}</h4>
            <p class="small text-secondary mb-3">{{ $globalSettings['newsletter_desc'] }}</p>
            <form action="{{ route('newsletter.subscribe') }}" method="POST">
              @csrf
              <input type="email" name="email" class="form-control form-control-sm mb-2" placeholder="Nhập địa chỉ email..." required />
              <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">Đăng ký nhận tin</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
