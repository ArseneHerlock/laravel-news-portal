@extends('layouts.portal')

@section('title', 'Bài viết đã lưu — Góc Tác giả | ' . $globalSettings['site_name'])
@section('page_heading', 'Bài viết đã lưu')

@section('content')
  <div class="mc-panel p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
      <div class="d-flex align-items-center gap-2">
        <x-mc-icon name="chest" :size="22" />
        <h5 class="mb-0 fw-bold">Danh sách bài viết đã lưu ({{ $bookmarks->total() }})</h5>
      </div>
      <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-outline-primary">Khám phá thêm tin tức</a>
    </div>

    @if($bookmarks->isEmpty())
      <div class="text-center py-5 text-muted">
        <x-mc-icon name="chest" :size="36" class="mb-2" />
        <p class="mb-3">Danh sách bài đã lưu của bạn hiện đang trống.</p>
        <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-primary">Đọc kho bài viết</a>
      </div>
    @else
      <div class="row g-4">
        @foreach($bookmarks as $bm)
          @if($bm->post)
            <div class="col-sm-6 col-lg-3">
              <article class="card h-100">
                <a href="{{ route('blogs.show', $bm->post->slug) }}" class="post-thumb-wrap d-block">
                  <img src="{{ $bm->post->image_url }}" alt="{{ $bm->post->title }}" />
                </a>
                <div class="card-body d-flex flex-column p-3">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="news-kicker">{{ $bm->post->category?->name ?? 'Tin tức' }}</span>
                    <span class="news-meta">{{ $bm->post->lifetime_text }}</span>
                  </div>
                  <h6 class="fw-bold mb-2 lh-sm flex-grow-1">
                    <a href="{{ route('blogs.show', $bm->post->slug) }}">{{ Str::limit($bm->post->title, 62) }}</a>
                  </h6>
                  <div class="news-meta mb-3">Tác giả: {{ $bm->post->author?->name }}</div>
                  <div class="d-flex gap-2">
                    <a href="{{ route('blogs.show', $bm->post->slug) }}" class="btn btn-sm btn-primary flex-grow-1">Đọc bài</a>
                    <form action="{{ route('blogs.bookmark.toggle', $bm->post) }}" method="POST">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Bỏ lưu bài viết"><i class="fas fa-trash-alt"></i></button>
                    </form>
                  </div>
                </div>
              </article>
            </div>
          @endif
        @endforeach
      </div>

      @if($bookmarks->hasPages())
        <div class="mt-4">
          {{ $bookmarks->links() }}
        </div>
      @endif
    @endif
  </div>
@endsection
