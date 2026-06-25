@extends('layouts.app')
@section('sidebar')
<li class="sidebar-item {{ Route::is('index') ? 'active' : '' }}">
    <a href="{{ route('index') }}" class="sidebar-link" title="Home">
        <i class="bi bi-house-fill text-white"></i>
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
                    data-url="{{ route('sections', $section->slug) }}">
            @else
                <img src="{{ asset('img/question.png') }}" 
                    alt="{{ $section->name }}" 
                    class="sidebar-icon-img"
                    data-url="{{ route('sections', $section->slug) }}">
            @endif
            <a
                href="{{ route('sections', $section->slug) }}"
                class="section-title"
                data-url="{{ route('sections', $section->slug) }}"
                style="font-size: 1rem !important;"
            >
                {{ $section->name }}
            </a>
        </span>

        <ul class="submenu {{ $currentSection == $section->slug ? 'd-block' : '' }}">
            @foreach ($section->categories as $category)
                <li class="submenu-item {{ $currentCategory == $category->slug ? 'active' : '' }}">
                    <a href="{{ route('products', [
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
@if($setting && $setting->show_digital_products)
<li class="sidebar-item {{ Route::is('digital-products') || Route::is('digital-product-detail') || Route::is('digital-product-checkout') ? 'active' : '' }}">
    <a href="{{ route('digital-products') }}" class="sidebar-link" title="Digital Products">
        <i class="bi bi-folder2 text-white"></i>
        <span>Digital Products</span>
    </a>
</li>
@endif
@if($setting && $setting->show_games)
<li class="sidebar-item {{ Route::is('games') || Route::is('game-detail') || Route::is('game-checkout') ? 'active' : '' }}">
    <a href="{{ route('games') }}" class="sidebar-link" title="Games">
        <i class="bi bi-controller text-white"></i>
        <span>Games</span>
    </a>
</li>
@endif
@if($setting && $setting->show_equipments)
<li class="sidebar-item {{ Route::is('equipments') || Route::is('equipment-detail') || Route::is('equipment') ? 'active' : '' }}">
    <a href="{{ route('equipments') }}" class="sidebar-link" title="Equipments">
        <i class="bi bi-stack text-white"></i>
        <span>Equipments</span>
    </a>
</li>
@endif
@if($setting && $setting->show_articles)
<li class="sidebar-item {{ Route::is('articles') || Route::is('article-detail') || Route::is('article') ? 'active' : '' }}">
    <a href="{{ route('articles') }}" class="sidebar-link" title="Articles">
        <i class="bi bi-newspaper text-white"></i>
        <span>Articles</span>
    </a>
</li>
@endif
<li class="sidebar-item {{ Route::is('inquiry') ? 'active' : '' }}">
    <a href="{{ route('inquiry') }}" class="sidebar-link" title="Get In Touch">
        <i class="bi bi-envelope text-white"></i>
        <span>Get In Touch</span>
    </a>
</li>

@auth
  @if(auth()->user()->role == 1)
  <li class="sidebar-item has-sub {{ Route::is('profile') || Route::is('digital-product-order-history') || Route::is('digital-product-order-detail') || Route::is('game-order-history') || Route::is('game-order-detail') || Route::is('game-rent-history') || Route::is('game-rent-detail') ? 'active' : '' }}">
      <a href="" class="sidebar-link" title="Profile">
          @if(auth()->user()->profile_image)
              <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" 
                  alt="Profile" 
                  class="rounded-circle" 
                  style="width: 24px; height: 24px; object-fit: cover;">
          @else
              <i class="bi bi-person-circle text-white"></i>
          @endif
          <span>{{ auth()->user()->name }}</span>
      </a>
      <ul class="submenu">
          <li class="submenu-item {{ Route::is('profile') ? 'active' : '' }}">
              <a href="{{ route('profile') }}" class="submenu-link px-3">Profile</a>
          </li>
          <li class="submenu-item {{ Route::is('digital-product-order-history') || Route::is('digital-product-order-detail') ? 'active' : '' }}">
              <a href="{{ route('digital-product-order-history') }}" class="submenu-link px-3">Digital Product Order History</a>
          </li>
          <li class="submenu-item {{ Route::is('game-order-history') || Route::is('game-order-detail') ? 'active' : '' }}">
              <a href="{{ route('game-order-history') }}" class="submenu-link px-3">Game Order History</a>
          </li>
          <li class="submenu-item {{ Route::is('game-rent-history') || Route::is('game-rent-detail') ? 'active' : '' }}">
              <a href="{{ route('game-rent-history') }}" class="submenu-link px-3">Game Rent History</a>
          </li>
          <li class="submenu-item">
              <a href="{{ route('logout') }}" class="submenu-link px-3 logout">Logout</a>
          </li>
      </ul>
  </li>
  @endif
@endauth
@guest
<li class="sidebar-item">
    <a href="{{ route('login') }}" class="sidebar-link" title="Login">
        <i class="bi bi-box-arrow-in-right text-white"></i>
        <span>Login</span>
    </a>
</li>
@endguest
@endsection
@section('button')
<a href="https://wa.me/{{ $setting->phone_number }}" target="_blank" class="floating-action-btn">
  <div class="icon-box">
    <img src="{{ asset('img/whatsapp.png') }}" width="30" height="30" alt="WhatsApp">
  </div>
  <div class="text">GET IN TOUCH</div>
</a>
@endsection
@section('main')
<div id="main" class="p-0">
  <div class="d-flex justify-content-between p-3 d-block d-xl-none align-items-center">
    <a href="{{ route('index') }}"><img src="{{ asset('holomoc.png') }}" width="150" alt=""></a>
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3 text-white"></i>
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
        <ul class="list-unstyled d-flex flex-column gap-2">
            @foreach ($footerSections as $footerSection)
                <li class="footer-item">
                    <a href="{{ route('sections', $footerSection->slug) }}"
                      class="text-decoration-none text-muted fw-light small">
                        {{ $footerSection->name }}
                    </a>
                </li>
            @endforeach
        </ul>
      </div>

      <div class="col-12 col-md-3">
        <h6 class="mb-3">Contact</h6>
        <ul class="list-unstyled d-flex flex-column gap-2">
          <li class="footer-item">
            <i class="bi bi-geo-alt-fill"></i>
            <a href="{{ $setting->map_url }}" target="_blank" class="text-decoration-none text-white">
              {{ $setting->address }}
            </a>
          </li>

          <li class="footer-item">
            <i class="bi bi-envelope"></i>
            <a href="mailto:{{ $setting->email }}" class="text-decoration-none text-white">
              {{ $setting->email }}
            </a>
          </li>

          <li class="footer-item">
            <i class="bi bi-whatsapp"></i>
            <a href="https://wa.me/{{ $setting->phone_number }}" target="_blank" class="text-decoration-none text-white">
              {{ '+' . $setting->phone_number }}
            </a>
          </li>
        </ul>
        <div class="d-flex flex-wrap gap-3">
          @foreach ($setting->socialMedia as $socialMedia)
          <a href="{{ $socialMedia->url }}" target="_blank" class="text-decoration-none text-white">
            <img src="{{ asset('storage/' . $socialMedia->icon) }}" class="footer-icon-img">
          </a>
          @endforeach
        </div>
      </div>
    </div>
    <hr class="mb-4">
    <div class="text-center small">Copyright {{ date('Y') }} {{ config('app.name') }}. All Rights Reversed.</div>
  </div>
</div>
@endsection