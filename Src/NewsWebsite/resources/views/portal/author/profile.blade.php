@extends('layouts.portal')

@section('title', 'Hồ sơ Tác giả — ' . $globalSettings['site_name'])
@section('page_heading', 'Cập nhật Hồ sơ Tác giả')

@section('content')
  <div class="mc-panel overflow-hidden">
    <!-- Banner Minecraft & Ảnh đại diện -->
    <div class="bg-editorial-ink p-4 position-relative" style="min-height: 120px;">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
          <img id="author-avatar-preview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
               class="border border-2 border-white" style="width: 78px; height: 78px; object-fit: cover;" />
          <div>
            <h4 class="text-white fw-bold mb-1">{{ $user->name }}</h4>
            <span class="badge bg-primary">{{ $user->authorProfile?->designation ?? 'Tác giả / Phóng viên' }}</span>
          </div>
        </div>
        <a href="{{ route('blogs.author', $user->username) }}" target="_blank" class="btn btn-sm btn-outline-light">
          <i class="fas fa-external-link-alt me-1"></i> Xem trang công khai
        </a>
      </div>
    </div>

    <div class="p-4">
      <form action="{{ route('author.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Họ và tên <span class="text-danger">*</span></label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required />
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Tên định danh (Username) <span class="text-danger">*</span></label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control" required />
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Số điện thoại</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" />
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Chức danh / Lĩnh vực <span class="text-danger">*</span></label>
            <input type="text" name="designation" value="{{ old('designation', $user->authorProfile?->designation ?? 'Phóng viên công nghệ') }}" class="form-control" required />
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Ảnh đại diện mới (tối đa 2MB)</label>
            <input type="file" name="avatar" id="author-avatar-input" accept="image/*" class="form-control form-control-sm" />
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Tiểu sử &amp; Giới thiệu chuyên môn</label>
            <textarea name="bio" rows="4" class="form-control" placeholder="Giới thiệu kinh nghiệm viết lách, chuyên môn của bạn...">{{ old('bio', $user->bio ?: $user->authorProfile?->about) }}</textarea>
          </div>
        </div>

        <h5 class="fw-bold mb-3 pb-2 border-bottom">Liên kết Mạng xã hội</h5>
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label class="form-label small fw-semibold"><i class="fab fa-facebook text-primary me-1"></i> Facebook</label>
            <input type="url" name="facebook" value="{{ old('facebook', $user->authorProfile?->facebook) }}" class="form-control form-control-sm" placeholder="https://facebook.com/..." />
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold"><i class="fab fa-twitter text-info me-1"></i> Twitter / X</label>
            <input type="url" name="twitter" value="{{ old('twitter', $user->authorProfile?->twitter) }}" class="form-control form-control-sm" placeholder="https://x.com/..." />
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold"><i class="fab fa-linkedin text-primary me-1"></i> LinkedIn</label>
            <input type="url" name="linkedin" value="{{ old('linkedin', $user->authorProfile?->linkedin) }}" class="form-control form-control-sm" placeholder="https://linkedin.com/in/..." />
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold"><i class="fab fa-instagram text-danger me-1"></i> Instagram</label>
            <input type="url" name="instagram" value="{{ old('instagram', $user->authorProfile?->instagram) }}" class="form-control form-control-sm" placeholder="https://instagram.com/..." />
          </div>
        </div>

        <button type="submit" class="btn btn-primary px-4">
          <i class="fas fa-save me-1"></i> Lưu thay đổi hồ sơ
        </button>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      const input = document.getElementById('author-avatar-input');
      const preview = document.getElementById('author-avatar-preview');
      if (input && preview) {
        input.addEventListener('change', (ev) => {
          const file = ev.target.files?.[0];
          if (!file) return;
          const reader = new FileReader();
          reader.onload = (e) => { preview.src = e.target.result; };
          reader.readAsDataURL(file);
        });
      }
    })();
  </script>
@endpush
