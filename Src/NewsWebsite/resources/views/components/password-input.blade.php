@props([
    'id' => 'password',
    'name' => 'password',
    'placeholder' => 'Nhập mật khẩu',
    'sizeClass' => 'form-control-lg',
    'required' => true,
    'autofocus' => false,
    'iconSize' => 20,
])

<div class="password-input-wrapper position-relative">
  <input type="password"
         name="{{ $name }}"
         id="{{ $id }}"
         class="form-control {{ $sizeClass }} pe-5 @error($name) is-invalid @enderror"
         placeholder="{{ $placeholder }}"
         {{ $required ? 'required' : '' }}
         {{ $autofocus ? 'autofocus' : '' }} />
  <button type="button" class="password-toggle-btn" data-toggle-password="{{ $id }}" aria-label="Ẩn/hiện mật khẩu">
    <svg class="eye-icon" id="eyeIcon-{{ $id }}" width="{{ $iconSize }}" height="{{ $iconSize }}" viewBox="0 0 24 24" fill="none">
      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2"/>
      <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
    </svg>
    <svg class="eye-off-icon" id="eyeOffIcon-{{ $id }}" width="{{ $iconSize }}" height="{{ $iconSize }}" viewBox="0 0 24 24" fill="none" style="display: none;">
      <path d="m1 1 22 22" stroke="currentColor" stroke-width="2"/>
    </svg>
  </button>
</div>
