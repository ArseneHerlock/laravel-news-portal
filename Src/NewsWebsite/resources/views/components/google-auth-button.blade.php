@props(['label' => 'Tiếp tục với Google'])

<div class="d-grid mb-3">
  <a href="{{ route('social.redirect', 'google') }}" class="btn btn-light border d-flex align-items-center justify-content-center gap-2 py-2">
    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
      <path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.2-1.5 3.6-5.4 3.6-3.2 0-5.9-2.7-5.9-6s2.7-6 5.9-6c1.8 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.1 14.6 2.2 12 2.2 6.6 2.2 2.2 6.6 2.2 12s4.4 9.8 9.8 9.8c5.7 0 9.4-4 9.4-9.6 0-.6-.1-1.1-.2-1.6H12z"/>
    </svg>
    <span>{{ $label }}</span>
  </a>
</div>
<div class="text-center text-muted small my-3 d-flex align-items-center gap-2">
  <hr class="flex-grow-1 my-0" /><span>hoặc bằng Email</span><hr class="flex-grow-1 my-0" />
</div>
