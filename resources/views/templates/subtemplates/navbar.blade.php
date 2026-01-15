<nav class="navbar navbar-expand-lg main-navbar bg-white text-dark position-fixed fixed-top border-bottom" style="height: 100px;">
  <form class="form-inline mr-auto">
    <ul class="navbar-nav mr-3">
      <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars text-dark"></i></a></li>
    </ul>
  </form>
  <ul class="navbar-nav navbar-right">
    <li class="dropdown">
      <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle d-flex align-items-center text-dark">
        <div class="d-sm-none d-lg-inline-block mr-2 text-right" style="line-height: 15px;">
          <div class="m-0 text-dark" style="font-size: 12px;">{{ auth()->user()->name }}</div>
          <div class="m-0 text-dark" style="font-size: 10px;">{{ auth()->user()->email }}</div>
          @if(!empty($active))
            <div class="m-0 text-dark mb-1" style="font-size: 10px;">
              Aktif sampai: {{ \Carbon\Carbon::parse($active->expired_at)->translatedFormat('d-m-Y') }}
            </div>
          @endif
        </div>
        <img alt="image" src="{{ asset('vendor/stisla/assets/img/avatar/avatar-1.png') }}" class="rounded-circle mr-1" width="45">
      </a>
      <div class="dropdown-menu dropdown-menu-right border mt-4">
        <a href="features-settings.html" class="dropdown-item has-icon">
          <i class="fas fa-cog"></i> Settings
        </a>
        <div class="dropdown-divider"></div>
        @if (auth()->user()->role == 0)
          <a href="{{ route('admin.logout') }}" class="dropdown-item has-icon">
            <i class="fas fa-sign-out-alt"></i> Logout
          </a>
        @else
          <a href="{{ route('member.logout') }}" class="dropdown-item has-icon">
            <i class="fas fa-sign-out-alt"></i> Logout
          </a>
        @endif
      </div>
    </li>
  </ul>
</nav>