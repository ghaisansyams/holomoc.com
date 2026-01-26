<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <script>
        localStorage.setItem('theme', 'dark');
    </script>
    <link rel="shortcut icon" href="{{ asset('h.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACEAAAAiCAYAAADRcLDBAAAEs2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIKICAgIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgZXhpZjpQaXhlbFhEaW1lbnNpb249IjMzIgogICBleGlmOlBpeGVsWURpbWVuc2lvbj0iMzQiCiAgIGV4aWY6Q29sb3JTcGFjZT0iMSIKICAgdGlmZjpJbWFnZVdpZHRoPSIzMyIKICAgdGlmZjpJbWFnZUxlbmd0aD0iMzQiCiAgIHRpZmY6UmVzb2x1dGlvblVuaXQ9IjIiCiAgIHRpZmY6WFJlc29sdXRpb249Ijk2LjAiCiAgIHRpZmY6WVJlc29sdXRpb249Ijk2LjAiCiAgIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiCiAgIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiPgogICA8eG1wTU06SGlzdG9yeT4KICAgIDxyZGY6U2VxPgogICAgIDxyZGY6bGkKICAgICAgc3RFdnQ6YWN0aW9uPSJwcm9kdWNlZCIKICAgICAgc3RFdnQ6c29mdHdhcmVBZ2VudD0iQWZmaW5pdHkgRGVzaWduZXIgMS4xMC4xIgogICAgICBzdEV2dDp3aGVuPSIyMDIyLTAzLTMxVDEwOjUwOjIzKzAyOjAwIi8+CiAgICA8L3JkZjpTZXE+CiAgIDwveG1wTU06SGlzdG9yeT4KICA8L3JkZjpEZXNjcmlwdGlvbj4KIDwvcmRmOlJERj4KPC94OnhtcG1ldGE+Cjw/eHBhY2tldCBlbmQ9InIiPz5V57uAAAABgmlDQ1BzUkdCIElFQzYxOTY2LTIuMQAAKJF1kc8rRFEUxz9maORHo1hYKC9hISNGTWwsRn4VFmOUX5uZZ36oeTOv954kW2WrKLHxa8FfwFZZK0WkZClrYoOe87ypmWTO7dzzud97z+nec8ETzaiaWd4NWtYyIiNhZWZ2TvE946WZSjqoj6mmPjE1HKWkfdxR5sSbgFOr9Ll/rXoxYapQVik8oOqGJTwqPL5i6Q5vCzeo6dii8KlwpyEXFL519LjLLw6nXP5y2IhGBsFTJ6ykijhexGra0ITl5bRqmWU1fx/nJTWJ7PSUxBbxJkwijBBGYYwhBgnRQ7/MIQIE6ZIVJfK7f/MnyUmuKrPOKgZLpEhj0SnqslRPSEyKnpCRYdXp/9++msneoFu9JgwVT7b91ga+LfjetO3PQ9v+PgLvI1xkC/m5A+h7F32zoLXug38dzi4LWnwHzjeg8UGPGbFfySvuSSbh9QRqZ6H+Gqrm3Z7l9zm+h+iafNUV7O5Bu5z3L/wAdthn7QIme0YAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAJTSURBVFiF7Zi9axRBGIefEw2IdxFBRQsLWUTBaywSK4ubdSGVIY1Y6HZql8ZKCGIqwX/AYLmCgVQKfiDn7jZeEQMWfsSAHAiKqPiB5mIgELWYOW5vzc3O7niHhT/YZvY37/swM/vOzJbIqVq9uQ04CYwCI8AhYAlYAB4Dc7HnrOSJWcoJcBS4ARzQ2F4BZ2LPmTeNuykHwEWgkQGAet9QfiMZjUSt3hwD7psGTWgs9pwH1hC1enMYeA7sKwDxBqjGnvNdZzKZjqmCAKh+U1kmEwi3IEBbIsugnY5avTkEtIAtFhBrQCX2nLVehqyRqFoCAAwBh3WGLAhbgCRIYYinwLolwLqKUwwi9pxV4KUlxKKKUwxC6ZElRCPLYAJxGfhSEOCz6m8HEXvOB2CyIMSk6m8HoXQTmMkJcA2YNTHm3congOvATo3tE3A29pxbpnFzQSiQPcB55IFmFNgFfEQeahaAGZMpsIJIAZWAHcDX2HN+2cT6r39GxmvC9aPNwH5gO1BOPFuBVWAZue0vA9+A12EgjPadnhCuH1WAE8ivYAQ4ohKaagV4gvxi5oG7YSA2vApsCOH60WngKrA3R9IsvQUuhIGY00K4flQG7gHH/mLytB4C42EgfrQb0mV7us8AAMeBS8mGNMR4nwHamtBB7B4QRNdaS0M8GxDEog7iyoAguvJ0QYSBuAOcAt71Kfl7wA8DcTvZ2KtOlJEr+ByyQtqqhTyHTIeB+ONeqi3brh+VgIN0fohUgWGggizZFTplu12yW8iy/YLOGWMpDMTPXnl+Az9vj2HERYqPAAAAAElFTkSuQmCC" type="image/png">
    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/compiled/css/table-datatable-jquery.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/extensions/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.6/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/mazer/dist/assets/compiled/css/app-dark.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fotorama/4.6.4/fotorama.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    @stack('styles')
    <style>
        * {
            font-family: "Inter", sans-serif !important;
        }

        @media (min-width: 1200px) {
            #sidebar {
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                position: fixed;
                z-index: 10;
            }
            
            #sidebar .sidebar-wrapper {
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                overflow-x: hidden;
            }
            
            #sidebar .sidebar-wrapper.active {
                width: 350px;
            }
            
            #sidebar .sidebar-wrapper.mini {
                width: 80px;
            }
            
            #sidebar .sidebar-wrapper.mini {
                padding: 0;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-header {
                display: none;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-toggle-item {
                display: block !important;
            }
            
            #sidebar .sidebar-wrapper.active:not(.mini) .sidebar-toggle-item {
                display: none !important;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-menu {
                padding: 0.75rem 0;
                margin: 0;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-menu .menu {
                padding: 0;
                margin: 0;
                list-style: none;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item {
                margin: 0.35rem 0;
                padding: 0 1rem;
            }
            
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
            
            #sidebar .sidebar-wrapper.mini .sidebar-title {
                display: none;
            }
            
            #sidebar .sidebar-wrapper.mini .has-sub .sidebar-link::after {
                display: none;
            }
            
            #sidebar .sidebar-wrapper.mini .submenu {
                display: none !important;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item a {
                text-align: center;
            }
            
            #main {
                transition: margin-left 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            body:has(#sidebar .sidebar-wrapper.mini) #main {
                margin-left: 80px !important;
            }
            
            body:has(#sidebar .sidebar-wrapper.active:not(.mini)) #main {
                margin-left: 350px !important;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item.active .sidebar-link {
                background: #435ebe;
                color: white;
                width: 48px;
                height: 48px;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item.active .sidebar-link i {
                color: white;
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-link:hover {
                background: rgba(67, 94, 190, 0.1);
            }
            
            #sidebar .sidebar-wrapper.mini .sidebar-item.active .sidebar-link:hover {
                background: #364a99;
            }
        }

        @media (max-width: 1199px) {
            #sidebar .sidebar-wrapper {
                width: 260px;
            }
        }

        .image-1x1 {
            aspect-ratio: 1 / 1;
            width: 100%;
            overflow: hidden;
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }

        .image-1x1 img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tox {
            z-index: 2000 !important;
        }

        .dropzone .dz-image {
            width: 100%;
            height: 100%;
            border-radius: 8px;
            overflow: hidden;
        }

        .dropzone .dz-image img {
            width: 100%;
            height: 100%;
            object-fit: cover !important;
        }

        ::placeholder {
            color: #6c757d !important;
            opacity: 0.40;
        }

        ::-webkit-input-placeholder {
            color: #6c757d !important;
            opacity: 0.40;
        }

        :-ms-input-placeholder {
            color: #6c757d !important;
            opacity: 0.40;
        }

        ::-ms-input-placeholder {
            color: #6c757d !important;
            opacity: 0.40;
        }

        .text-success {
            color: #4AFFF0 !important;
        }

        .sidebar-header img {
            width: 150px !important;
            height: auto !important;
        }

        .partnership-slider {
            margin: 3rem 0;
        }

        .partnership-slider .slick-slide {
            height: 100px;
            padding: 0 15px;
            display: flex !important;
            align-items: center;
            justify-content: center;
        }

        .partnership-slider .slick-slide > div {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
        }

        .partnership-slider img {
            display: block;
            max-width: 150px;
            max-height: 60px;
            object-fit: contain;
        }

        .hero-section {
            position: relative;
            margin-bottom: 0 !important;
            padding-bottom: 100px !important;
        }

        #more {
            position: relative;
            z-index: 100;
            margin-top: -140px !important;
            margin-bottom: 80px !important;
        }

        #more .card {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border: none;
        }

        html {
            scroll-behavior: smooth;
        }

        .logo img {
          width: 120px !important;
        }

        .floating-action-btn {
            position: fixed;
            bottom: 60px;
            right: 0;
            transform: translateY(50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 999999999;
            text-decoration: none;
            padding: 20px;
            gap: 5px;
        }

        .floating-action-btn .icon-box {
            width: 50px;
            height: 50px;
            background: #2dd4bf;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .floating-action-btn .icon-box i {
            color: #ffffff;
            font-size: 25px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .floating-action-btn .text {
            color: #4AFFF0;
            font-size: 10px;
            word-wrap: break-word;
            max-width: 50px;
            font-weight: 700;
            text-align: center;
        }
    </style>
</head>
<body>
    <a href="{{ route('inquiry') }}" class="floating-action-btn">
        <div class="icon-box">
            <i class="bi bi-envelope-fill"></i>
        </div>
        <div class="text">
            GET IN TOUCH
        </div>
    </a>
    <script src="assets/static/js/initTheme.js"></script>
    <div id="app">
        <div id="sidebar">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="logo">
                            <a href=""><img src="{{ asset('holomoc.png') }}" alt="" srcset=""></a>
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
                        
                        @if (auth()->check() && auth()->user()->role == 0 && Route::is('admin.*'))
                            <li class="sidebar-title">Dashboard</li>
                            <li class="sidebar-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                                <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li class="sidebar-title">Management</li>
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
                            <li class="sidebar-item {{ Route::is('admin.service.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.service.index') }}" class="sidebar-link">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Service</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ Route::is('admin.partnership.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.partnership.index') }}" class="sidebar-link">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Partnership</span>
                                </a>
                            </li>
                            <li class="sidebar-title">Inquiry</li>
                            <li class="sidebar-item {{ Route::is('admin.inquiry.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.inquiry.index') }}" class="sidebar-link">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Inquiry</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ Route::is('admin.setting.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.setting.index') }}" class="sidebar-link">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Setting</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a href="{{ route('admin.logout') }}" class="sidebar-link logout">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Logout</span>
                                </a>
                            </li>
                        @else
                            <li class="sidebar-item {{ Route::is('index') ? 'active' : '' }}">
                                <a href="{{ route('index') }}" class="sidebar-link">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Home</span>
                                </a>
                            </li>
                            @foreach ($sections as $section)
                                <li class="sidebar-item has-sub {{ $currentSection == $section->slug ? 'active' : '' }}">
                                    <a href="#" class="sidebar-link">
                                        <i class="{{ $section->icon }}"></i>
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
                            <li class="sidebar-item {{ Route::is('inquiry') ? 'active' : '' }}">
                                <a href="{{ route('inquiry') }}" class="sidebar-link">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Get In Touch</span>
                                </a>
                            </li>
                        @endif
                        @if (auth()->check())
                        <li class="sidebar-item">
                            <a href="{{ route('logout') }}" class="sidebar-link logout">
                                <i class="bi bi-grid-fill"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
        <div id="main" class="{{ request()->is('/') || request()->is('index') ? 'p-0' : '' }}">
            <div class="p-3 d-block d-xl-none">
              <header>
                  <a href="#" class="burger-btn d-block d-xl-none">
                      <i class="bi bi-justify fs-3"></i>
                  </a>
              </header>
            </div>
            <div class="page-heading mb-0">
              @if (auth()->check() && auth()->user()->role == 0 && Route::is('admin.*'))
              @else
                <div 
                  class="text-center mb-5 d-flex align-items-center"
                  style="
                    min-height: 100vh;
                    background-image: linear-gradient(
                      rgba(0,0,0,0.70),
                      rgba(0,0,0,0.70)
                    ), url('{{ Storage::url($setting->background_image) }}');
                    background-size: cover;
                    background-position: center;
                    background-repeat: no-repeat;
                    color: #fff;
                  "
                >
                      <div class="container">
                          <div class="col-10 col-md-12 display-5 mx-auto fw-bold mb-3 text-white">{{ $setting->title }}</div>

                          <div class="mb-5 col-10 col-md-7 mx-auto fw-light text-white">{{ $setting->subtitle }}</div>

                          <div class="d-flex flex-column flex-md-row gap-3 justify-content-center align-items-center">
                              <a href="#more" class="btn btn-primary">
                                  View Works
                              </a>
                              <a 
                                  href="{{ Storage::url($setting->brochure) }}" 
                                  class="btn btn-success"
                                  download
                              >
                                  Brochure <i class="bi bi-download"></i>
                              </a>
                          </div>
                      </div>
                  </div>
                @endif
            </div>
            <div class="p-3">
              <div id="more" class="col-md-10 mx-auto" style="margin-bottom: 50px;">
                <div class="row g-3">
                  <div class="col-6 col-md-3">
                    <div class="card mb-0">
                      <div class="card-body d-flex flex-column justify-content-center align-items-center text-center" style="height: 130px;">
                          <div>
                            <i class="bi bi-star-fill fs-2"></i>
                            <div>Commercial</div>
                          </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-6 col-md-3">
                    <div class="card mb-0">
                      <div class="card-body d-flex flex-column justify-content-center align-items-center text-center" style="height: 130px;">
                          <div>
                            <i class="bi bi-star-fill fs-2"></i>
                            <div>Commercial</div>
                          </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-6 col-md-3">
                    <div class="card mb-0">
                      <div class="card-body d-flex flex-column justify-content-center align-items-center text-center" style="height: 130px;">
                          <div>
                            <i class="bi bi-star-fill fs-2"></i>
                            <div>Commercial</div>
                          </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-6 col-md-3">
                    <div class="card mb-0">
                      <div class="card-body d-flex flex-column justify-content-center align-items-center text-center" style="height: 130px;">
                          <div>
                            <i class="bi bi-star-fill fs-2"></i>
                            <div>Commercial</div>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              @yield('content')
              @if (auth()->check() && auth()->user()->role == 0 && Route::is('admin.*'))
              <footer class="mt-auto">
                  <div class="footer clearfix mb-0 text-muted">
                      <div class="float-start">
                          <div>Copyright {{ date('Y') }} {{ config('app.name') }}. All Rights Reversed.</div>
                      </div>
                      <div class="float-end">
                      </div>
                  </div>
              </footer>
              @endif
            </div>
            @if (auth()->check() && auth()->user()->role == 0 && Route::is('admin.*'))
            @else
            <div class="container-fluid p-3 p-md-5" style="background-color:#1C1C36;">
              <div class="row g-3 text-light">

                <div class="col-12 col-md-4">
                  <img src="{{ asset('holomoc.png') }}" alt="Holomoc" class="img-fluid mb-3" width="150">
                  <p class="text-muted fw-light small">{{ $setting->description_summary }}</p>
                </div>

                <div class="col-12 col-md-4">
                  <h6 class="mb-3">Get Started</h6>
                  <ul class="list-unstyled">
                      @foreach ($footerSections as $footerSection)
                          <li class="mb-2">
                              <a href=""
                                class="text-decoration-none text-muted fw-light small">
                                  {{ $footerSection->name }}
                              </a>
                          </li>
                      @endforeach
                  </ul>
                </div>

                <div class="col-12 col-md-4">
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
                      <span>{{ '+' . $setting->phone }}</span>
                    </li>
                  </ul>
                </div>
              </div>
              <hr class="mb-0">
            </div>
            @endif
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/{{ config('services.tinymce.key') }}/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="{{ asset('js/tinymce.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    @stack('scripts')
    <script>
        document.addEventListener('focusin', function(e) {
            if (
                e.target.closest('.tox') || 
                e.target.closest('.tox-dialog')
            ) {
                e.stopImmediatePropagation();
            }
        });

        $(document).ready(function () {
            $('.number').on('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            const burgerButtons = document.querySelectorAll('.burger-btn, .burger-btn-menu');
            const sidebarWrapper = document.querySelector('.sidebar-wrapper');
            const toggleItem = document.querySelector('.sidebar-toggle-item');
            
            if (window.innerWidth >= 1200 && sidebarWrapper) {
                sidebarWrapper.classList.add('active');
                sidebarWrapper.classList.remove('mini');
            }
            
            function updateToggleButton() {
                if (toggleItem && window.innerWidth >= 1200) {
                    if (sidebarWrapper.classList.contains('mini')) {
                        toggleItem.style.display = 'block';
                    } else {
                        toggleItem.style.display = 'none';
                    }
                }
            }
            
            function toggleSidebar() {
                if (window.innerWidth >= 1200) {
                    if (sidebarWrapper) {
                        const isExpanded = sidebarWrapper.classList.contains('active') && 
                                        !sidebarWrapper.classList.contains('mini');
                        
                        if (isExpanded) {
                            sidebarWrapper.classList.remove('active');
                            sidebarWrapper.classList.add('mini');
                        } else {
                            sidebarWrapper.classList.add('active');
                            sidebarWrapper.classList.remove('mini');
                        }
                        
                        updateToggleButton();
                    }
                } else {
                    if (sidebarWrapper) {
                        sidebarWrapper.classList.toggle('active');
                    }
                }
            }
            
            burgerButtons.forEach(function(burgerBtn) {
                burgerBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    toggleSidebar();
                });
            });
            
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    if (window.innerWidth >= 1200) {
                        if (sidebarWrapper && sidebarWrapper.classList.contains('mini')) {
                        } else {
                            sidebarWrapper.classList.add('active');
                            sidebarWrapper.classList.remove('mini');
                        }
                    } else {
                        sidebarWrapper.classList.remove('mini');
                        if (toggleItem) toggleItem.style.display = 'none';
                    }
                    updateToggleButton();
                }, 250);
            });
            
            const SIDEBAR_STATE_KEY = 'sidebar_mini_state';
            
            const savedState = localStorage.getItem(SIDEBAR_STATE_KEY);
            if (savedState === 'mini' && window.innerWidth >= 1200) {
                sidebarWrapper.classList.remove('active');
                sidebarWrapper.classList.add('mini');
            }
            
            updateToggleButton();
            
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

        $(document).on('click', '.logout', function (e) {
            e.preventDefault();

            let url = $(this).attr('href');

            Swal.fire({
                title: 'Are you sure?',
                text: 'Are you sure you want to log out?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Logout',
                cancelButtonText: 'Cancel',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    </script>
</body>
</html>
