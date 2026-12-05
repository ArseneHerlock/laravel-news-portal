<div class="tab-pane fade" id="tab-admin-feedback" role="tabpanel">
  <div class="row g-4" id="comments-section">
    <div class="col-lg-7">
      <div class="mc-panel h-100">
        <div class="p-3 border-bottom">
          <h5 class="mb-0 fw-bold">Bình luận bạn đọc gần đây</h5>
        </div>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead>
              <tr>
                <th class="ps-3">Độc giả &amp; Nội dung</th>
                <th>Trạng thái</th>
                <th class="text-end pe-3">Kiểm duyệt</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recentComments as $c)
                <tr>
                  <td class="ps-3">
                    <div class="fw-semibold small">{{ $c->user?->name ?? 'Độc giả' }}</div>
                    <div class="text-muted small">{{ Str::limit($c->comment, 68) }}</div>
                    @if($c->post)
                      <a href="{{ route('blogs.show', $c->post->slug) }}" class="small text-primary">{{ Str::limit($c->post->title, 40) }}</a>
                    @endif
                  </td>
                  <td><span class="portal-badge {{ $c->status }}">{{ $cStatusMap[$c->status] ?? $c->status }}</span></td>
                  <td class="text-end pe-3 text-nowrap">
                    @if($c->status !== 'approved')
                      <form action="{{ route('admin.comments.moderate', $c) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="approved" />
                        <button type="submit" class="btn btn-sm btn-outline-success py-0 px-2">Duyệt</button>
                      </form>
                    @endif
                    <form action="{{ route('admin.comments.destroy', $c) }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="3" class="text-center py-4 text-muted">Chưa có bình luận nào.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-5" id="messages-section">
      <div class="mc-panel h-100">
        <div class="p-3 border-bottom">
          <h5 class="mb-0 fw-bold">Hộp thư Liên hệ</h5>
        </div>
        <div class="p-3">
          @forelse($contactMessages as $msg)
            <div class="border p-3 mb-2 {{ $msg->is_read ? 'bg-body-tertiary' : 'border-warning' }}">
              <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                <strong class="small text-truncate">{{ $msg->name }} ({{ $msg->email }})</strong>
                @if(! $msg->is_read)
                  <form action="{{ route('admin.messages.read', $msg) }}" method="POST" class="flex-shrink-0">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-warning py-0 px-2" style="font-size: 11px;">Đã đọc</button>
                  </form>
                @else
                  <span class="mc-count-badge">Đã đọc</span>
                @endif
              </div>
              <div class="fw-semibold small text-primary">{{ $msg->subject }}</div>
              <p class="small text-muted mb-0">{{ Str::limit($msg->message, 110) }}</p>
            </div>
          @empty
            <p class="text-muted small mb-0">Chưa có tin nhắn liên hệ nào.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>
