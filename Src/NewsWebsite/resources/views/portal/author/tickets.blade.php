@extends('layouts.portal')

@section('title', 'Phiếu hỗ trợ — Góc Tác giả | ' . $globalSettings['site_name'])
@section('page_heading', 'Hỗ trợ & Trao đổi với Ban biên tập')

@section('content')
  @php
    $tStatusMap = ['open' => 'Đang mở', 'in_progress' => 'Đang xử lý', 'closed' => 'Đã đóng'];
  @endphp

  <div class="mc-panel">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex flex-wrap gap-1">
        <a href="{{ route('author.tickets', ['status' => 'all']) }}" class="btn btn-sm {{ $statusFilter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">Tất cả</a>
        <a href="{{ route('author.tickets', ['status' => 'open']) }}" class="btn btn-sm {{ $statusFilter === 'open' ? 'btn-warning' : 'btn-outline-secondary' }}">Đang mở</a>
        <a href="{{ route('author.tickets', ['status' => 'in_progress']) }}" class="btn btn-sm {{ $statusFilter === 'in_progress' ? 'btn-info' : 'btn-outline-secondary' }}">Đang xử lý</a>
        <a href="{{ route('author.tickets', ['status' => 'closed']) }}" class="btn btn-sm {{ $statusFilter === 'closed' ? 'btn-secondary' : 'btn-outline-secondary' }}">Đã đóng</a>
      </div>

      <div class="d-flex gap-2 align-items-center">
        <form action="{{ route('author.tickets') }}" method="GET" class="d-flex gap-1">
          <input type="hidden" name="status" value="{{ $statusFilter }}" />
          <input type="search" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Mã phiếu, tiêu đề..." />
          <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fas fa-search"></i></button>
          @if($statusFilter !== 'all' || $search !== '')
            <a href="{{ route('author.tickets') }}" class="btn btn-sm btn-outline-secondary">Đặt lại</a>
          @endif
        </form>
        <a href="{{ route('author.tickets.create') }}" class="btn btn-sm btn-primary text-nowrap">
          <i class="fas fa-plus me-1"></i> Tạo phiếu hỗ trợ
        </a>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-3">Mã phiếu</th>
            <th>Tiêu đề yêu cầu</th>
            <th>Mức độ</th>
            <th>Trạng thái</th>
            <th>Ngày tạo</th>
            <th class="text-end pe-3">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tickets as $t)
            <tr>
              <td class="ps-3"><code>{{ $t->ticket_code }}</code></td>
              <td>
                <a href="{{ route('author.tickets.show', $t) }}" class="fw-bold d-block">{{ $t->subject }}</a>
                <span class="text-muted small">{{ $t->replies_count }} tin nhắn trao đổi</span>
              </td>
              <td><span class="mc-count-badge text-uppercase">{{ $t->priority }}</span></td>
              <td><span class="portal-badge {{ $t->status === 'open' ? 'pending' : ($t->status === 'closed' ? 'draft' : 'approved') }}">{{ $tStatusMap[$t->status] ?? $t->status }}</span></td>
              <td class="small text-muted">{{ $t->created_at->format('d/m/Y H:i') }}</td>
              <td class="text-end pe-3 text-nowrap">
                <a href="{{ route('author.tickets.show', $t) }}" class="btn btn-sm btn-outline-primary" title="Mở hội thoại">
                  <i class="far fa-eye"></i> Xem
                </a>
                <form action="{{ route('author.tickets.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa phiếu hỗ trợ này?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="far fa-trash-alt"></i></button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">
                Bạn chưa có phiếu hỗ trợ nào. Bấm "Tạo phiếu hỗ trợ" để gửi yêu cầu tới Ban biên tập.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($tickets->hasPages())
      <div class="p-3 border-top">
        {{ $tickets->links() }}
      </div>
    @endif
  </div>
@endsection
