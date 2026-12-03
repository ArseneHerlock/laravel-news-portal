@extends('layouts.public')

@section('title', $page?->meta_title ?? ('Chính sách bảo mật & Điều khoản sử dụng | ' . $globalSettings['site_name']))

@section('content')
  <div class="breadcrumb-area py-3 bg-body-tertiary border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $page?->title ?? 'Chính sách bảo mật' }}</li>
        </ol>
      </nav>
    </div>
  </div>

  <section class="pt-4 pb-5">
    <div class="container">
      <div class="mc-panel p-4 p-md-5">
        <h1 class="h3 fw-bold mb-3">{{ $page?->title ?? 'Chính sách bảo mật & Điều khoản sử dụng' }}</h1>
        <div class="lh-lg">
          {!! $page?->content !!}

          <h4 class="h5 fw-bold mt-4">Liên hệ ban biên tập</h4>
          <p class="mb-0">
            Mọi thắc mắc về chính sách bảo mật, vui lòng liên hệ qua email
            <a href="mailto:{{ $globalSettings['contact_email'] }}" class="text-primary fw-semibold">{{ $globalSettings['contact_email'] }}</a>.
          </p>
        </div>
      </div>
    </div>
  </section>
@endsection
