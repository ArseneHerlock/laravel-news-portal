@extends('layouts.portal')

@section('title', $ticket->ticket_code . ' — Hội thoại Hỗ trợ | ' . $globalSettings['site_name'])
@section('page_heading', 'Hội thoại Hỗ trợ: ' . $ticket->ticket_code)

@section('content')
  @php
    $tStatusMap = ['open' => 'Đang mở', 'in_progress' => 'Đang xử lý', 'closed' => 'Đã đóng'];
  @endphp

  <div class="mc-panel">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <div class="d-flex align-items-center gap-2">
          <code>{{ $ticket->ticket_code }}</code>
          <h5 class="mb-0 fw-bold">{{ $ticket->subject }}</h5>
          <span class="portal-badge {{ $ticket->status === 'open' ? 'pending' : ($ticket->status === 'closed' ? 'draft' : 'approved') }}">
            {{ $tStatusMap[$ticket->status] ?? $ticket->status }}
          </span>
        </div>
      </div>

      <div class="d-flex gap-2">
        @if($ticket->status !== 'closed')
          <form action="{{ route('author.tickets.close', $ticket) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-sm btn-outline-success"><i class="fas fa-check me-1"></i>Đóng phiếu</button>
          </form>
        @endif
        <a href="{{ route('author.tickets') }}" class="btn btn-sm btn-outline-secondary">Quay lại</a>
      </div>
    </div>

    <!-- Luồng hội thoại -->
    <div class="p-4 d-flex flex-column gap-3 bg-body-tertiary" style="min-height: 240px;">
      @foreach($ticket->replies as $reply)
        @php
          $isMe = $reply->user_id === auth()->id();
        @endphp
        <div class="d-flex {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
          <div class="p-3 border {{ $isMe ? 'bg-primary text-white border-dark' : 'mc-panel' }}" style="max-width: 75%;">
            <div class="d-flex justify-content-between align-items-center gap-3 mb-1 small {{ $isMe ? 'text-white-50' : 'text-muted' }}">
              <strong>{{ $reply->user?->name ?? 'Thành viên' }}</strong>
              <span>{{ $reply->created_at->format('H:i · d/m/Y') }}</span>
            </div>
            <div class="small">{{ $reply->message }}</div>
            @if($reply->file_attachment)
              <div class="mt-2 pt-2 border-top border-opacity-25">
                <a href="{{ asset($reply->file_attachment) }}" target="_blank" class="small fw-semibold {{ $isMe ? 'text-warning' : 'text-primary' }}">
                  <i class="fas fa-paperclip me-1"></i>Xem tệp đính kèm
                </a>
              </div>
            @endif
          </div>
        </div>
      @endforeach
    </div>

    <!-- Khung trả lời mới -->
    <div class="p-3 border-top">
      <form action="{{ route('author.tickets.reply', $ticket) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <textarea name="message" rows="3" class="form-control mb-2" placeholder="Nhập tin nhắn phản hồi..." required></textarea>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.webp,.pdf" class="form-control form-control-sm" style="max-width: 280px;" />
          <button type="submit" class="btn btn-sm btn-primary px-4">
            <i class="fas fa-paper-plane me-1"></i> Gửi tin nhắn
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
