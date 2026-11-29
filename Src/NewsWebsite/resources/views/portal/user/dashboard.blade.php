@extends('layouts.portal')

@section('title', 'Bảng điều khiển Độc giả — Zaira News')
@section('page_heading', 'Trang Độc giả — Bài viết đã lưu & Bình luận')

@section('content')
  <div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Bài viết đã lưu</div>
          <div class="h3 fw-bold mb-0 mt-1">{{ $stats['bookmarks_count'] }}</div>
        </div>
        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-bookmark fa-lg"></i>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Tổng bình luận</div>
          <div class="h3 fw-bold mb-0 mt-1">{{ $stats['comments_count'] }}</div>
        </div>
        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-comments fa-lg"></i>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Bình luận đã duyệt</div>
          <div class="h3 fw-bold mb-0 mt-1">{{ $stats['approved_comments'] }}</div>
        </div>
        <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-check-double fa-lg"></i>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Yêu cầu hỗ trợ</div>
          <div class="h3 fw-bold mb-0 mt-1">{{ $stats['tickets_count'] }}</div>
        </div>
        <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
          <i class="fas fa-headset fa-lg"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-12" id="tickets-section" style="scroll-margin-top: 1rem;">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold"><i class="fas fa-headset text-warning me-2"></i>Yêu cầu hỗ trợ</h5></div>
        <div class="card-body">
          <form action="{{ route('user.tickets.store') }}" method="POST" class="row g-3 mb-4">
            @csrf
            <div class="col-md-5"><label class="form-label" for="ticket-subject">Tiêu đề</label><input id="ticket-subject" name="subject" class="form-control" maxlength="255" value="{{ old('subject') }}" required></div>
            <div class="col-md-3"><label class="form-label" for="ticket-priority">Mức độ ưu tiên</label><select id="ticket-priority" name="priority" class="form-select" required><option value="low">Thấp</option><option value="medium" selected>Trung bình</option><option value="high">Cao</option></select></div>
            <div class="col-12"><label class="form-label" for="ticket-message">Nội dung</label><textarea id="ticket-message" name="message" class="form-control" rows="3" maxlength="2000" required>{{ old('message') }}</textarea></div>
            <div class="col-12"><button class="btn btn-primary" type="submit">Gửi yêu cầu</button></div>
          </form>
          @forelse($tickets as $ticket)
            <article class="border rounded p-3 mb-3">
              <div class="d-flex flex-wrap justify-content-between gap-2"><strong>{{ $ticket->subject }}</strong><span class="portal-badge {{ $ticket->status }}">{{ ['open' => 'Mới', 'in_progress' => 'Đang xử lý', 'closed' => 'Đã đóng'][$ticket->status] ?? $ticket->status }}</span></div>
              <div class="small text-muted mb-3">{{ $ticket->ticket_code }} · {{ $ticket->priority }} · {{ $ticket->created_at->format('d/m/Y H:i') }}</div>
              @foreach($ticket->replies as $reply)
                <div class="border-start border-3 ps-3 py-1 mb-2"><strong class="small">{{ $reply->user_id === $user->id ? 'Bạn' : 'Bộ phận hỗ trợ' }}</strong><p class="mb-0">{{ $reply->message }}</p></div>
              @endforeach
              @if($ticket->status !== 'closed')
                <form action="{{ route('user.tickets.reply', $ticket) }}" method="POST" class="d-flex gap-2 mt-3">@csrf<input name="message" class="form-control" maxlength="2000" placeholder="Viết phản hồi..." required><button class="btn btn-outline-primary text-nowrap" type="submit">Trả lời</button></form>
              @endif
            </article>
          @empty
            <p class="text-muted mb-0">Bạn chưa có yêu cầu hỗ trợ nào.</p>
          @endforelse
        </div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
          <h5 class="mb-0 fw-bold"><i class="fas fa-bookmark text-primary me-2"></i>Danh sách đọc đã lưu</h5>
          <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-outline-primary">Khám phá thêm</a>
        </div>
        <div class="card-body p-0">
          @if($bookmarks->isEmpty())
            <div class="text-center py-5 text-muted">
              <i class="far fa-bookmark fa-2x mb-3"></i>
              <p class="mb-2">Bạn chưa lưu bài viết nào.</p>
              <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-primary">Khám phá kho tin tức</a>
            </div>
          @else
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="ps-4">Bài viết</th>
                    <th>Danh mục</th>
                    <th>Ngày lưu</th>
                    <th class="text-end pe-4">Hành động</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($bookmarks as $bm)
                    @if($bm->post)
                      <tr>
                        <td class="ps-4">
                          <a href="{{ route('blogs.show', $bm->post->slug) }}" class="fw-semibold text-dark">
                            {{ Str::limit($bm->post->title, 55) }}
                          </a>
                          <div class="text-muted small">Bởi {{ $bm->post->author?->name }}</div>
                        </td>
                        <td>
                          <span class="badge bg-primary bg-opacity-10 text-primary">{{ $bm->post->category?->name ?? 'Tin tức' }}</span>
                        </td>
                        <td class="small text-muted">{{ $bm->created_at->format('d/m/Y') }}</td>
                        <td class="text-end pe-4">
                          <a href="{{ route('blogs.show', $bm->post->slug) }}" class="btn btn-sm btn-outline-secondary me-1">Đọc</a>
                          <form action="{{ route('blogs.bookmark.toggle', $bm->post) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa bài viết khỏi danh sách đã lưu?');">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="fas fa-trash-alt"></i></button>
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

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold"><i class="far fa-comments text-success me-2"></i>Bình luận gần đây</h5>
        </div>
        <div class="card-body">
          @forelse($comments as $c)
            <div class="border-bottom pb-3 mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <a href="{{ $c->post ? route('blogs.show', $c->post->slug) : '#' }}" class="fw-semibold small text-primary">
                  {{ $c->post?->title ?? 'Bài viết đã bị xóa' }}
                </a>
                <span class="portal-badge {{ $c->status }}">{{ ucfirst($c->status) }}</span>
              </div>
              <p class="small mb-1">{{ $c->comment }}</p>
              <span class="text-muted" style="font-size: 11px;">Đã đăng {{ $c->created_at->diffForHumans() }}</span>
            </div>
          @empty
            <p class="text-muted small mb-0">Bạn chưa có bình luận nào.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
@endsection
