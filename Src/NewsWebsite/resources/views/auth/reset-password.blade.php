@extends('layouts.public')

@section('title', 'Đặt lại mật khẩu | ' . $globalSettings['site_name'])

@section('content')
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-xl-5 col-md-7">
        <div class="mc-panel p-4 p-md-5">
          <div class="text-center mb-4">
            <h2 class="h3 fw-bold">Đặt lại mật khẩu mới</h2>
            <p class="text-muted small">Nhập mật khẩu mới cho tài khoản của bạn.</p>
          </div>

          <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}" />

            <div class="mb-3">
              <label class="form-label small fw-semibold" for="email">Địa chỉ Email</label>
              <input type="email" name="email" id="email" value="{{ old('email', $email) }}"
                     class="form-control form-control-lg @error('email') is-invalid @enderror"
                     placeholder="ban@example.com" required />
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold" for="password">Mật khẩu mới</label>
              <div class="password-input-wrapper position-relative">
                <input type="password" name="password" id="password"
                       class="form-control form-control-lg pe-5 @error('password') is-invalid @enderror"
                       placeholder="Tối thiểu 6 ký tự" required autofocus />
                <button type="button" class="password-toggle-btn" data-toggle-password="password" aria-label="Ẩn/hiện mật khẩu">
                  <svg class="eye-icon" id="eyeIcon-password" width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg>
                  <svg class="eye-off-icon" id="eyeOffIcon-password" width="20" height="20" viewBox="0 0 24 24" fill="none" style="display: none;"><path d="m1 1 22 22" stroke="currentColor" stroke-width="2"/></svg>
                </button>
              </div>
              @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label class="form-label small fw-semibold" for="password_confirmation">Xác nhận mật khẩu mới</label>
              <div class="password-input-wrapper position-relative">
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="form-control form-control-lg pe-5"
                       placeholder="Nhập lại mật khẩu mới" required />
                <button type="button" class="password-toggle-btn" data-toggle-password="password_confirmation" aria-label="Ẩn/hiện mật khẩu">
                  <svg class="eye-icon" id="eyeIcon-password_confirmation" width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg>
                  <svg class="eye-off-icon" id="eyeOffIcon-password_confirmation" width="20" height="20" viewBox="0 0 24 24" fill="none" style="display: none;"><path d="m1 1 22 22" stroke="currentColor" stroke-width="2"/></svg>
                </button>
              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
              Cập nhật mật khẩu
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection