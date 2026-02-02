@extends('layouts.app')
@section('sidebar')
<li class="sidebar-title">Dashboard</li>
<li class="sidebar-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-link" title="Dashboard">
        <i class="bi bi-grid-fill"></i>
        <span>Dashboard</span>
    </a>
</li>
<li class="sidebar-title">Menu</li>
<li class="sidebar-item {{ Route::is('admin.user.*') ? 'active' : '' }}">
    <a href="{{ route('admin.user.index') }}" class="sidebar-link" title="User">
        <i class="bi bi-person-fill"></i>
        <span>User</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.game.*') ? 'active' : '' }}">
    <a href="{{ route('admin.game.index') }}" class="sidebar-link" title="Game">
        <i class="bi bi-controller"></i>
        <span>Game</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.game-order.*') ? 'active' : '' }}">
    <a href="{{ route('admin.game-order.index') }}" class="sidebar-link" title="Game Order">
        <i class="bi bi-box2"></i>
        <span>Game Order</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.game-rent.*') ? 'active' : '' }}">
    <a href="{{ route('admin.game-rent.index') }}" class="sidebar-link" title="Game Rent">
        <i class="bi bi-box2"></i>
        <span>Game Rent</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.digital-product.*') ? 'active' : '' }}">
    <a href="{{ route('admin.digital-product.index') }}" class="sidebar-link" title="Digital Product">
        <i class="bi bi-box2"></i>
        <span>Digital Product</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.digital-product-order.*') ? 'active' : '' }}">
    <a href="{{ route('admin.digital-product-order.index') }}" class="sidebar-link" title="Digital Product Order">
        <i class="bi bi-box2"></i>
        <span>Digital Product Order</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.widget.*') ? 'active' : '' }}">
    <a href="{{ route('admin.widget.index') }}" class="sidebar-link" title="Widget">
        <i class="bi bi-stack"></i>
        <span>Widget</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.section.*') ? 'active' : '' }}">
    <a href="{{ route('admin.section.index') }}" class="sidebar-link" title="Section">
        <i class="bi bi-grid-fill"></i>
        <span>Section</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.category.*') ? 'active' : '' }}">
    <a href="{{ route('admin.category.index') }}" class="sidebar-link" title="Category">
        <i class="bi bi-grid-fill"></i>
        <span>Category</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.product.*') ? 'active' : '' }}">
    <a href="{{ route('admin.product.index') }}" class="sidebar-link" title="Product">
        <i class="bi bi-grid-fill"></i>
        <span>Product</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.service.*') ? 'active' : '' }}">
    <a href="{{ route('admin.service.index') }}" class="sidebar-link" title="Service">
        <i class="bi bi-grid-fill"></i>
        <span>Service</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.partnership.*') ? 'active' : '' }}">
    <a href="{{ route('admin.partnership.index') }}" class="sidebar-link" title="Partnership">
        <i class="bi bi-grid-fill"></i>
        <span>Partnership</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.inquiry.*') ? 'active' : '' }}">
    <a href="{{ route('admin.inquiry.index') }}" class="sidebar-link" title="Inquiry">
        <i class="bi bi-grid-fill"></i>
        <span>Inquiry</span>
    </a>
</li>
<li class="sidebar-item {{ Route::is('admin.setting.*') ? 'active' : '' }}">
    <a href="{{ route('admin.setting.index') }}" class="sidebar-link" title="Setting">
        <i class="bi bi-grid-fill"></i>
        <span>Setting</span>
    </a>
</li>
<li class="sidebar-item">
    <a href="{{ route('admin.logout') }}" class="sidebar-link logout" title="Logout">
        <i class="bi bi-grid-fill"></i>
        <span>Logout</span>
    </a>
</li>
@endsection
@section('main')
<div id="main" class="p-3 p-md-4 p-lg-5">
  <div class="py-3 d-block d-xl-none">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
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