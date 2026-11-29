@extends('layouts.portal')

@section('title', 'Cài đặt Tài khoản — Zaira News')
@section('page_heading', 'Cài đặt Tài khoản Độc giả')

@section('content')
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold"><i class="fas fa-user-edit text-primary me-2"></i>Hồ sơ cá nhân</h5>
        </div>
        <div class="card-body p-4">
          <form action="{{ route('user.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label small fw-semibold">Họ và tên</label>
              <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required />
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Số điện thoại</label>
              <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" />
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Giới thiệu ngắn</label>
              <textarea name="bio" rows="3" class="form-control">{{ old('bio', $user->bio) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Lưu thay đổi</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold"><i class="fas fa-lock text-secondary me-2"></i>Đổi mật khẩu</h5>
        </div>
        <div class="card-body p-4">
          <form action="{{ route('user.password.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label small fw-semibold">Mật khẩu hiện tại</label>
              <input type="password" name="current_password" class="form-control" required />
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Mật khẩu mới</label>
              <input type="password" name="password" class="form-control" required />
            </div>
            <div class="mb-4">
              <label class="form-label small fw-semibold">Xác nhận mật khẩu mới</label>
              <input type="password" name="password_confirmation" class="form-control" required />
            </div>
            <button type="submit" class="btn btn-secondary w-100">Cập nhật mật khẩu</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection