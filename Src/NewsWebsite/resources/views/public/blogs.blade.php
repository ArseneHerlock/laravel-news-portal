@extends('layouts.public')

@section('title', ($activeCategory ? 'Chuyên mục ' . $activeCategory->name : ($activeTag ? '#' . $activeTag->name : 'Kho bài viết')) . ' | Huit')

@section('content')
  <div class="py-2 bg-body-tertiary border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
          <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}">Tin tức</a></li>
          @if($activeCategory)
            <li class="breadcrumb-item active" aria-current="page">{{ $activeCategory->name }}</li>
          @elseif($activeTag)
            <li class="breadcrumb-item active" aria-current="page">#{{ $activeTag->name }}</li>
          @elseif($search !== '')
            <li class="breadcrumb-item active" aria-current="page">Tìm kiếm: "{{ $search }}"</li>
          @else
            <li class="breadcrumb-item active" aria-current="page">Tất cả bài viết</li>
          @endif
        </ol>
      </nav>
    </div>
  </div>

  <section class="py-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="border-bottom border-2 border-dark pb-3 mb-4 d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
              <h1 class="h3 fw-bold mb-1">
                @if($activeCategory)
                  {{ $activeCategory->name }}
                @elseif($activeTag)
                  Chủ đề: <span class="text-primary">#{{ $activeTag->name }}</span>
                @elseif($search !== '')
                  Kết quả tìm kiếm: <span class="text-primary">"{{ $search }}"</span>
                @else
                  Kho bài viết
                @endif
              </h1>
              @if($activeCategory && $activeCategory->description)
                <p class="text-muted small mb-2">{{ $activeCategory->description }}</p>
              @endif
              @if($activeCategory)
                <x-follow-form
                  :action="route('subscriptions.category.toggle', $activeCategory)"
                  :following="$isFollowingCategory"
                  :label="'Theo dõi chuyên mục ' . $activeCategory->name"
                  :active-label="'Đang theo dõi ' . $activeCategory->name"
                  :compact="true" />
              @endif
            </div>

            <form action="{{ route('blogs.index') }}" method="GET" class="d-flex gap-2 align-items-center">
              @if($activeCategory)
                <input type="hidden" name="category" value="{{ $activeCategory->slug }}" />
              @endif
              @if($activeTag)
                <input type="hidden" name="tag" value="{{ $activeTag->slug }}" />
              @endif
              @if($search !== '')
                <input type="hidden" name="search" value="{{ $search }}" />
              @endif
              <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Mới nhất</option>
                <option value="hot" {{ $sort === 'hot' ? 'selected' : '' }}>Thịnh hành</option>
                <option value="best" {{ $sort === 'best' ? 'selected' : '' }}>Chất lượng nhất</option>
                <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Đọc nhiều nhất</option>
              </select>
              @if($activeCategory || $activeTag || $search !== '')
                <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-outline-secondary text-nowrap">Xóa lọc</a>
              @endif
            </form>
          </div>

          @if($posts->isEmpty())
            <div class="border rounded-1 p-5 text-center bg-body-tertiary">
              <div class="mb-3 text-muted"><i class="far fa-newspaper fa-3x"></i></div>
              <h4>Không tìm thấy bài viết phù hợp</h4>
              <p class="text-muted mb-4">Hãy thử xóa bộ lọc tìm kiếm hoặc xem chuyên mục khác.</p>
              <a href="{{ route('blogs.index') }}" class="btn btn-primary btn-sm">Xem tất cả bài viết</a>
            </div>
          @else
            <div>
              @foreach($posts as $post)
                <article class="news-feed-item">
                  <div class="d-flex gap-3 align-items-start">
                    <a href="{{ route('blogs.show', $post->slug) }}" class="flex-shrink-0">
                      <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="news-feed-thumb" />
                    </a>
                    <div class="min-w-0 flex-grow-1">
                      <div class="d-flex align-items-center gap-2 mb-1">
                        <a href="{{ route('blogs.index', ['category' => $post->category?->slug]) }}" class="news-kicker">
                          {{ $post->category?->name ?? 'Tin tức' }}
                        </a>
                        <span class="news-meta">• Đã duyệt {{ $post->lifetime_text }}</span>
                      </div>
                      <h2 class="h5 fw-bold mb-1 lh-sm">
                        <a href="{{ route('blogs.show', $post->slug) }}">{{ $post->title }}</a>
                      </h2>
                      <p class="text-muted small mb-2 d-none d-sm-block">{{ Str::limit($post->summary, 155) }}</p>
                      <div class="news-meta d-flex flex-wrap gap-3">
                        <a href="{{ route('blogs.author', $post->author?->username) }}" class="fw-medium">
                          {{ $post->author?->name }}
                        </a>
                        <span><i class="far fa-calendar-alt me-1"></i>{{ ($post->published_at ?? $post->created_at)->format('d/m/Y') }}</span>
                        <span><i class="far fa-eye me-1"></i>{{ number_format($post->views_count) }} lượt xem</span>
                        <span class="text-success"><i class="fas fa-arrow-up me-1"></i>{{ (int) ($post->upvotes_count ?? 0) }}</span>
                        <span class="text-danger"><i class="fas fa-arrow-down me-1"></i>{{ (int) ($post->downvotes_count ?? 0) }}</span>
                      </div>
                    </div>
                  </div>
                </article>
              @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
              {{ $posts->links() }}
            </div>
          @endif
        </div>

        @include('public.partials.sidebar', [
          'searchHeading' => 'Tìm kiếm bài viết',
          'showTags' => true,
        ])
      </div>
    </div>
  </section>
@endsection
