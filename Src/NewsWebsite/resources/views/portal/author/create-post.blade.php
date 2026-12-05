@extends('layouts.portal')

@section('title', ($post ? 'Chỉnh sửa bài viết' : 'Tạo bài viết mới') . ' — Huit')
@section('page_heading', $post ? 'Chỉnh sửa bài viết' : 'Tạo bài viết mới')

@section('content')
  @php
    $defaultLangId = $languages->firstWhere('is_default', true)?->id ?? $languages->first()?->id ?? 1;
    $currentStatus = old('status', $post?->status ?? 'draft');
    $selectedCatId = (int) old('category_id', $post?->category_id ?? $categories->first()?->id);
    $selectedTags = array_map('intval', old('tags', $post ? $post->tags->pluck('id')->all() : []));
    $backUrl = auth()->user()->isAdmin() ? route('admin.posts') : route('author.posts');
    $highlights = array_filter([
        auth()->user()->isAdmin() ? ['is_featured', 'Bài viết tiêu điểm (Featured)', $post?->is_featured] : null,
        auth()->user()->isAdmin() ? ['is_breaking', 'Tin nóng (Hot News)', $post?->is_breaking] : null,
        auth()->user()->isAdmin() ? ['is_slider', 'Hiển thị Slider (Trending)', $post?->is_slider] : null,
        ['is_recommended', 'Đề xuất của Ban biên tập', $post?->is_recommended],
    ]);
  @endphp

  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 zaira-form">
    <h1 class="h3 fw-semibold mb-0">{{ $post ? 'Chỉnh sửa bài viết' : 'Tạo bài viết mới' }}</h1>
    <a href="{{ $backUrl }}" class="btn btn-primary px-4 py-2">
      <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
    </a>
  </div>

  @if($post && $post->status === 'rejected' && $post->rejection_reason)
    <div class="alert alert-warning d-flex align-items-start gap-2 mb-4 small">
      <i class="fas fa-comment-alt mt-1"></i>
      <div><strong>Lý do cần chỉnh sửa:</strong> {{ $post->rejection_reason }}</div>
    </div>
  @endif

  <div class="card border shadow-none zaira-form">
    <div class="card-body p-4">
      <form id="post-editor-form"
            action="{{ $post ? route('author.posts.update', $post) : route('author.posts.store') }}"
            method="POST"
            enctype="multipart/form-data"
            data-upload-url="{{ route('author.media.upload') }}"
            data-csrf-token="{{ csrf_token() }}">
        @csrf
        @if($post)
          @method('PUT')
        @endif

        <div class="row g-4 pb-4 border-bottom">
          {{-- Cột trái: Thông tin cơ bản + SEO --}}
          <div class="col-lg-8 border-end-lg pe-lg-4">
            <div class="mb-5">
              <h5 class="fw-semibold mb-4">Thông tin cơ bản</h5>

              <div class="mb-3">
                <label class="form-label fw-medium" for="title">Tiêu đề <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" value="{{ old('title', $post?->title) }}" class="form-control form-control-lg" required />
              </div>

              <div class="mb-3">
                <label class="form-label fw-medium" for="slug">Đường dẫn tĩnh (Slug)</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $post?->slug) }}" class="form-control form-control-lg" />
                <div class="form-text text-danger small">Để trống để hệ thống tự động tạo từ tiêu đề</div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-medium" for="lifetime_display">Thời gian tồn tại (từ lúc Admin duyệt)</label>
                <input type="text"
                       id="lifetime_display"
                       class="form-control form-control-lg"
                       value="{{ $post?->approved_at ? ($post->lifetime_text . ' (' . number_format($post->lifetime_minutes) . ' phút · Duyệt lúc ' . $post->approved_at->format('H:i d/m/Y') . ')') : 'Chưa duyệt (Bắt đầu đếm khi Admin xuất bản)' }}"
                       readonly />
              </div>

              <div class="mb-3">
                <label class="form-label fw-medium" for="summary">Mô tả ngắn</label>
                <textarea name="summary" id="summary" rows="3" class="form-control">{{ old('summary', $post?->summary) }}</textarea>
              </div>

              <div>
                <label class="form-label fw-medium" for="content">Nội dung đầy đủ <span class="text-danger">*</span></label>
                <textarea name="content" id="content" rows="12" class="form-control">{{ old('content', $post?->content) }}</textarea>
              </div>
            </div>

            <div>
              <h5 class="fw-semibold mb-4">SEO</h5>
              <div class="mb-3">
                <label class="form-label fw-medium" for="meta_title">Tiêu đề SEO</label>
                <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $post?->meta_title) }}" class="form-control form-control-lg" />
              </div>
              <div class="mb-3">
                <label class="form-label fw-medium" for="meta_description">Mô tả SEO</label>
                <textarea name="meta_description" id="meta_description" rows="4" class="form-control">{{ old('meta_description', $post?->meta_description) }}</textarea>
              </div>
              <div>
                <label class="form-label fw-medium" for="meta_keywords">Từ khóa</label>
                <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $post?->meta_keywords) }}" class="form-control form-control-lg" placeholder="Nhập các từ khóa phân cách bằng dấu phẩy" />
              </div>
            </div>
          </div>

          {{-- Cột phải: Xuất bản, Video, Chuyên mục, Thẻ, Ảnh bìa --}}
          <div class="col-lg-4 ps-lg-4 d-flex flex-column gap-4">
            <div>
              <h6 class="fw-semibold mb-3">Tùy chọn xuất bản</h6>
              <div class="mb-3">
                <label class="form-label fw-medium" for="post-status">Trạng thái <span class="text-danger">*</span></label>
                <select name="status" id="post-status" class="form-select" required>
                  <option value="draft" {{ $currentStatus === 'draft' ? 'selected' : '' }}>Bản nháp (Draft)</option>
                  <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Gửi duyệt (Chờ biên tập)</option>
                  @if(auth()->user()->isAdmin() || ($post && $post->status === 'published'))
                    <option value="published" {{ $currentStatus === 'published' ? 'selected' : '' }}>
                      {{ auth()->user()->isAdmin() ? 'Đã xuất bản (Published)' : 'Đã xuất bản' }}
                    </option>
                  @endif
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label fw-medium" for="post-language">Ngôn ngữ <span class="text-danger">*</span></label>
                <select name="language_id" id="post-language" class="form-select" required>
                  @foreach($languages as $lang)
                    <option value="{{ $lang->id }}" {{ (int) old('language_id', $post?->language_id ?? $defaultLangId) === $lang->id ? 'selected' : '' }}>
                      {{ $lang->name }} ({{ strtoupper($lang->code) }})
                    </option>
                  @endforeach
                </select>
              </div>

              <h6 class="fw-semibold mb-2">Điểm nhấn bài viết</h6>
              <div class="d-flex flex-column gap-2">
                @foreach($highlights as [$field, $label, $default])
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="{{ $field }}" value="1" id="{{ $field }}" {{ old($field, $default) ? 'checked' : '' }} />
                    <label class="form-check-label small" for="{{ $field }}">{{ $label }}</label>
                  </div>
                @endforeach
              </div>
            </div>

            <div>
              <h6 class="fw-semibold mb-2">Bài viết Video (Hỗ trợ nhúng YouTube)</h6>
              <div class="form-check mb-2">
                <input type="checkbox" id="is_video_blog" class="form-check-input" {{ old('video_url', $post?->video_url) ? 'checked' : '' }} />
                <label for="is_video_blog" class="form-check-label small">Video Blog</label>
              </div>
              <div id="video_url" class="{{ old('video_url', $post?->video_url) ? '' : 'd-none' }}">
                <input type="url" name="video_url" value="{{ old('video_url', $post?->video_url) }}" class="form-control" placeholder="Nhập đường dẫn video YouTube" />
              </div>
            </div>

            <div>
              <h6 class="fw-semibold mb-2">Chuyên mục <span class="text-danger">*</span></h6>
              <div class="overflow-auto pe-1" style="max-height: 192px;">
                @foreach($categories as $cat)
                  <div class="form-check mb-2">
                    <input type="radio" name="category_id" value="{{ $cat->id }}" id="cat_{{ $cat->id }}" class="form-check-input" {{ $selectedCatId === $cat->id ? 'checked' : '' }} required />
                    <label class="form-check-label small" for="cat_{{ $cat->id }}">{{ $cat->name }}</label>
                  </div>
                @endforeach
              </div>
            </div>

            <div>
              <h6 class="fw-semibold mb-2">Thẻ chủ đề (Tags)</h6>
              <div class="overflow-auto pe-1" style="max-height: 192px;">
                @foreach($tags as $tag)
                  <div class="form-check mb-2">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag_{{ $tag->id }}" class="form-check-input" {{ in_array($tag->id, $selectedTags, true) ? 'checked' : '' }} />
                    <label class="form-check-label small" for="tag_{{ $tag->id }}">{{ $tag->name }}</label>
                  </div>
                @endforeach
              </div>
            </div>

            <div>
              <h6 class="fw-semibold mb-2">Ảnh bìa bài viết</h6>
              <label for="cover-image" id="cover-dropzone" class="zaira-dropzone d-flex flex-column align-items-center justify-content-center p-2 position-relative overflow-hidden {{ $post?->image ? 'has-image' : '' }}">
                <img id="cover-image-preview" src="{{ $post ? $post->image_url : '' }}" alt="Xem trước ảnh bìa" class="w-100 h-100 object-fit-cover {{ $post ? '' : 'd-none' }}" />
                <div id="cover-placeholder" class="text-center {{ $post ? 'd-none' : '' }}">
                  <i class="far fa-image fs-3 text-primary mb-2 d-block"></i>
                  <div class="fw-semibold small text-primary">Chọn tệp ảnh</div>
                  <div class="text-muted" style="font-size: 12px;">JPEG, PNG, JPG, GIF, WEBP</div>
                </div>
                <span class="cover-change-pill badge bg-dark bg-opacity-75 position-absolute end-0 bottom-0 m-2">
                  <i class="fas fa-camera me-1"></i>Đổi ảnh bìa
                </span>
              </label>
              <input type="file" name="featured_image" accept="image/*" id="cover-image" class="d-none" />
            </div>
          </div>
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-3 mt-4">
          <a href="{{ $backUrl }}" class="btn btn-light border text-danger px-4 py-2">Hủy bỏ</a>
          @if(! $post)
            <button type="submit" name="submit_action" value="save_new" class="btn btn-outline-primary px-4 py-2">Lưu &amp; Tạo mới</button>
          @endif
          <button type="submit" name="submit_action" value="save" class="btn btn-primary px-4 py-2">
            {{ $post ? 'Lưu thay đổi' : 'Lưu bài viết' }}
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
  <script>
    (() => {
      const $ = (id) => document.getElementById(id);
      const form = $('post-editor-form'), titleEl = $('title'), slugEl = $('slug'),
            sumEl = $('summary'), contentEl = $('content'),
            videoToggle = $('is_video_blog'), videoBox = $('video_url'),
            coverInput = $('cover-image'), dropzone = $('cover-dropzone'),
            coverPreview = $('cover-image-preview'), coverPlaceholder = $('cover-placeholder');

      const toSlug = (s) => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[đĐ]/g, 'd')
        .toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-').replace(/-+/g, '-');

      let manualSlug = Boolean(slugEl?.value.trim());
      slugEl?.addEventListener('input', () => { manualSlug = slugEl.value.trim() !== ''; });
      titleEl?.addEventListener('input', () => { if (!manualSlug && slugEl) slugEl.value = toSlug(titleEl.value); });
      videoToggle?.addEventListener('change', () => videoBox?.classList.toggle('d-none', !videoToggle.checked));

      const showCover = (file) => {
        if (!file || !coverPreview) return;
        const reader = new FileReader();
        reader.onload = (e) => {
          coverPreview.src = e.target.result;
          coverPreview.classList.remove('d-none');
          coverPlaceholder?.classList.add('d-none');
          dropzone?.classList.add('has-image');
        };
        reader.readAsDataURL(file);
      };

      coverInput?.addEventListener('change', () => showCover(coverInput.files?.[0]));
      ['dragenter', 'dragover', 'dragleave', 'drop'].forEach((evt) => {
        dropzone?.addEventListener(evt, (e) => {
          e.preventDefault();
          dropzone.classList.toggle('is-dragover', evt === 'dragenter' || evt === 'dragover');
          if (evt === 'drop' && e.dataTransfer?.files?.[0] && coverInput) {
            coverInput.files = e.dataTransfer.files;
            showCover(e.dataTransfer.files[0]);
          }
        });
      });

      if (window.HuitTinyMce) {
        window.HuitTinyMce.mount([
          { selector: '#summary', height: 240, plainText: true },
          { selector: '#content', height: 420 },
        ], {
          uploadUrl: form?.dataset.uploadUrl || '',
          csrfToken: form?.dataset.csrfToken || '',
        });
      }

      form?.addEventListener('submit', (e) => {
        if (window.tinymce) {
          if (sumEl && tinymce.get('summary')) sumEl.value = tinymce.get('summary').getContent({ format: 'text' }).trim();
          if (contentEl && tinymce.get('content')) contentEl.value = tinymce.get('content').getContent();
        }
        const val = contentEl?.value || '';
        if (!val.replace(/<[^>]+>/g, ' ').trim() && !/<img\b/i.test(val)) {
          e.preventDefault();
          alert('Vui lòng nhập nội dung đầy đủ của bài viết.');
        }
      });
    })();
  </script>
@endpush
