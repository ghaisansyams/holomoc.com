@extends('layouts.app')
@section('sidebar')
<li class="sidebar-item {{ Route::is('index') ? 'active' : '' }}">
    <a href="{{ route('index') }}" class="sidebar-link" title="Home">
        <i class="bi bi-grid-fill"></i>
        <span>Home</span>
    </a>
</li>
@foreach ($sections as $section)
    <li class="sidebar-item has-sub {{ $currentSection == $section->slug ? 'active' : '' }}">
        <span class="sidebar-link" title="{{ $section->name }}">
            @if($section->icon)
                <img src="{{ asset('storage/' . $section->icon) }}" 
                    alt="{{ $section->name }}" 
                    class="sidebar-icon-img"
                    data-url="{{ route('section', $section->slug) }}">
            @else
                <img src="{{ asset('img/question.png') }}" 
                    alt="{{ $section->name }}" 
                    class="sidebar-icon-img"
                    data-url="{{ route('section', $section->slug) }}">
            @endif
            <a
                href="{{ route('section', $section->slug) }}"
                class="section-title text-uppercase"
                data-url="{{ route('section', $section->slug) }}"
                style="font-size: 1rem !important;"
            >
                {{ $section->name }}
            </a>
        </span>

        <ul class="submenu {{ $currentSection == $section->slug ? 'd-block' : '' }}">
            @foreach ($section->categories as $category)
                <li class="submenu-item {{ $currentCategory == $category->slug ? 'active' : '' }}">
                    <a href="{{ route('product', [
                        'section' => $section->slug,
                        'category' => $category->slug
                    ]) }}" class="submenu-link px-3" style="font-size: 1rem !important;">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </li>
@endforeach
<li class="sidebar-item {{ Route::is('digital-products') || Route::is('digital-product-detail') || Route::is('digital-product-checkout') ? 'active' : '' }}">
    <a href="{{ route('digital-products') }}" class="sidebar-link" title="Digital Products">
        <i class="bi bi-grid-fill"></i>
        <span>Digital Products</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('games') || Route::is('game-detail') || Route::is('game-checkout') ? 'active' : '' }}">
    <a href="{{ route('games') }}" class="sidebar-link" title="Games">
        <i class="bi bi-grid-fill"></i>
        <span>Games</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('inquiry') ? 'active' : '' }}">
    <a href="{{ route('inquiry') }}" class="sidebar-link" title="Get In Touch">
        <i class="bi bi-grid-fill"></i>
        <span>Get In Touch</span>
    </a>
</li>

@auth
  @if(auth()->user()->role == 0)
  <li class="sidebar-item">
      <a href="{{ route('admin.logout') }}" class="sidebar-link logout" title="Logout">
          <i class="bi bi-box-arrow-right"></i>
          <span>Logout</span>
      </a>
  </li>
  @else
  <li class="sidebar-item has-sub {{ Route::is('profile') || Route::is('digital-product-order-history') || Route::is('digital-product-order-detail') || Route::is('game-order-history') || Route::is('game-order-detail') || Route::is('game-rent-history') || Route::is('game-rent-detail') ? 'active' : '' }}">
      <a href="" class="sidebar-link" title="Profile">
          @if(auth()->user()->profile_image)
              <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" 
                  alt="Profile" 
                  class="rounded-circle" 
                  style="width: 24px; height: 24px; object-fit: cover;">
          @else
              <i class="bi bi-person-circle"></i>
          @endif
          <span>{{ auth()->user()->name }}</span>
      </a>
      <ul class="submenu">
          <li class="submenu-item {{ Route::is('profile') ? 'active' : '' }}">
              <a href="{{ route('profile') }}" class="submenu-link px-0">Profile</a>
          </li>
          <li class="submenu-item {{ Route::is('digital-product-order-history') || Route::is('digital-product-order-detail') ? 'active' : '' }}">
              <a href="{{ route('digital-product-order-history') }}" class="submenu-link px-0">Digital Product Order History</a>
          </li>
          <li class="submenu-item {{ Route::is('game-order-history') || Route::is('game-order-detail') ? 'active' : '' }}">
              <a href="{{ route('game-order-history') }}" class="submenu-link px-0">Game Order History</a>
          </li>
          <li class="submenu-item {{ Route::is('game-rent-history') || Route::is('game-rent-detail') ? 'active' : '' }}">
              <a href="{{ route('game-rent-history') }}" class="submenu-link px-0">Game Rent History</a>
          </li>
          <li class="submenu-item">
              <a href="{{ route('logout') }}" class="submenu-link px-0 logout">Logout</a>
          </li>
      </ul>
  </li>
  @endif
@endauth
@guest
<li class="sidebar-item">
    <a href="{{ route('login') }}" class="sidebar-link" title="Login">
        <i class="bi bi-box-arrow-in-right"></i>
        <span>Login</span>
    </a>
</li>
@endguest
@endsection
@section('button')
<a href="{{ route('inquiry') }}" class="floating-action-btn">
  <div class="icon-box">
    <i class="bi bi-envelope-fill"></i>
  </div>
  <div class="text">GET IN TOUCH</div>
</a>
@endsection
@section('main')
<div id="main" class="p-0">
  <div class="text-end p-3 d-block d-xl-none">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </div>
  
  @yield('content')

  <div style="padding: 30px !important;" class="container-fluid" style="background-color:#1C1C36;">
    <div class="row g-3 justify-content-between text-light">

      <div class="col-12 col-md-5">
        <img src="{{ asset('holomoc.png') }}" alt="Holomoc" class="img-fluid mb-3" width="150">
        <p class="text-muted fw-light small">{{ $setting->description_summary }}</p>
      </div>

      <div class="col-12 col-md-2">
        <h6 class="mb-3">Get Started</h6>
        <ul class="list-unstyled">
            @foreach ($footerSections as $footerSection)
                <li class="mb-2">
                    <a href="{{ route('section', $footerSection->slug) }}"
                      class="text-decoration-none text-muted fw-light small">
                        {{ $footerSection->name }}
                    </a>
                </li>
            @endforeach
        </ul>
      </div>

      <div class="col-12 col-md-3">
        <h6 class="mb-3">Contact</h6>
        <ul class="list-unstyled">
          <li class="mb-2 text-muted fw-light small d-flex align-items-start gap-2">
            <i class="bi bi-geo-alt-fill mt-1"></i>
            <span>{{ $setting->address }}</span>
          </li>
          <li class="mb-2 text-muted fw-light small d-flex align-items-center gap-2">
            <i class="bi bi-envelope-fill"></i>
            <span>{{ $setting->email }}</span>
          </li>
          <li class="mb-2 text-muted fw-light small d-flex align-items-center gap-2">
            <i class="bi bi-whatsapp"></i>
            <span>{{ '+' . $setting->phone_number }}</span>
          </li>
        </ul>
      </div>
    </div>
    <hr class="mb-4">
    <div class="text-center small">Copyright {{ date('Y') }} {{ config('app.name') }}. All Rights Reversed.</div>
  </div>
</div>
@endsection