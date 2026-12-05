@props([
    'action',
    'following' => false,
    'label' => 'Theo dõi',
    'activeLabel' => 'Đang theo dõi',
    'compact' => false,
])

<form action="{{ $action }}" method="POST" class="d-inline-flex align-items-center gap-2 flex-wrap">
  @csrf
  @guest
    <input type="email"
           name="email"
           class="form-control form-control-sm"
           @if($compact) style="width: 175px;" @else style="width: 210px;" @endif
           placeholder="Email nhận bài mới..."
           required />
  @endguest
  <button type="submit" class="btn btn-sm {{ $following ? 'btn-success' : 'btn-outline-primary' }} text-nowrap">
    <i class="fas {{ $following ? 'fa-bell-slash' : 'fa-bell' }} me-1"></i>
    {{ $following ? $activeLabel : $label }}
  </button>
</form>
