<div class="main-sidebar sidebar-style-2 position-fixed fixed-top" style="background-color: #082430;">
  <aside id="sidebar-wrapper">
    <div class="sidebar-brand">
      <div><img src="{{ asset('logo.png') }}" width="180"></div>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
      <div><img src="{{ asset('pd.png') }}" width="35"></div>
    </div>
    @if (auth()->user()->role == 0)
      <ul class="sidebar-menu">
        <li class="menu-header">Dashboard</li>
        <li class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
          <a class="nav-link small" href="{{ route('admin.dashboard') }}"><i class="fas fa-star text-white"></i><span>Dashboard</span></a>
        </li>
        <li class="menu-header">Master</li>
        <li class="{{ Route::is('admin.category.*') ? 'active' : '' }}">
          <a class="nav-link small" href="{{ route('admin.category.index') }}"><i class="fas fa-tag text-white"></i><span>Category</span></a>
        </li>
        <li class="menu-header">User Management</li>
        <li class="{{ Route::is('admin.user.*') ? 'active' : '' }}">
          <a class="nav-link small" href="{{ route('admin.user.index') }}"><i class="fas fa-user text-white"></i><span>User</span></a>
        </li>
      </ul>
    @else
      <ul class="sidebar-menu">
        <li class="menu-header">Pembelajaran</li>
        <li class="{{ Route::is('member.dashboard') ? 'active' : '' }}">
          <a class="nav-link small" href="{{ route('member.dashboard') }}"><i class="fas fa-star text-white"></i><span>Dashboard</span></a>
        </li>
      </ul>
      <div class="sidebar-bottom-link">
        <a class="nav-link small" href="https://chat.whatsapp.com/FtCQvAC2JLP8jTxGrYYO8P" target="_blank">
          <i class="fab fa-whatsapp"></i><span>Join WhatsApp Group</span>
        </a>
      </div>
    @endif
  </aside>
</div>