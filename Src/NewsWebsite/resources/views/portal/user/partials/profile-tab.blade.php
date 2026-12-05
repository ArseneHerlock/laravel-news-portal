<div class="tab-pane fade" id="tab-reader-profile" role="tabpanel">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="mc-panel">
        <div class="p-3 border-bottom">
          <h5 class="mb-0 fw-bold">Hồ sơ cá nhân</h5>
        </div>
        <div class="p-3">
          <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Họ và tên</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control form-control-sm" required />
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Số điện thoại</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control form-control-sm" />
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Ảnh đại diện</label>
                <input type="file" name="avatar" accept="image/*" class="form-control form-control-sm" />
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Giới thiệu ngắn</label>
                <textarea name="bio" rows="3" class="form-control form-control-sm">{{ old('bio', $user->bio) }}</textarea>
              </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm mt-3">Lưu thay đổi hồ sơ</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="mc-panel">
        <div class="p-3 border-bottom">
          <h5 class="mb-0 fw-bold">Đổi mật khẩu</h5>
        </div>
        <div class="p-3">
          <form action="{{ route('user.password.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-2">
              <label class="form-label small fw-semibold">Mật khẩu hiện tại</label>
              <input type="password" name="current_password" class="form-control form-control-sm" required />
            </div>
            <div class="mb-2">
              <label class="form-label small fw-semibold">Mật khẩu mới</label>
              <input type="password" name="password" class="form-control form-control-sm" required />
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Xác nhận mật khẩu mới</label>
              <input type="password" name="password_confirmation" class="form-control form-control-sm" required />
            </div>
            <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Cập nhật mật khẩu</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
