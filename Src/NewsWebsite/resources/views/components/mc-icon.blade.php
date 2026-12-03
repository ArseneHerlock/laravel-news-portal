@props(['name' => 'torch', 'size' => 18, 'class' => ''])

@switch($name)
  @case('torch')
    <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 16 16" shape-rendering="crispEdges" class="mc-px-icon mc-torch-anim {{ $class }}" aria-hidden="true">
      <rect x="6" y="1" width="4" height="2" fill="#fff7ae"/>
      <rect x="6" y="3" width="4" height="2" fill="#facc15"/>
      <rect x="7" y="5" width="2" height="1" fill="#f97316"/>
      <rect x="6" y="6" width="4" height="2" fill="#d97706"/>
      <rect x="7" y="8" width="2" height="7" fill="#78350f"/>
      <rect x="7" y="10" width="2" height="2" fill="#92400e"/>
    </svg>
    @break

  @case('redstone-torch')
    <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 16 16" shape-rendering="crispEdges" class="mc-px-icon mc-torch-anim {{ $class }}" aria-hidden="true">
      <rect x="6" y="2" width="4" height="4" fill="#ef4444"/>
      <rect x="7" y="3" width="2" height="2" fill="#fecaca"/>
      <rect x="6" y="6" width="4" height="1" fill="#991b1b"/>
      <rect x="7" y="7" width="2" height="8" fill="#78350f"/>
      <rect x="7" y="9" width="2" height="2" fill="#92400e"/>
    </svg>
    @break

  @case('chest')
    <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 16 16" shape-rendering="crispEdges" class="mc-px-icon {{ $class }}" aria-hidden="true">
      <rect x="1" y="2" width="14" height="12" fill="#1e1e24"/>
      <rect x="2" y="3" width="12" height="4" fill="#b46927"/>
      <rect x="2" y="8" width="12" height="5" fill="#9a561e"/>
      <rect x="2" y="7" width="12" height="1" fill="#27272a"/>
      <rect x="7" y="6" width="2" height="3" fill="#e5e7eb"/>
      <rect x="7" y="7" width="2" height="1" fill="#9ca3af"/>
    </svg>
    @break

  @case('emerald')
    <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 16 16" shape-rendering="crispEdges" class="mc-px-icon {{ $class }}" aria-hidden="true">
      <rect x="5" y="1" width="6" height="14" fill="#15803d"/>
      <rect x="3" y="3" width="10" height="10" fill="#16a34a"/>
      <rect x="5" y="3" width="6" height="10" fill="#22c55e"/>
      <rect x="6" y="4" width="3" height="6" fill="#86efac"/>
      <rect x="6" y="4" width="1" height="3" fill="#dcfce7"/>
    </svg>
    @break

  @case('book')
    <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 16 16" shape-rendering="crispEdges" class="mc-px-icon {{ $class }}" aria-hidden="true">
      <rect x="2" y="2" width="12" height="12" fill="#1e1e24"/>
      <rect x="3" y="3" width="10" height="10" fill="#0f766e"/>
      <rect x="3" y="3" width="2" height="10" fill="#115e59"/>
      <rect x="6" y="5" width="5" height="2" fill="#fef3c7"/>
      <rect x="6" y="8" width="5" height="1" fill="#fde68a"/>
      <rect x="11" y="1" width="3" height="3" fill="#e5e7eb"/>
      <rect x="10" y="3" width="2" height="2" fill="#cbd5e1"/>
    </svg>
    @break

  @case('clock')
    <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 16 16" shape-rendering="crispEdges" class="mc-px-icon {{ $class }}" aria-hidden="true">
      <rect x="4" y="1" width="8" height="14" fill="#ca8a04"/>
      <rect x="2" y="3" width="12" height="10" fill="#eab308"/>
      <rect x="1" y="5" width="14" height="6" fill="#facc15"/>
      <rect x="4" y="4" width="8" height="8" fill="#1e293b"/>
      <rect x="4" y="4" width="8" height="4" fill="#38bdf8"/>
      <rect x="7" y="5" width="2" height="2" fill="#fde047"/>
      <rect x="7" y="7" width="2" height="3" fill="#ef4444"/>
    </svg>
    @break
@endswitch
