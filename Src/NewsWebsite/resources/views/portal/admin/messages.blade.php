@extends('layouts.portal')

@section('title', 'Hộp thư Liên hệ — Admin')
@section('page_heading', 'Tin nhắn từ Độc giả & Đối tác')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <h5 class="mb-0 fw-bold"><i class="fas fa-envelope-open-text text-warning me-2"></i>Hộp thư đến</h5>
    </div>
    <div class="card-body p-4">
      <div class="row g-4">
        @forelse($contactMessages as $msg)
          <div class="col-md-6">
            <div class="border rounded p-3 h-100 {{ $msg->is_read ? 'bg-light' : 'border-warning shadow-sm' }}">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <strong>{{ $msg->name }} <span class="text-muted fw-normal">({{ $msg->email }})</span></strong>
                @if(! $msg->is_read)
                  <form action="{{ route('admin.messages.read', $msg) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-warning py-1 px-2" style="font-size: 11px;">Đánh dấu đã đọc</button>
                  </form>
                @else
                  <span class="badge bg-secondary">Đã đọc</span>
                @endif
              </div>
              <div class="fw-semibold text-primary mb-1">{{ $msg->subject }}</div>
              <p class="small text-muted mb-2">{{ $msg->message }}</p>
              <div class="text-end text-muted" style="font-size: 11px;">Gửi lúc: {{ $msg->created_at->format('d/m/Y H:i') }}</div>
            </div>
          </div>
        @empty
          <div class="col-12 text-center py-5 text-muted">Chưa có tin nhắn liên hệ nào.</div>
        @endforelse
      </div>
    </div>
    @if($contactMessages->hasPages())
      <div class="card-footer bg-white py-3">{{ $contactMessages->links() }}</div>
    @endif
  </div>
@endsection