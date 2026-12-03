<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">

  @if (Route::is('admin.*'))
  <script>
    (function () {
      var t = 'dark';
      try { t = localStorage.getItem('holomoc.theme') || 'dark'; } catch (e) {}
      if (t !== 'light') t = 'dark';
      var d = document.documentElement;
      d.setAttribute('data-theme', t);
      d.setAttribute('data-bs-theme', t);
      try { localStorage.setItem('theme', t); } catch (e) {}
    })();
  </script>
  @else
  <script>
    document.documentElement.setAttribute('data-theme', 'dark');
    localStorage.setItem('theme', 'dark');
  </script>
  @endif

  @production
  <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
  @endproduction
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="theme-color" content="#1e1e2d">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

  <title>@yield('title') | {{ config('app.name') }}</title>

  <meta name="robots" content="index, follow">
  <link rel="canonical" href="{{ url()->current() }}">

  <meta name="description" content="@yield('meta_description', 'Secure access to Holomoc immersive media platform.')">

  <meta property="og:type" content="website">
  <meta property="og:title" content="@yield('title') | {{ config('app.name') }}">
  <meta property="og:description" content="@yield('meta_description', 'Secure access to Holomoc immersive media platform.')">
  <meta property="og:image" content="https://holomoc.com/img/holomoc-og.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:site_name" content="{{ config('app.name') }}">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('title') | {{ config('app.name') }}">
  <meta name="twitter:description" content="@yield('meta_description', 'Secure access to Holomoc immersive media platform.')">
  <meta name="twitter:image" content="https://holomoc.com/img/holomoc-og.png">

  <link rel="icon" type="image/png" sizes="16x16" href="https://holomoc.com/img/favicon-16x16.png">
  <link rel="icon" type="image/png" sizes="32x32" href="https://holomoc.com/img/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="48x48" href="https://holomoc.com/img/favicon-48x48.png">
  <link rel="icon" href="https://holomoc.com/img/favicon.ico" type="image/x-icon">
  <link rel="shortcut icon" href="https://holomoc.com/img/favicon.ico" type="image/x-icon">
  <link rel="apple-touch-icon" sizes="180x180" href="https://holomoc.com/img/apple-touch-icon.png">

  <link rel="stylesheet" crossorigin href="{{ asset('vendor/mazer/dist/assets/compiled/css/app.css') }}">
  <link rel="stylesheet" crossorigin href="{{ asset('vendor/mazer/dist/assets/compiled/css/app-dark.css') }}">
  <link rel="stylesheet" crossorigin href="{{ asset('vendor/mazer/dist/assets/compiled/css/auth.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

  @stack('style')
  <style>
    * {
      font-family: "Inter", sans-serif !important;
    }
    .password-wrapper {
      position: relative;
    }
    .password-wrapper input {
      padding-right: 45px;
    }
    .toggle-password {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      padding: 0;
      cursor: pointer;
      color: #ffffff;
      font-size: 1.2rem;
      z-index: 10;
      display: flex;
      align-items: center;
      justify-content: center;
      line-height: 1;
      width: 24px;
      height: 24px;
    }
    .toggle-password i {
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .toggle-password i::before {
      margin: 0;
      line-height: 1;
    }
    .toggle-password:focus {
      outline: none;
    }
    .toggle-password:hover {
      color: #e0e0e0;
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
    #auth-left {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    #loading-page {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #1e1e2d;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        transition: opacity 0.5s ease, visibility 0.5s ease;
    }

    #loading-page.hidden {
        opacity: 0;
        visibility: hidden;
    }

    #loading-page .loading-content {
        text-align: center;
    }

    #loading-page .loading-logo {
        width: 250px;
        height: auto;
        animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
  </style>
  @if (Route::is('admin.*'))
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('revamp/admin.css') }}?v={{ @filemtime(public_path('revamp/admin.css')) }}">
  @endif
</head>
<body class="theme-dark">
  <div id="loading-page">
      <div class="loading-content">
          <img 
              src="{{ asset('holomoc.svg') }}" 
              alt="Holomoc"
              class="loading-logo"
          >
      </div>
  </div>

  <script src="{{ asset('vendor/mazer/dist/assets/static/js/initTheme.js') }}"></script>
  <div id="auth">
    <div class="row h-100">
      <div class="col-lg-5 col-12">
        <div id="auth-left">
          <div class="mb-5 d-flex justify-content-between align-items-center">
              <a href="{{ route('index') }}"><img src="{{ asset('holomoc.png') }}" alt="Holomoc" width="170"></a>
              @if (Route::is('admin.*'))
              <button type="button" class="a-theme" id="aTheme" aria-label="Toggle light and dark mode" title="Toggle light and dark mode"><i class="bi bi-sun-fill a-sun"></i><i class="bi bi-moon-stars-fill a-moon"></i></button>
              @endif
          </div>
          @yield('content')
        </div>
      </div>
      <div class="col-lg-7 d-none d-lg-block">
        <div
          id="auth-right"
          style="
            height: 100%;
            min-height: 100vh;
            background-image:
              linear-gradient(rgba(0,0,0,0.30), rgba(0,0,0,0.30)),
              url('{{ $setting->background_image 
                ? Storage::url($setting->background_image) 
                : asset('bg.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
          ">
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('vendor/mazer/dist/assets/extensions/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/loadingoverlay.min.js') }}"></script>
  @stack('script')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const loadingPage = document.getElementById('loading-page');
      loadingPage.classList.add('hidden');
    });
    // Fallback: paksa hide setelah 3 detik
    setTimeout(function() {
      const loadingPage = document.getElementById('loading-page');
      if (loadingPage) loadingPage.classList.add('hidden');
    }, 3000);

    document.querySelectorAll('.toggle-password').forEach(button => {
      button.addEventListener('click', function () {
        const input = this.closest('.password-wrapper').querySelector('.password-input');
        const icon = this.querySelector('i');

        const type = input.type === 'password' ? 'text' : 'password';
        input.type = type;

        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
      });
    });

    $(document).ready(function () {
      $('form').on('submit', function() {
        $.LoadingOverlay("show");
    
        setTimeout(function(){
            $.LoadingOverlay("hide");
        }, 100000);
      });

      $('.number').on('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
      });
    });
  </script>
  @if (Route::is('admin.*'))
  <script>
    (function () {
      var b = document.getElementById('aTheme');
      if (!b) return;
      b.addEventListener('click', function () {
        var next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        document.documentElement.setAttribute('data-bs-theme', next);
        try { localStorage.setItem('holomoc.theme', next); localStorage.setItem('theme', next); } catch (e) {}
      });
    })();
  </script>
  @endif
</body>
</html>