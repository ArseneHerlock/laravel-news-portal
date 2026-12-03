@extends('layouts.public')

@section('title', 'Liên hệ Tòa soạn | Huit')

@section('content')
  <div class="breadcrumb-area py-3 bg-body-tertiary border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
          <li class="breadcrumb-item active" aria-current="page">Liên hệ</li>
        </ol>
      </nav>
    </div>
  </div>

  <section class="py-5">
    <div class="container">
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="card border-0 shadow-sm p-4 h-100 d-flex flex-row align-items-center gap-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;"><i class="fas fa-map-marker-alt"></i></div>
            <div>
              <h5 class="fw-bold mb-1">Địa chỉ Tòa soạn</h5>
              <p class="text-muted small mb-0">{{ $globalSettings['contact_address'] }}</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm p-4 h-100 d-flex flex-row align-items-center gap-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;"><i class="fas fa-envelope"></i></div>
            <div>
              <h5 class="fw-bold mb-1">Email Ban biên tập</h5>
              <p class="text-muted small mb-0">{{ $globalSettings['contact_email'] }}</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm p-4 h-100 d-flex flex-row align-items-center gap-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;"><i class="fas fa-phone-alt"></i></div>
            <div>
              <h5 class="fw-bold mb-1">Đường dây nóng</h5>
              <p class="text-muted small mb-0">{{ $globalSettings['contact_phone'] }}</p>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4 align-items-center">
        <div class="col-lg-5">
          <img src="{{ asset($globalSettings['contact_image']) }}" alt="{{ $globalSettings['site_name'] }}" class="img-fluid rounded shadow-sm" />
        </div>
        <div class="col-lg-7">
          <div class="card border-0 shadow-sm p-4 p-md-5">
            <h3 class="h4 fw-bold mb-2">Gửi tin nhắn cho chúng tôi</h3>
            <p class="text-muted small mb-4">Bạn có tin bài đóng góp, câu hỏi hợp tác hoặc góp ý cho nền tảng? Hãy gửi trực tiếp tới ban quản trị.</p>

            <form action="{{ route('pages.contact.submit') }}" method="POST">
              @csrf
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                  <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nguyễn Văn A" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Địa chỉ Email <span class="text-danger">*</span></label>
                  <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="ban@example.com" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Tiêu đề</label>
                  <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" placeholder="Gửi tin bài / Hợp tác / Hỗ trợ" />
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Số điện thoại (Tùy chọn)</label>
                  <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="+84 ..." />
                </div>
                <div class="col-12">
                  <label class="form-label small fw-semibold">Nội dung <span class="text-danger">*</span></label>
                  <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror" placeholder="Nhập nội dung tin nhắn..." required>{{ old('message') }}</textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary px-4 py-2">
                    <i class="far fa-paper-plane me-1"></i> Gửi tin nhắn
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
