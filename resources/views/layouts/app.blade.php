<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="shortcut icon" href="{{ asset('vendor/mazer/dist/assets/compiled/svg/favicon.svg') }}" type="image/x-icon">
    <link rel="shortcut icon" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACEAAAAiCAYAAADRcLDBAAAEs2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIKICAgIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgZXhpZjpQaXhlbFhEaW1lbnNpb249IjMzIgogICBleGlmOlBpeGVsWURpbWVuc2lvbj0iMzQiCiAgIGV4aWY6Q29sb3JTcGFjZT0iMSIKICAgdGlmZjpJbWFnZVdpZHRoPSIzMyIKICAgdGlmZjpJbWFnZUxlbmd0aD0iMzQiCiAgIHRpZmY6UmVzb2x1dGlvblVuaXQ9IjIiCiAgIHRpZmY6WFJlc29sdXRpb249Ijk2LjAiCiAgIHRpZmY6WVJlc29sdXRpb249Ijk2LjAiCiAgIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiCiAgIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiPgogICA8eG1wTU06SGlzdG9yeT4KICAgIDxyZGY6U2VxPgogICAgIDxyZGY6bGkKICAgICAgc3RFdnQ6YWN0aW9uPSJwcm9kdWNlZCIKICAgICAgc3RFdnQ6c29mdHdhcmVBZ2VudD0iQWZmaW5pdHkgRGVzaWduZXIgMS4xMC4xIgogICAgICBzdEV2dDp3aGVuPSIyMDIyLTAzLTMxVDEwOjUwOjIzKzAyOjAwIi8+CiAgICA8L3JkZjpTZXE+CiAgIDwveG1wTU06SGlzdG9yeT4KICA8L3JkZjpEZXNjcmlwdGlvbj4KIDwvcmRmOlJERj4KPC94OnhtcG1ldGE+Cjw/eHBhY2tldCBlbmQ9InIiPz5V57uAAAABgmlDQ1BzUkdCIElFQzYxOTY2LTIuMQAAKJF1kc8rRFEUxz9maORHo1hYKC9hISNGTWwsRn4VFmOUX5uZZ36oeTOv954kW2WrKLHxa8FfwFZZK0WkZClrYoOe87ypmWTO7dzzud97z+nec8ETzaiaWd4NWtYyIiNhZWZ2TvE946WZSjqoj6mmPjE1HKWkfdxR5sSbgFOr9Ll/rXoxYapQVik8oOqGJTwqPL5i6Q5vCzeo6dii8KlwpyEXFL519LjLLw6nXP5y2IhGBsFTJ6ykijhexGra0ITl5bRqmWU1fx/nJTWJ7PSUxBbxJkwijBBGYYwhBgnRQ7/MIQIE6ZIVJfK7f/MnyUmuKrPOKgZLpEhj0SnqslRPSEyKnpCRYdXp/9++msneoFu9JgwVT7b91ga+LfjetO3PQ9v+PgLvI1xkC/m5A+h7F32zoLXug38dzi4LWnwHzjeg8UGPGbFfySvuSSbh9QRqZ6H+Gqrm3Z7l9zm+h+iafNUV7O5Bu5z3L/wAdthn7QIme0YAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAJTSURBVFiF7Zi9axRBGIefEw2IdxFBRQsLWUTBaywSK4ubdSGVIY1Y6HZql8ZKCGIqwX/AYLmCgVQKfiDn7jZeEQMWfsSAHAiKqPiB5mIgELWYOW5vzc3O7niHhT/YZvY37/swM/vOzJbIqVq9uQ04CYwCI8AhYAlYAB4Dc7HnrOSJWcoJcBS4ARzQ2F4BZ2LPmTeNuykHwEWgkQGAet9QfiMZjUSt3hwD7psGTWgs9pwH1hC1enMYeA7sKwDxBqjGnvNdZzKZjqmCAKh+U1kmEwi3IEBbIsugnY5avTkEtIAtFhBrQCX2nLVehqyRqFoCAAwBh3WGLAhbgCRIYYinwLolwLqKUwwi9pxV4KUlxKKKUwxC6ZElRCPLYAJxGfhSEOCz6m8HEXvOB2CyIMSk6m8HoXQTmMkJcA2YNTHm3congOvATo3tE3A29pxbpnFzQSiQPcB55IFmFNgFfEQeahaAGZMpsIJIAZWAHcDX2HN+2cT6r39GxmvC9aPNwH5gO1BOPFuBVWAZue0vA9+A12EgjPadnhCuH1WAE8ivYAQ4ohKaagV4gvxi5oG7YSA2vApsCOH60WngKrA3R9IsvQUuhIGY00K4flQG7gHH/mLytB4C42EgfrQb0mV7us8AAMeBS8mGNMR4nwHamtBB7B4QRNdaS0M8GxDEog7iyoAguvJ0QYSBuAOcAt71Kfl7wA8DcTvZ2KtOlJEr+ByyQtqqhTyHTIeB+ONeqi3brh+VgIN0fohUgWGggizZFTplu12yW8iy/YLOGWMpDMTPXnl+Az9vj2HERYqPAAAAAElFTkSuQmCC" type="image/png">
    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/compiled/css/table-datatable-jquery.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/extensions/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.6/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/compiled/css/app-dark.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fotorama/4.6.4/fotorama.css" rel="stylesheet">
    @stack('styles')
    <style>
        /* Mini Sidebar Styles - Desktop Only */
        @media (min-width: 1200px) {
            /* Sidebar container */
            #sidebar {
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                position: fixed;
                z-index: 10;
            }
            
            /* Sidebar wrapper transitions */
            #sidebar .sidebar-wrapper {
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                overflow-x: hidden;
            }
            
            /* Expanded state (default) */
            #sidebar .sidebar-wrapper.active {
                width: 300px;
            }
            
            /* Mini/Collapsed state */
            #sidebar .sidebar-wrapper.mini {
                width: 80px;
            }
            
            /* Remove all default padding in mini state */
            #sidebar .sidebar-wrapper.mini {
                padding: 0;
            }
            
            /* Hide entire header in mini state */
            #sidebar .sidebar-wrapper.mini .sidebar-header {
                display: none;
            }
            
            /* Show toggle button in mini state */
            #sidebar .sidebar-wrapper.mini .sidebar-toggle-item {
                display: block !important;
            }
            
            /* Hide toggle button when expanded */
            #sidebar .sidebar-wrapper.active:not(.mini) .sidebar-toggle-item {
                display: none !important;
            }
            
            /* Sidebar menu items */
            #sidebar .sidebar-wrapper.mini .sidebar-menu {
                padding: 0.75rem 0;
                margin: 0;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-menu .menu {
                padding: 0;
                margin: 0;
                list-style: none;
            }
            
            /* Menu items styling - jarak antar item konsisten */
            #sidebar .sidebar-wrapper.mini .sidebar-item {
                margin: 0.35rem 0;
                padding: 0 1rem;
            }
            
            /* Hide text and adjust icons */
            #sidebar .sidebar-wrapper.mini .sidebar-link span {
                display: none;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-link {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0;
                margin: 0 auto;
                border-radius: 0.5rem;
                position: relative;
                width: 48px;
                height: 48px;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-link i {
                margin: 0;
                font-size: 1.4rem;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            /* Hide sidebar titles */
            #sidebar .sidebar-wrapper.mini .sidebar-title {
                display: none;
            }
            
            /* Hide submenu indicators */
            #sidebar .sidebar-wrapper.mini .has-sub .sidebar-link::after {
                display: none;
            }
            
            /* Hide submenu */
            #sidebar .sidebar-wrapper.mini .submenu {
                display: none !important;
            }
            
            /* Fix any extra padding/margin */
            #sidebar .sidebar-wrapper.mini .sidebar-item a {
                text-align: center;
            }
            
            /* Remove tooltip - no tooltips in mini state */
            
            /* Main content adjustment */
            #main {
                transition: margin-left 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            body:has(#sidebar .sidebar-wrapper.mini) #main {
                margin-left: 80px !important;
            }
            
            body:has(#sidebar .sidebar-wrapper.active:not(.mini)) #main {
                margin-left: 300px !important;
            }
            
            /* Active menu item in mini state - kotak 1:1 */
            #sidebar .sidebar-wrapper.mini .sidebar-item.active .sidebar-link {
                background: #435ebe;
                color: white;
                width: 48px;
                height: 48px;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item.active .sidebar-link i {
                color: white;
            }
            
            /* Hover effect in mini state - kotak 1:1 */
            #sidebar .sidebar-wrapper.mini .sidebar-link:hover {
                background: rgba(67, 94, 190, 0.1);
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item.active .sidebar-link:hover {
                background: #364a99;
            }
        }

        /* Mobile behavior tetap default */
        @media (max-width: 1199px) {
            #sidebar .sidebar-wrapper {
                width: 260px;
            }
        }

        .image-1x1 {
            aspect-ratio: 1 / 1;
            width: 100%;
            overflow: hidden;
        }

        .image-1x1 img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Samakan tinggi judul */
        .card-title {
            font-size: 1rem;
            line-height: 1.3;
            min-height: 2.6em; /* 2 baris */
        }

        .card:hover .img {
            transform: scale(1.05);
            transition: 0.3s ease;
        }
    </style>
</head>
<body>
    <script src="assets/static/js/initTheme.js"></script>
    <div id="app">
        <div id="sidebar">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="logo">
                            <a href="index.html"><img src="{{ asset('holomoc.png') }}" alt="" srcset=""></a>
                        </div>
                        <div>
                            <a href="#" class="burger-btn d-block">
                                <i class="bi bi-justify fs-3"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-item sidebar-toggle-item" style="display: none;">
                            <a href="#" class='sidebar-link burger-btn-menu'>
                                <i class="bi bi-justify fs-3"></i>
                            </a>
                        </li>
                        
                        @auth
                            @if (auth()->user()->role == 0)
                                <li class="sidebar-title">Menu</li>

                                <li class="sidebar-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                                        <i class="bi bi-grid-fill"></i>
                                        <span>Dashboard</span>
                                    </a>
                                </li>

                                <li class="sidebar-item {{ Route::is('admin.section.*') ? 'active' : '' }}">
                                    <a href="{{ route('admin.section.index') }}" class="sidebar-link">
                                        <i class="bi bi-grid-fill"></i>
                                        <span>Section</span>
                                    </a>
                                </li>

                                <li class="sidebar-item {{ Route::is('admin.category.*') ? 'active' : '' }}">
                                    <a href="{{ route('admin.category.index') }}" class="sidebar-link">
                                        <i class="bi bi-grid-fill"></i>
                                        <span>Category</span>
                                    </a>
                                </li>

                                <li class="sidebar-item {{ Route::is('admin.product.*') ? 'active' : '' }}">
                                    <a href="{{ route('admin.product.index') }}" class="sidebar-link">
                                        <i class="bi bi-grid-fill"></i>
                                        <span>Product</span>
                                    </a>
                                </li>

                                <li class="sidebar-item">
                                    <a href="{{ route('admin.logout') }}" class="sidebar-link">
                                        <i class="bi bi-grid-fill"></i>
                                        <span>Logout</span>
                                    </a>
                                </li>
                            @endif
                        @endauth
                        @if (!auth()->check() || auth()->user()->role != 0)
                            <li class="sidebar-item {{ Route::is('index') ? 'active' : '' }}">
                                <a href="{{ route('index') }}" class="sidebar-link">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Index</span>
                                </a>
                            </li>
                            @php
                                $currentSection  = request()->route('section');
                                $currentCategory = request()->route('category');
                            @endphp

                            @foreach ($sections as $section)
                                <li class="sidebar-item has-sub {{ $currentSection == $section->slug ? 'active' : '' }}">
                                    <a href="#" class="sidebar-link">
                                        <i class="bi bi-grid-1x2-fill"></i>
                                        <span>{{ $section->name }}</span>
                                    </a>

                                    <ul class="submenu {{ $currentSection == $section->slug ? 'd-block' : '' }}">
                                        @foreach ($section->categories as $category)
                                            <li class="submenu-item {{ $currentCategory == $category->slug ? 'active' : '' }}">
                                                <a href="{{ route('product', [
                                                    'section' => $section->slug,
                                                    'category' => $category->slug
                                                ]) }}" class="submenu-link">
                                                    {{ $category->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @endforeach

                            <li class="sidebar-item">
                                <a href="{{ route('quote') }}" class="sidebar-link">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Free Quote</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            @yield('content')
            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>Copyright {{ date('Y') }} {{ config('app.name') }}. All Rights Reversed.</p>
                    </div>
                    <div class="float-end">
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="{{ asset('vendor/mazer/dist/assets/static/js/components/dark.js') }}"></script>
    <script src="{{ asset('vendor/mazer/dist/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('vendor/mazer/dist/assets/compiled/js/app.js') }}"></script>
    <script src="{{ asset('vendor/mazer/dist/assets/extensions/jquery/jquery.min.js') }}"></script>
    <script src="https://cdn.datatables.net/2.3.6/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.6/js/dataTables.bootstrap4.js"></script>
    <script src="{{ asset('vendor/mazer/dist/assets/extensions/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('vendor/mazer/dist/assets/static/js/pages/sweetalert2.js') }}"></script>
    <script src="{{ asset('vendor/loadingoverlay.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fotorama/4.6.4/fotorama.js"></script>
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const burgerButtons = document.querySelectorAll('.burger-btn, .burger-btn-menu');
            const sidebarWrapper = document.querySelector('.sidebar-wrapper');
            const toggleItem = document.querySelector('.sidebar-toggle-item');
            
            // Set default state - expanded di desktop
            if (window.innerWidth >= 1200 && sidebarWrapper) {
                sidebarWrapper.classList.add('active');
                sidebarWrapper.classList.remove('mini');
            }
            
            // Show/hide toggle button based on sidebar state
            function updateToggleButton() {
                if (toggleItem && window.innerWidth >= 1200) {
                    if (sidebarWrapper.classList.contains('mini')) {
                        toggleItem.style.display = 'block';
                    } else {
                        toggleItem.style.display = 'none';
                    }
                }
            }
            
            // Toggle sidebar function
            function toggleSidebar() {
                if (window.innerWidth >= 1200) {
                    // Desktop mode
                    if (sidebarWrapper) {
                        const isExpanded = sidebarWrapper.classList.contains('active') && 
                                        !sidebarWrapper.classList.contains('mini');
                        
                        if (isExpanded) {
                            // Collapse to mini
                            sidebarWrapper.classList.remove('active');
                            sidebarWrapper.classList.add('mini');
                        } else {
                            // Expand to full
                            sidebarWrapper.classList.add('active');
                            sidebarWrapper.classList.remove('mini');
                        }
                        
                        updateToggleButton();
                    }
                } else {
                    // Mobile mode - use default behavior
                    if (sidebarWrapper) {
                        sidebarWrapper.classList.toggle('active');
                    }
                }
            }
            
            // Attach click event to all burger buttons
            burgerButtons.forEach(function(burgerBtn) {
                burgerBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    toggleSidebar();
                });
            });
            
            // Handle window resize
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    if (window.innerWidth >= 1200) {
                        // Reset to expanded on desktop
                        if (sidebarWrapper && sidebarWrapper.classList.contains('mini')) {
                            // Keep mini state if user collapsed it
                        } else {
                            sidebarWrapper.classList.add('active');
                            sidebarWrapper.classList.remove('mini');
                        }
                    } else {
                        // Remove mini class on mobile
                        sidebarWrapper.classList.remove('mini');
                        if (toggleItem) toggleItem.style.display = 'none';
                    }
                    updateToggleButton();
                }, 250);
            });
            
            // Optional: Save sidebar state to localStorage
            const SIDEBAR_STATE_KEY = 'sidebar_mini_state';
            
            // Load saved state
            const savedState = localStorage.getItem(SIDEBAR_STATE_KEY);
            if (savedState === 'mini' && window.innerWidth >= 1200) {
                sidebarWrapper.classList.remove('active');
                sidebarWrapper.classList.add('mini');
            }
            
            updateToggleButton();
            
            // Save state when toggling (optional feature)
            burgerButtons.forEach(function(burgerBtn) {
                burgerBtn.addEventListener('click', function() {
                    setTimeout(function() {
                        if (window.innerWidth >= 1200) {
                            const isMini = sidebarWrapper.classList.contains('mini');
                            localStorage.setItem(SIDEBAR_STATE_KEY, isMini ? 'mini' : 'expanded');
                        }
                    }, 100);
                });
            });
        });
    </script>
</body>
</html>
