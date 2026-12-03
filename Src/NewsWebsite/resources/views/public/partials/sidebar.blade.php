<div class="col-lg-4 news-col-divider">
  @if($showSearch ?? true)
    <div class="mb-4">
      <div class="section-heading">
        <h4>{{ $searchHeading ?? 'Tìm kiếm' }}</h4>
      </div>
      <form action="{{ route('blogs.index') }}" method="GET">
        <div class="input-group input-group-sm">
          <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Từ khóa, tiêu đề, chủ đề..." />
          <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
        </div>
      </form>
    </div>
  @endif

  <div class="mb-4">
    <div class="section-heading">
      <h4>{{ $categoriesHeading ?? 'Chuyên mục' }}</h4>
    </div>
    <div class="list-group list-group-flush">
      @foreach($categories as $cat)
        <a href="{{ route('blogs.index', ['category' => $cat->slug]) }}"
           class="list-group-item list-group-item-action bg-transparent d-flex justify-content-between align-items-center px-0 py-2 {{ ($activeCategory?->id ?? null) === $cat->id ? 'fw-bold text-primary' : '' }}">
          <span class="small">{{ $cat->name }}</span>
          <span class="mc-count-badge">{{ $cat->posts_count }}</span>
        </a>
      @endforeach
    </div>
  </div>

  @if(($showRecent ?? true) && isset($recentPosts))
    <div class="mb-4">
      <div class="section-heading">
        <h4>Tin mới nhất</h4>
      </div>
      <div class="d-flex flex-column gap-3">
        @foreach($recentPosts as $rp)
          <div class="d-flex gap-3 align-items-start pb-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
            <a href="{{ route('blogs.show', $rp->slug) }}" class="flex-shrink-0">
              <img src="{{ $rp->image_url }}" alt="{{ $rp->title }}" class="horizontal-thumb" style="width: 78px; height: 56px;" />
            </a>
            <div>
              <h6 class="small fw-bold mb-1 lh-sm">
                <a href="{{ route('blogs.show', $rp->slug) }}">{{ Str::limit($rp->title, 58) }}</a>
              </h6>
              <span class="news-meta">{{ ($rp->published_at ?? $rp->created_at)->format('d/m/Y') }}</span>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  @if(($showTags ?? false) && isset($tags))
    <div>
      <div class="section-heading">
        <h4>Thẻ chủ đề</h4>
      </div>
      <div class="d-flex flex-wrap gap-2">
        @foreach($tags as $t)
          <a href="{{ route('blogs.index', ['tag' => $t->slug]) }}"
             class="btn btn-sm rounded-1 {{ ($activeTag?->id ?? null) === $t->id ? 'btn-primary' : 'btn-outline-secondary' }}">
            #{{ $t->name }}
          </a>
        @endforeach
      </div>
    </div>
  @endif
</div>
