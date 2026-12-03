@extends('layouts.portal')

@section('title', 'Đổi mật khẩu — Góc Tác giả | ' . $globalSettings['site_name'])
@section('page_heading', 'Đổi mật khẩu')

@section('content')
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="mc-panel p-4">
        <h5 class="fw-bold mb-1">Cập nhật mật khẩu tài khoản</h5>
        <p class="text-muted small mb-4 pb-2 border-bottom">Sử dụng mật khẩu mạnh từ 6 ký tự trở lên để bảo vệ tài khoản tác giả.</p>

        <form action="{{ route('author.password.update') }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label small fw-semibold" for="current_password">Mật khẩu hiện tại <span class="text-danger">*</span></label>
            <div class="password-input-wrapper position-relative">
              <input type="password" name="current_password" id="current_password" class="form-control pe-5" placeholder="Nhập mật khẩu hiện tại" required />
              <button type="button" class="password-toggle-btn" data-toggle-password="current_password" aria-label="Ẩn/hiện mật khẩu">
                <i class="far fa-eye"></i>
              </button>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold" for="password">Mật khẩu mới <span class="text-danger">*</span></label>
            <div class="password-input-wrapper position-relative">
              <input type="password" name="password" id="password" class="form-control pe-5" placeholder="Nhập mật khẩu mới" required />
              <button type="button" class="password-toggle-btn" data-toggle-password="password" aria-label="Ẩn/hiện mật khẩu">
                <i class="far fa-eye"></i>
              </button>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label small fw-semibold" for="password_confirmation">Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
            <div class="password-input-wrapper position-relative">
              <input type="password" name="password_confirmation" id="password_confirmation" class="form-control pe-5" placeholder="Nhập lại mật khẩu mới" required />
              <button type="button" class="password-toggle-btn" data-toggle-password="password_confirmation" aria-label="Ẩn/hiện mật khẩu">
                <i class="far fa-eye"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-primary">
            <i class="fas fa-key me-1"></i> Cập nhật mật khẩu
          </button>
        </form>
      </div>
    </div>
  </div>
@endsection
