@extends('layouts.public')

@section('title', $post->title . ' | Huit')
@section('meta_description', strip_tags($post->summary ?: $post->meta_description))

@section('reading_progress')
  <div id="reading-progress-bar"></div>
@endsection

@section('content')
  <div class="py-2 bg-body-tertiary border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
          <li class="breadcrumb-item"><a href="{{ route('blogs.index', ['category' => $post->category?->slug]) }}">{{ $post->category?->name ?? 'Bài viết' }}</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($post->title, 60) }}</li>
        </ol>
      </nav>
    </div>
  </div>

  <section class="py-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-8">
          @if($post->status !== 'published')
            <div class="alert alert-warning d-flex justify-content-between align-items-center mb-3">
              <div>
                <strong>Chế độ xem trước:</strong> Bài viết hiện đang ở trạng thái <span class="badge bg-dark text-uppercase">{{ $post->status }}</span>.
              </div>
              <a href="{{ route('author.posts.edit', $post) }}" class="btn btn-sm btn-dark">Chỉnh sửa bài</a>
            </div>
          @endif

          <article class="pb-4 mb-4 border-bottom">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
              <div class="d-flex align-items-center gap-2">
                <a href="{{ route('blogs.index', ['category' => $post->category?->slug]) }}" class="news-kicker">
                  {{ $post->category?->name ?? 'Tin tức' }}
                </a>
                <span class="news-meta"><x-mc-icon name="clock" :size="13" class="me-1" />Đã duyệt {{ $post->lifetime_text }}</span>
                <span class="news-meta">• {{ number_format($post->views_count) }} lượt xem</span>
              </div>

              <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-1" onclick="toggleArticleSpeech(this)">
                  <i class="fas fa-headphones me-1"></i> Nghe bài viết
                </button>
                @auth
                  <form action="{{ route('blogs.bookmark.toggle', $post) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm rounded-1 {{ $isBookmarked ? 'btn-primary' : 'btn-outline-primary' }}">
                      <x-mc-icon name="chest" :size="15" class="me-1" />
                      {{ $isBookmarked ? 'Đã lưu bài viết' : 'Lưu bài viết' }}
                    </button>
                  </form>
                @else
                  <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary rounded-1">
                    <x-mc-icon name="chest" :size="15" class="me-1" /> Lưu bài viết
                  </a>
                @endauth
              </div>
            </div>

            <h1 class="display-6 fw-bold mb-3 lh-sm">{{ $post->title }}</h1>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 mb-3 border-bottom news-meta">
              <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                  <img src="{{ $post->author?->avatar_url ?? asset(config('huit.defaults.avatar_author')) }}" alt="{{ $post->author?->name }}" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;" />
                  <span class="fw-semibold text-body">
                    <a href="{{ route('blogs.author', $post->author?->username) }}">{{ $post->author?->name }}</a>
                  </span>
                </div>
                <span>•</span>
                <span>{{ ($post->published_at ?? $post->created_at)->format('d/m/Y, H:i') }}</span>
                <span>•</span>
                <span>{{ $post->approvedComments->count() }} bình luận</span>
              </div>

              <div class="d-inline-flex align-items-center gap-1" id="post-vote-controls">
                @auth
                  <form action="{{ route('blogs.vote.toggle', $post) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="vote" value="1" />
                    <button type="submit"
                            class="btn btn-sm rounded-1 {{ $userVote === 1 ? 'btn-success' : 'btn-outline-success' }}"
                            title="Upvote bài viết">
                      <i class="fas fa-arrow-up me-1"></i>Upvote ({{ $upvotesCount }})
                    </button>
                  </form>
                  <span class="px-2 fw-bold text-body" title="Điểm ròng (Upvote - Downvote)">
                    {{ $upvotesCount - $downvotesCount }}
                  </span>
                  <form action="{{ route('blogs.vote.toggle', $post) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="vote" value="-1" />
                    <button type="submit"
                            class="btn btn-sm rounded-1 {{ $userVote === -1 ? 'btn-danger' : 'btn-outline-danger' }}"
                            title="Downvote bài viết">
                      <i class="fas fa-arrow-down me-1"></i>Downvote ({{ $downvotesCount }})
                    </button>
                  </form>
                @else
                  <a href="{{ route('login') }}" class="btn btn-sm btn-outline-success rounded-1" title="Đăng nhập để Upvote">
                    <i class="fas fa-arrow-up me-1"></i>Upvote ({{ $upvotesCount }})
                  </a>
                  <span class="px-2 fw-bold text-body" title="Điểm ròng (Upvote - Downvote)">
                    {{ $upvotesCount - $downvotesCount }}
                  </span>
                  <a href="{{ route('login') }}" class="btn btn-sm btn-outline-danger rounded-1" title="Đăng nhập để Downvote">
                    <i class="fas fa-arrow-down me-1"></i>Downvote ({{ $downvotesCount }})
                  </a>
                @endauth
              </div>
            </div>

            @if($post->summary)
              <p class="lead fs-6 fw-semibold mb-3 text-body">{{ $post->summary }}</p>
            @endif

            <figure class="mb-4">
              <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="img-fluid rounded-1 w-100" style="max-height: 440px; object-fit: cover;" />
              <figcaption class="news-meta mt-2 fst-italic">{{ $post->title }}</figcaption>
            </figure>

            <div id="article-toc-box" class="d-none p-3 mb-4 border rounded-1 bg-body-tertiary">
              <div class="fw-bold small text-uppercase mb-2"><i class="fas fa-list-ul text-primary me-2"></i>Mục lục bài viết</div>
              <ul id="article-toc-list" class="mb-0 ps-3 small"></ul>
            </div>

            @if($post->video_url)
              <div class="mb-4 p-3 border rounded-1 bg-editorial-ink text-white d-flex justify-content-between align-items-center">
                <span><i class="fab fa-youtube text-danger me-2"></i>Video đính kèm</span>
                <a href="{{ $post->video_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-danger">Xem Video</a>
              </div>
            @endif

            <div id="article-content-body" class="blog-content mb-4">
              {!! $post->content !!}
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 border-top gap-3">
              <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="fw-bold small me-1">Từ khóa:</span>
                @forelse($post->tags as $t)
                  <a href="{{ route('blogs.index', ['tag' => $t->slug]) }}" class="btn btn-sm btn-outline-secondary rounded-1">#{{ $t->name }}</a>
                @empty
                  <span class="text-muted small">Tin tức chung</span>
                @endforelse
              </div>
              <div class="d-flex align-items-center gap-2">
                <span class="fw-bold small me-1">Chia sẻ:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary rounded-1"><i class="fab fa-facebook-f"></i></a>
                <a href="https://x.com/share?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-info rounded-1"><i class="fab fa-twitter"></i></a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->fullUrl()) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary rounded-1"><i class="fab fa-linkedin-in"></i></a>
              </div>
            </div>
          </article>

          @if($post->author)
            <div class="p-3 bg-body-tertiary border rounded-1 mb-4">
              <div class="d-flex flex-column flex-sm-row gap-3 align-items-center align-items-sm-start">
                <a href="{{ route('blogs.author', $post->author->username) }}">
                  <img src="{{ $post->author->avatar_url }}" alt="{{ $post->author->name }}" class="rounded-circle" style="width: 72px; height: 72px; object-fit: cover;" />
                </a>
                <div class="text-center text-sm-start flex-grow-1">
                  <div class="d-flex flex-wrap justify-content-center justify-content-sm-between align-items-center mb-1">
                    <h4 class="h6 fw-bold mb-0">
                      <a href="{{ route('blogs.author', $post->author->username) }}">{{ $post->author->name }}</a>
                    </h4>
                    <span class="badge bg-huit-navy">{{ $post->author->authorProfile?->designation ?? 'Biên tập viên' }}</span>
                  </div>
                  <p class="text-muted small mb-2">{{ $post->author->authorProfile?->about ?? $post->author->bio }}</p>
                  <div class="d-flex flex-wrap justify-content-center justify-content-sm-between align-items-center gap-2">
                    <a href="{{ route('blogs.author', $post->author->username) }}" class="small fw-semibold text-primary">
                      Xem thêm bài viết của {{ $post->author->name }} <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                    <x-follow-form
                      :action="route('subscriptions.author.toggle', $post->author)"
                      :following="$isFollowingAuthor"
                      label="Theo dõi tác giả"
                      active-label="Đang theo dõi"
                      :compact="true" />
                  </div>
                </div>
              </div>
            </div>
          @endif

          <div class="row g-3 mb-4 pb-4 border-bottom">
            <div class="col-md-6">
              @if($previousPost)
                <div class="border rounded-1 p-3 h-100">
                  <span class="news-meta"><i class="fas fa-arrow-left me-1"></i> Tin trước</span>
                  <h6 class="fw-bold mb-0 mt-1">
                    <a href="{{ route('blogs.show', $previousPost->slug) }}">{{ Str::limit($previousPost->title, 65) }}</a>
                  </h6>
                </div>
              @endif
            </div>
            <div class="col-md-6">
              @if($nextPost)
                <div class="border rounded-1 p-3 h-100 text-md-end">
                  <span class="news-meta">Tin tiếp theo <i class="fas fa-arrow-right ms-1"></i></span>
                  <h6 class="fw-bold mb-0 mt-1">
                    <a href="{{ route('blogs.show', $nextPost->slug) }}">{{ Str::limit($nextPost->title, 65) }}</a>
                  </h6>
                </div>
              @endif
            </div>
          </div>

          <!-- Bình luận -->
          <div id="comments-area">
            <div class="section-heading">
              <h3><i class="far fa-comments me-2"></i>Ý kiến bạn đọc ({{ $post->approvedComments->count() }})</h3>
            </div>

            @forelse($post->approvedComments as $c)
              <div class="border-bottom pb-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div class="d-flex align-items-center gap-2">
                    <img src="{{ $c->user?->avatar_url ?? asset(config('huit.defaults.avatar_user')) }}" alt="{{ $c->user?->name }}" class="rounded-circle" style="width: 30px; height: 30px; object-fit: cover;" />
                    <strong class="small">{{ $c->user?->name ?? 'Độc giả' }}</strong>
                    @if($c->user?->isAdmin() || $c->user?->isAuthor())
                      <span class="badge bg-primary" style="font-size: 10px;">Ban biên tập</span>
                    @endif
                  </div>
                  <span class="news-meta">{{ $c->created_at->diffForHumans() }}</span>
                </div>
                <p class="mb-2 small">{{ $c->comment }}</p>

                @if($c->replies->isNotEmpty())
                  <div class="ms-4 mt-2 ps-3 border-start border-2 border-primary">
                    @foreach($c->replies as $reply)
                      <div class="py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                          <strong class="small">{{ $reply->user?->name ?? 'Tác giả' }}</strong>
                          <span class="news-meta">{{ $reply->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="mb-0 small text-muted">{{ $reply->comment }}</p>
                      </div>
                    @endforeach
                  </div>
                @endif

                @auth
                  <details class="mt-2">
                    <summary class="small text-primary fw-semibold" style="cursor: pointer;">Trả lời bình luận</summary>
                    <form action="{{ route('blogs.comments.store', $post) }}" method="POST" class="mt-2">
                      @csrf
                      <input type="hidden" name="parent_id" value="{{ $c->id }}" />
                      <div class="input-group input-group-sm">
                        <input type="text" name="comment" class="form-control" placeholder="Viết câu trả lời..." required />
                        <button type="submit" class="btn btn-primary">Gửi</button>
                      </div>
                    </form>
                  </details>
                @endauth
              </div>
            @empty
              <p class="text-muted small mb-4">Chưa có ý kiến nào. Hãy là người đầu tiên chia sẻ quan điểm của bạn!</p>
            @endforelse

            <div class="mt-3">
              <h4 class="h6 fw-bold mb-2">Gửi ý kiến của bạn</h4>
              @auth
                <form action="{{ route('blogs.comments.store', $post) }}" method="POST">
                  @csrf
                  <div class="mb-2">
                    <textarea name="comment" rows="3" class="form-control" placeholder="Chia sẻ ý kiến của bạn về bài viết..." required>{{ old('comment') }}</textarea>
                  </div>
                  <button type="submit" class="btn btn-primary btn-sm px-3">
                    <i class="far fa-paper-plane me-1"></i> Gửi bình luận
                  </button>
                </form>
              @else
                <div class="p-3 rounded-1 bg-body-tertiary border d-flex justify-content-between align-items-center">
                  <span class="small">Vui lòng đăng nhập để tham gia thảo luận hoặc lưu bài viết.</span>
                  <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Đăng nhập</a>
                </div>
              @endauth
            </div>
          </div>
        </div>

        @include('public.partials.sidebar', [
          'categoriesHeading' => 'Chuyên mục nổi bật',
        ])
      </div>
    </div>
  </section>
@endsection
