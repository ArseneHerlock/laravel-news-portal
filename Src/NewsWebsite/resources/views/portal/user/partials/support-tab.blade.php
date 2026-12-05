<div class="tab-pane fade" id="tab-reader-support" role="tabpanel">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="mc-panel">
        <div class="p-3 border-bottom">
          <h5 class="mb-0 fw-bold">Phiếu hỗ trợ kỹ thuật &amp; biên tập</h5>
        </div>
        <div class="p-3">
          <form action="{{ route('user.tickets.store') }}" method="POST" class="row g-2 mb-4 pb-3 border-bottom">
            @csrf
            <div class="col-sm-8">
              <input type="text" name="subject" class="form-control form-control-sm" placeholder="Tiêu đề yêu cầu *" required />
            </div>
            <div class="col-sm-4">
              <select name="priority" class="form-select form-select-sm" required>
                <option value="low">Mức: Thấp</option>
                <option value="medium" selected>Mức: Trung bình</option>
                <option value="high">Mức: Cao</option>
              </select>
            </div>
            <div class="col-12">
              <textarea name="message" rows="2" class="form-control form-control-sm" placeholder="Mô tả vấn đề hoặc yêu cầu của bạn..." required></textarea>
            </div>
            <div class="col-12 text-end">
              <button type="submit" class="btn btn-sm btn-primary">
                <i class="fas fa-paper-plane me-1"></i>Gửi phiếu hỗ trợ
              </button>
            </div>
          </form>

          @forelse($tickets as $t)
            @php
              $tStatusLabel = ['open' => 'Đang mở', 'in_progress' => 'Đang xử lý', 'closed' => 'Đã đóng'][$t->status] ?? $t->status;
            @endphp
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
              <div>
                <code class="small me-1">{{ $t->ticket_code }}</code>
                <span class="fw-semibold small">{{ $t->subject }}</span>
              </div>
              <div class="d-flex gap-2 align-items-center">
                <span class="mc-count-badge text-uppercase">{{ $t->priority }}</span>
                <span class="portal-badge {{ $t->status === 'open' ? 'pending' : 'approved' }}">{{ $tStatusLabel }}</span>
              </div>
            </div>
          @empty
            <p class="text-muted small mb-0">Bạn chưa gửi phiếu hỗ trợ nào.</p>
          @endforelse
        </div>
      </div>
    </div>

    @if($user->isUser())
      <div class="col-lg-5">
        <div class="mc-panel">
          <div class="p-3 border-bottom">
            <h5 class="mb-0 fw-bold">Đăng ký làm Tác giả</h5>
          </div>
          <div class="p-3">
            <p class="text-muted small">Bạn muốn viết và gửi bài lên Huit? Hãy gửi hồ sơ để Quản trị viên xét duyệt.</p>
            <form action="{{ route('user.request-author') }}" method="POST">
              @csrf
              <div class="mb-2">
                <label class="form-label small fw-semibold">Chức danh / Chuyên môn</label>
                <input type="text" name="designation" value="{{ old('designation', $user->authorProfile?->designation) }}" class="form-control form-control-sm" placeholder="VD: Cây bút Công nghệ & AI" required />
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Kinh nghiệm viết bài</label>
                <textarea name="about" rows="3" class="form-control form-control-sm" required>{{ old('about', $user->authorProfile?->about) }}</textarea>
              </div>
              <button type="submit" class="btn btn-sm btn-primary w-100">Gửi đơn xin làm Tác giả</button>
            </form>
          </div>
        </div>
      </div>
    @endif
  </div>
</div>
