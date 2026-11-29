@extends('layouts.portal')

@section('title', 'Yêu cầu hỗ trợ — Quản trị')
@section('page_heading', 'Yêu cầu hỗ trợ')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold"><i class="fas fa-headset text-warning me-2"></i>Ticket của độc giả</h5></div>
    <div class="card-body">
      @forelse($tickets as $ticket)
        <article class="border rounded p-3 mb-4">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div><h6 class="fw-bold mb-1">{{ $ticket->subject }}</h6><div class="small text-muted">{{ $ticket->ticket_code }} · {{ $ticket->user->name }} ({{ $ticket->user->email }}) · {{ $ticket->priority }} · {{ $ticket->created_at->format('d/m/Y H:i') }}</div></div>
            <form action="{{ route('admin.tickets.status', $ticket) }}" method="POST" class="d-flex gap-2">@csrf @method('PATCH')<select name="status" class="form-select form-select-sm"><option value="open" @selected($ticket->status === 'open')>Mới</option><option value="in_progress" @selected($ticket->status === 'in_progress')>Đang xử lý</option><option value="closed" @selected($ticket->status === 'closed')>Đã đóng</option></select><button class="btn btn-sm btn-outline-primary" type="submit">Cập nhật</button></form>
          </div>
          <div class="mt-3">
            @foreach($ticket->replies as $reply)
              <div class="border-start border-3 {{ $reply->user_id === $ticket->user_id ? 'border-secondary' : 'border-primary' }} ps-3 py-1 mb-2"><strong class="small">{{ $reply->user->name }}</strong><span class="small text-muted ms-2">{{ $reply->created_at->format('d/m/Y H:i') }}</span><p class="mb-0">{{ $reply->message }}</p></div>
            @endforeach
          </div>
          @if($ticket->status !== 'closed')
            <form action="{{ route('admin.tickets.reply', $ticket) }}" method="POST" class="d-flex gap-2 mt-3">@csrf<textarea name="message" class="form-control" rows="2" maxlength="2000" placeholder="Phản hồi độc giả..." required></textarea><button class="btn btn-primary text-nowrap" type="submit">Gửi phản hồi</button></form>
          @endif
        </article>
      @empty
        <div class="text-center py-5 text-muted">Chưa có yêu cầu hỗ trợ nào.</div>
      @endforelse
    </div>
    @if($tickets->hasPages())<div class="card-footer bg-white">{{ $tickets->links() }}</div>@endif
  </div>
@endsection
