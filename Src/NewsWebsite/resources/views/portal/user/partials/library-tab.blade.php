<div class="tab-pane fade show active" id="tab-reader-library" role="tabpanel">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="mc-panel">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
          <h5 class="mb-0 fw-bold">Danh sách bài đã lưu</h5>
          <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-outline-primary">Đọc thêm tin</a>
        </div>
        <div class="p-3">
          @if($bookmarks->isEmpty())
            <div class="text-center py-4 text-muted">
              <p class="mb-2">Danh sách bài đã lưu đang trống.</p>
              <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-primary">Khám phá bài viết</a>
            </div>
          @else
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr>
                    <th>Bài viết</th>
                    <th>Ngày lưu</th>
                    <th class="text-end">Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($bookmarks as $bm)
                    @if($bm->post)
                      <tr>
                        <td>
                          <a href="{{ route('blogs.show', $bm->post->slug) }}" class="fw-semibold d-block">
                            {{ Str::limit($bm->post->title, 52) }}
                          </a>
                          <span class="mc-count-badge mt-1">{{ $bm->post->category?->name ?? 'Tin tức' }}</span>
                        </td>
                        <td class="small text-muted text-nowrap">{{ $bm->created_at->format('d/m/Y') }}</td>
                        <td class="text-end text-nowrap">
                          <a href="{{ route('blogs.show', $bm->post->slug) }}" class="btn btn-sm btn-outline-secondary me-1">Đọc</a>
                          <form action="{{ route('blogs.bookmark.toggle', $bm->post) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Bỏ lưu">
                              <i class="fas fa-trash-alt"></i>
                            </button>
                          </form>
                        </td>
                      </tr>
                    @endif
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-5 d-flex flex-column gap-4">
      <div class="mc-panel">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
          <h5 class="mb-0 fw-bold">Đang theo dõi qua Email</h5>
          <span class="mc-count-badge">{{ ($subscriptions ?? collect())->count() }}</span>
        </div>
        <div class="p-3">
          @forelse(($subscriptions ?? collect()) as $sub)
            <div class="d-flex justify-content-between align-items-center gap-2 {{ ! $loop->last ? 'border-bottom pb-2 mb-2' : '' }}">
              <div class="small">
                @if($sub->followable instanceof \App\Models\User)
                  <span class="badge bg-primary me-1">Tác giả</span>
                  <a href="{{ route('blogs.author', $sub->followable->username) }}" class="fw-semibold">{{ $sub->followable->name }}</a>
                @elseif($sub->followable instanceof \App\Models\Category)
                  <span class="badge bg-success me-1">Chuyên mục</span>
                  <a href="{{ route('blogs.index', ['category' => $sub->followable->slug]) }}" class="fw-semibold">{{ $sub->followable->name }}</a>
                @endif
              </div>
              <a href="{{ route('subscriptions.unsubscribe', $sub->unsubscribe_token) }}" class="btn btn-sm btn-outline-danger text-nowrap">
                Bỏ theo dõi
              </a>
            </div>
          @empty
            <p class="text-muted small mb-0">Bạn chưa theo dõi tác giả hoặc chuyên mục nào.</p>
          @endforelse
        </div>
      </div>

      <div class="mc-panel flex-grow-1">
        <div class="p-3 border-bottom">
          <h5 class="mb-0 fw-bold">Bình luận gần đây</h5>
        </div>
        <div class="p-3">
          @forelse($comments as $c)
            @php
              $cStatusLabel = ['approved' => 'Đã duyệt', 'pending' => 'Chờ duyệt', 'rejected' => 'Từ chối'][$c->status] ?? $c->status;
            @endphp
            <div class="{{ ! $loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                <a href="{{ $c->post ? route('blogs.show', $c->post->slug) : '#' }}" class="fw-semibold small text-primary text-truncate">
                  {{ $c->post?->title ?? 'Bài viết đã xóa' }}
                </a>
                <span class="portal-badge {{ $c->status }} flex-shrink-0">{{ $cStatusLabel }}</span>
              </div>
              <p class="small mb-1">{{ $c->comment }}</p>
              <span class="text-muted" style="font-size: 11px;">{{ $c->created_at->diffForHumans() }}</span>
            </div>
          @empty
            <p class="text-muted small mb-0">Bạn chưa bình luận bài viết nào.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>
