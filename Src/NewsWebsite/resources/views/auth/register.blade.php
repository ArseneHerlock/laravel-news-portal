@extends('layouts.public')

@section('title', 'Đăng ký Tài khoản | Zaira News')

@section('content')
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-xl-6 col-md-8">
        <div class="card border-0 shadow-sm p-4 p-md-5">
          <div class="text-center mb-4">
            <h2 class="h3 fw-bold">Tạo tài khoản mới</h2>
            <p class="text-muted small">Tham gia cộng đồng tin tức mã nguồn mở với tư cách Độc giả hoặc Cộng tác viên.</p>
          </div>

          <form method="POST" action="{{ route('register.submit') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label small fw-semibold" for="name">Họ và tên <span class="text-danger">*</span></label>
              <input type="text" name="name" id="name" value="{{ old('name') }}"
                     class="form-control @error('name') is-invalid @enderror"
                     placeholder="Nhập họ và tên" required />
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold" for="username">Tên đăng nhập (URL)</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}"
                       class="form-control @error('username') is-invalid @enderror"
                       placeholder="VD: minh-tuan (không bắt buộc)" />
                @error('username')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold" for="email">Địa chỉ Email <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="email@example.com" required />
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold" for="password">Mật khẩu <span class="text-danger">*</span></label>
                <div class="password-input-wrapper position-relative">
                  <input type="password" name="password" id="password"
                         class="form-control @error('password') is-invalid @enderror"
                         placeholder="Tối thiểu 6 ký tự" required />
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold" for="password_confirmation">Xác nhận Mật khẩu <span class="text-danger">*</span></label>
                <div class="password-input-wrapper position-relative">
                  <input type="password" name="password_confirmation" id="password_confirmation"
                         class="form-control"
                         placeholder="Nhập lại mật khẩu" required />
                </div>
              </div>
            </div>

            <div class="p-3 mb-4 rounded border bg-body-tertiary">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="register_as_author" value="1" id="register_as_author" {{ old('register_as_author') ? 'checked' : '' }} />
                <label class="form-check-label fw-semibold small" for="register_as_author">
                  Đăng ký làm Cộng tác viên (Cho phép viết bài và gửi duyệt)
                </label>
              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">Tạo tài khoản</button>

            <div class="text-center small">
              Đã có tài khoản? <a href="{{ route('login') }}" class="fw-bold text-primary">Đăng nhập</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection