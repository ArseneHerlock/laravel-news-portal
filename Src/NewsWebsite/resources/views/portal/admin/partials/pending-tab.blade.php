<div class="tab-pane fade show active" id="tab-admin-pending" role="tabpanel">
  <div class="mc-panel">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
      <h5 class="mb-0 fw-bold">Hàng đợi Kiểm duyệt Bài viết</h5>
      <div class="d-flex gap-2">
        <a href="{{ route('admin.posts') }}" class="btn btn-sm btn-outline-primary">
          Tất cả bài viết ({{ $stats['total_posts'] }})
        </a>
        <a href="{{ route('author.posts.create') }}" class="btn btn-sm btn-primary">
          <i class="fas fa-plus me-1"></i>Viết bài mới
        </a>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-3">Bài viết</th>
            <th>Tác giả</th>
            <th>Chuyên mục</th>
            <th class="text-end pe-3">Quyết định</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pendingPosts as $pp)
            <tr>
              <td class="ps-3">
                <a href="{{ route('blogs.show', $pp->slug) }}" class="fw-bold d-block">{{ $pp->title }}</a>
                <span class="text-muted small">{{ Str::limit($pp->summary, 70) }} · {{ $pp->created_at->diffForHumans() }}</span>
              </td>
              <td class="small fw-semibold text-nowrap">{{ $pp->author?->name }}</td>
              <td><span class="mc-count-badge">{{ $pp->category?->name }}</span></td>
              <td class="text-end pe-3 text-nowrap">
                <div class="d-inline-flex gap-1 align-items-center">
                  <a href="{{ route('blogs.show', $pp->slug) }}" class="btn btn-sm btn-outline-secondary" title="Xem">
                    <i class="far fa-eye"></i>
                  </a>
                  <form action="{{ route('admin.posts.moderate', $pp) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="published" />
                    <button type="submit" class="btn btn-sm btn-success">
                      <i class="fas fa-check me-1"></i>Duyệt
                    </button>
                  </form>
                  <form action="{{ route('admin.posts.moderate', $pp) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="const note = prompt('Nhập lý do từ chối bài viết này:', 'Vui lòng bổ sung trích dẫn và chỉnh sửa lại bố cục.'); if(note === null) return false; this.querySelector('[name=rejection_reason]').value = note;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="rejected" />
                    <input type="hidden" name="rejection_reason" value="" />
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                      <i class="fas fa-times"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center py-4 text-muted">
                <i class="fas fa-check-circle text-success me-1"></i> Hiện không có bài viết nào đang chờ duyệt.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
