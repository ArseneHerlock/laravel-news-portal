<div class="tab-pane fade" id="tab-admin-settings" role="tabpanel">
  <div class="mc-panel" id="settings-section">
    <div class="p-3 border-bottom">
      <h5 class="mb-0 fw-bold">Cấu hình Tòa soạn &amp; Nội dung Trang tĩnh</h5>
    </div>
    <div class="p-4">
      <form action="{{ route('admin.settings.update') }}"
            method="POST"
            data-upload-url="{{ route('author.media.upload') }}"
            data-csrf-token="{{ csrf_token() }}">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Tên tòa soạn / Website</label>
            <input type="text" name="site_name" value="{{ old('site_name', $globalSettings['site_name']) }}" class="form-control form-control-sm" required />
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Khẩu hiệu (Tagline)</label>
            <input type="text" name="site_tagline" value="{{ old('site_tagline', $globalSettings['site_tagline']) }}" class="form-control form-control-sm" required />
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Email liên hệ</label>
            <input type="email" name="contact_email" value="{{ old('contact_email', $globalSettings['contact_email']) }}" class="form-control form-control-sm" required />
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Đường dây nóng</label>
            <input type="text" name="contact_phone" value="{{ old('contact_phone', $globalSettings['contact_phone']) }}" class="form-control form-control-sm" required />
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Địa chỉ tòa soạn</label>
            <input type="text" name="contact_address" value="{{ old('contact_address', $globalSettings['contact_address']) }}" class="form-control form-control-sm" required />
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Mô tả chân trang (Footer)</label>
            <input type="text" name="footer_description" value="{{ old('footer_description', $globalSettings['footer_description']) }}" class="form-control form-control-sm" required />
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Dòng bản quyền (Copyright)</label>
            <input type="text" name="footer_copyright" value="{{ old('footer_copyright', $globalSettings['footer_copyright']) }}" class="form-control form-control-sm" required />
          </div>
          <div class="col-md-3">
            <label class="form-label small fw-semibold">Nhãn hộp bản tin</label>
            <input type="text" name="newsletter_kicker" value="{{ old('newsletter_kicker', $globalSettings['newsletter_kicker']) }}" class="form-control form-control-sm" required />
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Tiêu đề hộp bản tin</label>
            <input type="text" name="newsletter_title" value="{{ old('newsletter_title', $globalSettings['newsletter_title']) }}" class="form-control form-control-sm" required />
          </div>
          <div class="col-md-5">
            <label class="form-label small fw-semibold">Mô tả hộp bản tin</label>
            <input type="text" name="newsletter_desc" value="{{ old('newsletter_desc', $globalSettings['newsletter_desc']) }}" class="form-control form-control-sm" required />
          </div>
        </div>

        <div class="row g-4 border-top pt-3">
          <div class="col-12">
            <label class="form-label small fw-semibold" for="about_title">Tiêu đề trang Giới thiệu</label>
            <input type="text" id="about_title" name="about_title" value="{{ old('about_title', $aboutPage?->title ?? 'Giới thiệu Tòa soạn & Ban biên tập') }}" class="form-control form-control-sm mb-2" required />
            <label class="form-label small fw-semibold" for="about_content">Nội dung trang Giới thiệu</label>
            <textarea id="about_content" name="about_content" rows="7" class="form-control">{{ old('about_content', $aboutPage?->content ?? '') }}</textarea>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold" for="privacy_title">Tiêu đề trang Chính sách bảo mật</label>
            <input type="text" id="privacy_title" name="privacy_title" value="{{ old('privacy_title', $privacyPage?->title ?? 'Chính sách bảo mật & Điều khoản sử dụng') }}" class="form-control form-control-sm mb-2" required />
            <label class="form-label small fw-semibold" for="privacy_content">Nội dung trang Chính sách bảo mật</label>
            <textarea id="privacy_content" name="privacy_content" rows="7" class="form-control">{{ old('privacy_content', $privacyPage?->content ?? '') }}</textarea>
          </div>
        </div>

        <div class="mt-4 text-end">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-1"></i>Lưu cấu hình &amp; Trang tĩnh
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
