@extends('layouts.public')

@section('title', 'Đăng nhập | ' . $globalSettings['site_name'])

@section('content')
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-xl-6 col-md-8">
        <div class="mc-panel p-4 p-md-5">
          <div class="text-center mb-4">
            <h2 class="h3 fw-bold">Đăng nhập tài khoản</h2>
            <p class="text-muted small">Quản lý bài viết đã lưu, tham gia bình luận hoặc truy cập không gian biên tập.</p>
          </div>

          @if(\App\Http\Controllers\AuthController::isDemoEnabled())
            @php
              $demoPass = config('huit.demo.password');
              $demoAccounts = config('huit.demo.accounts');
            @endphp
            <div class="p-3 mb-4 border bg-body-tertiary">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-bold text-uppercase"><i class="fas fa-key text-primary me-1"></i> Tài khoản dùng thử (Bấm để điền nhanh)</span>
                <span class="badge bg-secondary">Mật khẩu: {{ $demoPass }}</span>
              </div>
              <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary" data-demo-email="{{ $demoAccounts['user'] }}" data-demo-pass="{{ $demoPass }}">
                  <i class="fas fa-user me-1"></i> Độc giả ({{ $demoAccounts['user'] }})
                </button>
                <button type="button" class="btn btn-sm btn-outline-success" data-demo-email="{{ $demoAccounts['author'] }}" data-demo-pass="{{ $demoPass }}">
                  <i class="fas fa-pen-nib me-1"></i> Tác giả ({{ $demoAccounts['author'] }})
                </button>
                <button type="button" class="btn btn-sm btn-outline-dark" data-demo-email="{{ $demoAccounts['admin'] }}" data-demo-pass="{{ $demoPass }}">
                  <i class="fas fa-shield-alt me-1"></i> Quản trị ({{ $demoAccounts['admin'] }})
                </button>
              </div>
            </div>
          @endif

          <x-google-auth-button label="Đăng nhập bằng Google" />

          <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label small fw-semibold" for="email">Địa chỉ Email</label>
              <input type="email" name="email" id="email" value="{{ old('email') }}"
                     class="form-control form-control-lg @error('email') is-invalid @enderror"
                     placeholder="Nhập email của bạn" required autofocus />
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center">
                <label class="form-label small fw-semibold mb-1" for="password">Mật khẩu</label>
                <a href="{{ route('password.request') }}" class="small text-primary">Quên mật khẩu?</a>
              </div>
              <div class="password-input-wrapper position-relative">
                <input type="password" name="password" id="password"
                       class="form-control form-control-lg pe-5 @error('password') is-invalid @enderror"
                       placeholder="Nhập mật khẩu" required />
                <button type="button" class="password-toggle-btn" data-toggle-password="password" aria-label="Ẩn/hiện mật khẩu">
                  <svg class="eye-icon" id="eyeIcon-password" width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg>
                  <svg class="eye-off-icon" id="eyeOffIcon-password" width="20" height="20" viewBox="0 0 24 24" fill="none" style="display: none;"><path d="m1 1 22 22" stroke="currentColor" stroke-width="2"/><path d="m6.71 6.71c-1.82 1.31-3.71 3.64-3.71 5.29s4 8 11 8c1.75 0 3.35-.39 4.71-1.07" stroke="currentColor" stroke-width="2"/></svg>
                </button>
              </div>
              @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" />
                <label class="form-check-label small" for="remember">Ghi nhớ đăng nhập</label>
              </div>
              <div class="small">
                <a href="{{ route('author.login') }}" class="text-muted me-2">Cổng Tác giả</a> •
                <a href="{{ route('admin.login') }}" class="text-muted ms-2">Cổng Quản trị</a>
              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">Đăng nhập</button>

            <div class="text-center small">
              Chưa có tài khoản? <a href="{{ route('register') }}" class="fw-bold text-primary">Đăng ký tại đây</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection