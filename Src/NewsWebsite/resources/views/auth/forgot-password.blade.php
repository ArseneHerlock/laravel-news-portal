@extends('layouts.public')

@section('title', 'Quên mật khẩu | ' . $globalSettings['site_name'])

@section('content')
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-xl-5 col-md-7">
        <div class="mc-panel p-4 p-md-5">
          <div class="text-center mb-4">
            <h2 class="h3 fw-bold">Quên mật khẩu</h2>
            <p class="text-muted small">Nhập địa chỉ email đã đăng ký tài khoản, hệ thống sẽ gửi liên kết đặt lại mật khẩu cho bạn.</p>
          </div>

          @if(session('status'))
            <div class="alert alert-success small">
              <i class="fas fa-check-circle me-1"></i> {{ session('status') }}
            </div>
          @endif

          <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-4">
              <label class="form-label small fw-semibold" for="email">Địa chỉ Email</label>
              <input type="email" name="email" id="email" value="{{ old('email') }}"
                     class="form-control form-control-lg @error('email') is-invalid @enderror"
                     placeholder="ban@example.com" required autofocus />
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
              Gửi liên kết đặt lại mật khẩu
            </button>

            <div class="text-center small">
              <a href="{{ route('login') }}" class="text-primary fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Quay lại trang đăng nhập
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection