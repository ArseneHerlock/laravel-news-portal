@extends('layouts.public')

@section('title', 'Đăng ký tài khoản | Huit')

@section('content')
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-xl-6 col-md-8">
        <div class="card border-0 shadow-sm p-4 p-md-5">
          <div class="text-center mb-4">
            <h2 class="h3 fw-bold">Tạo tài khoản mới</h2>
            <p class="text-muted small">Đăng ký tài khoản Độc giả để lưu bài viết, bình luận hoặc gửi yêu cầu làm Tác giả.</p>
          </div>

          <x-google-auth-button label="Đăng ký nhanh bằng Google" />

          <form method="POST" action="{{ route('register.submit') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label small fw-semibold" for="name">Họ và tên <span class="text-danger">*</span></label>
              <input type="text" name="name" id="name" value="{{ old('name') }}"
                     class="form-control @error('name') is-invalid @enderror"
                     placeholder="VD: Nguyễn Minh Tuấn" required />
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold" for="email">Địa chỉ Email <span class="text-danger">*</span></label>
              <input type="email" name="email" id="email" value="{{ old('email') }}"
                     class="form-control @error('email') is-invalid @enderror"
                     placeholder="ban@example.com" required />
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold" for="password">Mật khẩu <span class="text-danger">*</span></label>
                <x-password-input id="password" name="password" placeholder="Tối thiểu 6 ký tự" sizeClass="" :iconSize="18" />
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold" for="password_confirmation">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                <x-password-input id="password_confirmation" name="password_confirmation" placeholder="Nhập lại mật khẩu" sizeClass="" :iconSize="18" />
              </div>
            </div>

            <div class="p-3 mb-4 rounded border bg-body-tertiary">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="register_as_author" value="1" id="register_as_author" {{ old('register_as_author') ? 'checked' : '' }} />
                <label class="form-check-label fw-semibold small" for="register_as_author">
                  Đăng ký xin quyền Tác giả (cần Quản trị viên phê duyệt)
                </label>
              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">Tạo tài khoản</button>

            <div class="text-center small">
              Đã có tài khoản? <a href="{{ route('login') }}" class="fw-bold text-primary">Đăng nhập ngay</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
