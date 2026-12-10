@extends('layouts.app')
@section('sidebar')
<li class="sidebar-title">Dashboard</li>
<li class="sidebar-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-link" title="Dashboard">
        <i class="bi bi-house-fill"></i>
        <span>Dashboard</span>
    </a>
</li>
<li class="sidebar-title">Website</li>
<li class="sidebar-item {{ Route::is('admin.cms.*') ? 'active' : '' }}">
    <a href="{{ route('admin.cms.index') }}" class="sidebar-link" title="Site content">
        <i class="bi bi-layout-text-window-reverse"></i>
        <span>Site content</span>
    </a>
</li>
@unless (config('holomoc.auto_translate'))
<li class="sidebar-item {{ Route::is('admin.translations.*') ? 'active' : '' }}">
    <a href="{{ route('admin.translations.index') }}" class="sidebar-link" title="Translations">
        <i class="bi bi-translate"></i>
        <span>Translations</span>
    </a>
</li>
@endunless
<li class="sidebar-item {{ Route::is('admin.media.*') ? 'active' : '' }}">
    <a href="{{ route('admin.media.index') }}" class="sidebar-link" title="Media library">
        <i class="bi bi-images"></i>
        <span>Media library</span>
    </a>
</li>
<li class="sidebar-item">
    <a href="{{ route('cms-preview', ['mode' => 'on', 'to' => '/']) }}" target="_blank" class="sidebar-link" title="Preview drafts">
        <i class="bi bi-eye-fill"></i>
        <span>Preview drafts</span>
    </a>
</li>
<li class="sidebar-title">Service</li>
<li class="sidebar-item {{ Route::is('admin.game-order.*') ? 'active' : '' }}">
    <a href="{{ route('admin.game-order.index') }}"
       class="sidebar-link {{ $gameOrderCount > 0 ? 'has-badge' : '' }}"
       title="Game Order">

        <span class="sidebar-content">
            <i class="bi bi-bag-fill"></i>
            <span>Game Order</span>
        </span>

        @if ($gameOrderCount > 0)
            <span class="badge bg-danger">{{ $gameOrderCount }}</span>
        @endif
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.game-rent.*') ? 'active' : '' }}">
    <a href="{{ route('admin.game-rent.index') }}"
       class="sidebar-link {{ $gameRentCount > 0 ? 'has-badge' : '' }}"
       title="Game Rent">

        <span class="sidebar-content">
            <i class="bi bi-chat-left-text-fill"></i>
            <span>Game Rent</span>
        </span>

        @if ($gameRentCount > 0)
            <span class="badge bg-danger">{{ $gameRentCount }}</span>
        @endif
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.digital-product-order.*') ? 'active' : '' }}">
    <a href="{{ route('admin.digital-product-order.index') }}"
       class="sidebar-link {{ $digitalProductOrderCount > 0 ? 'has-badge' : '' }}"
       title="Digital Product Order">

        <span class="sidebar-content">
            <i class="bi bi-cart-fill"></i>
            <span>Digital Product Order</span>
        </span>

        @if ($digitalProductOrderCount > 0)
            <span class="badge bg-danger">{{ $digitalProductOrderCount }}</span>
        @endif
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.inquiry.*') ? 'active' : '' }}">
    <a href="{{ route('admin.inquiry.index') }}"
       class="sidebar-link {{ $inquiryCount > 0 ? 'has-badge' : '' }}"
       title="Inquiry">

        <span class="sidebar-content">
            <i class="bi bi-envelope-fill"></i>
            <span>Inquiry</span>
        </span>

        @if ($inquiryCount > 0)
            <span class="badge bg-danger">{{ $inquiryCount }}</span>
        @endif
    </a>
</li>
<li class="sidebar-title">User Management</li>
<li class="sidebar-item {{ Route::is('admin.user.*') ? 'active' : '' }}">
    <a href="{{ route('admin.user.index') }}" class="sidebar-link" title="User">
        <i class="bi bi-person-fill"></i>
        <span>User</span>
    </a>
</li>
<li class="sidebar-title">Master</li>
<li class="sidebar-item {{ Route::is('admin.section.*') ? 'active' : '' }}">
    <a href="{{ route('admin.section.index') }}" class="sidebar-link" title="Section">
        <i class="bi bi-collection-fill"></i>
        <span>Section</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.category.*') ? 'active' : '' }}">
    <a href="{{ route('admin.category.index') }}" class="sidebar-link" title="Category">
        <i class="bi bi-tag-fill"></i>
        <span>Category</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.product.*') ? 'active' : '' }}">
    <a href="{{ route('admin.product.index') }}" class="sidebar-link" title="Product">
        <i class="bi bi-box"></i>
        <span>Product</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.digital-product.*') ? 'active' : '' }}">
    <a href="{{ route('admin.digital-product.index') }}" class="sidebar-link" title="Digital Product">
        <i class="bi bi-folder2"></i>
        <span>Digital Product</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.game.*') ? 'active' : '' }}">
    <a href="{{ route('admin.game.index') }}" class="sidebar-link" title="Game">
        <i class="bi bi-controller"></i>
        <span>Game</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.equipment.*') ? 'active' : '' }}">
    <a href="{{ route('admin.equipment.index') }}" class="sidebar-link" title="Equipment">
        <i class="bi bi-stack"></i>
        <span>Equipment</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.article.*') ? 'active' : '' }}">
    <a href="{{ route('admin.article.index') }}" class="sidebar-link" title="Article">
        <i class="bi bi-newspaper"></i>
        <span>Article</span>
    </a>
</li>
<li class="sidebar-title">Setting</li>
<li class="sidebar-item {{ Route::is('admin.widget.*') ? 'active' : '' }}">
    <a href="{{ route('admin.widget.index') }}" class="sidebar-link" title="Widget">
        <i class="bi bi-patch-check-fill"></i>
        <span>Widget</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.service.*') ? 'active' : '' }}">
    <a href="{{ route('admin.service.index') }}" class="sidebar-link" title="Service">
        <i class="bi bi-headset"></i>
        <span>Service</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.partnership.*') ? 'active' : '' }}">
    <a href="{{ route('admin.partnership.index') }}" class="sidebar-link" title="Partnership">
        <i class="bi bi-link-45deg"></i>
        <span>Partnership</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.setting.*') ? 'active' : '' }}">
    <a href="{{ route('admin.setting.index') }}" class="sidebar-link" title="Setting">
        <i class="bi bi-gear-fill"></i>
        <span>Setting</span>
    </a>
</li>
<li class="sidebar-item">
    <a href="{{ route('admin.logout') }}" class="sidebar-link logout" title="Logout">
        <i class="bi bi-box-arrow-in-left"></i>
        <span>Logout</span>
    </a>
</li>
@endsection
@section('main')
<div id="main" class="p-3 p-md-4 p-lg-5">
  <div class="d-flex justify-content-between py-3 d-block d-xl-none align-items-center">
    <a href="{{ route('index') }}"><img src="{{ asset('holomoc.png') }}" width="150" alt=""></a>
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3 text-white"></i>
    </a>
  </div>
  @yield('content')
  <footer class="mt-auto">
      <div class="footer clearfix mb-0 text-muted">
          <div class="float-start">
              <div>Copyright {{ date('Y') }} {{ config('app.name') }}. All Rights Reversed.</div>
          </div>
          <div class="float-end">
          </div>
      </div>
  </footer>
</div>
@endsection