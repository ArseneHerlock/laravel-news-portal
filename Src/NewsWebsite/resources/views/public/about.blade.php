@extends('layouts.public')

@section('title', 'Giới thiệu Tòa soạn & Đội ngũ Biên tập | Huit')

@section('content')
  <div class="breadcrumb-area py-3 bg-body-tertiary border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
          <li class="breadcrumb-item active" aria-current="page">Giới thiệu</li>
        </ol>
      </nav>
    </div>
  </div>

  <section class="py-5">
    <div class="container">
      <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-6">
          <span class="badge bg-primary text-uppercase mb-2">Tòa soạn điện tử</span>
          <h1 class="h2 fw-bold mb-3">{{ $page?->title ?? 'Giới thiệu Tòa soạn & Ban biên tập' }}</h1>
          <div class="text-muted mb-4 lh-lg">
            {!! $page?->content !!}
          </div>
          <div class="row g-3 text-center">
            <div class="col-6 col-sm-3">
              <div class="p-3 border rounded bg-body-tertiary">
                <div class="h4 fw-bold text-primary mb-0">{{ $stats['published_posts'] }}</div>
                <div class="small text-muted">Bài đã xuất bản</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="p-3 border rounded bg-body-tertiary">
                <div class="h4 fw-bold text-primary mb-0">{{ number_format($stats['total_views']) }}</div>
                <div class="small text-muted">Tổng lượt đọc</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="p-3 border rounded bg-body-tertiary">
                <div class="h4 fw-bold text-primary mb-0">{{ $stats['categories_count'] }}</div>
                <div class="small text-muted">Chuyên mục</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="p-3 border rounded bg-body-tertiary">
                <div class="h4 fw-bold text-primary mb-0">{{ $stats['authors_count'] }}</div>
                <div class="small text-muted">Tác giả &amp; Biên tập</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <img src="{{ asset($globalSettings['about_image']) }}" alt="{{ $globalSettings['site_name'] }}" class="img-fluid rounded shadow" />
        </div>
      </div>

      <div class="section-heading mt-5">
        <h2 class="h3 mb-0">Đội ngũ Biên tập của chúng tôi</h2>
      </div>
      <div class="row g-4">
        @foreach($teamMembers as $member)
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 text-center p-4">
              <div class="mx-auto mb-3">
                <a href="{{ route('blogs.author', $member->username) }}">
                  <img src="{{ $member->avatar_url }}" alt="{{ $member->name }}" class="rounded-circle shadow-sm" style="width: 108px; height: 108px; object-fit: cover;" />
                </a>
              </div>
              <h4 class="h5 fw-bold mb-1">
                <a href="{{ route('blogs.author', $member->username) }}">{{ $member->name }}</a>
              </h4>
              <span class="badge bg-primary bg-opacity-10 text-primary mb-2">
                {{ $member->authorProfile?->designation ?? $member->role?->display_name }}
              </span>
              <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($member->authorProfile?->about ?? $member->bio, 120) }}</p>
              <div class="pt-3 border-top d-flex justify-content-between align-items-center small">
                <span class="text-muted"><i class="far fa-newspaper me-1"></i>{{ $member->posts_count }} Bài viết</span>
                <a href="{{ route('blogs.author', $member->username) }}" class="fw-semibold text-primary">Xem hồ sơ <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
