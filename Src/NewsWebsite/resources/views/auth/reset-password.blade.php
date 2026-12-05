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
              <x-password-input id="password" name="password" placeholder="Tối thiểu 6 ký tự" :autofocus="true" />
              @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label class="form-label small fw-semibold" for="password_confirmation">Xác nhận mật khẩu mới</label>
              <x-password-input id="password_confirmation" name="password_confirmation" placeholder="Nhập lại mật khẩu mới" />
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