<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title') | {{ config('app.name') }}</title>

  <meta name="description" content="{{ Str::limit($setting->subtitle, 155) }}">
  <meta name="robots" content="noindex, nofollow">
  <link rel="canonical" href="{{ url()->current() }}">

  <meta property="og:type" content="website">
  <meta property="og:title" content="@yield('title') | {{ config('app.name') }}">
  <meta property="og:description" content="{{ Str::limit($setting->subtitle, 155) }}">
  <meta property="og:image" content="{{ asset('bg.png') }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:site_name" content="{{ config('app.name') }}">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('title') | {{ config('app.name') }}">
  <meta name="twitter:description" content="{{ Str::limit($setting->subtitle, 155) }}">
  <meta name="twitter:image" content="{{ asset('bg.png') }}">

  <link rel="shortcut icon" href="{{ asset('h.ico') }}" type="image/x-icon">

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
  </style>
</head>
<body class="theme-dark">
  <script src="{{ asset('vendor/mazer/dist/assets/static/js/initTheme.js') }}"></script>
  <div id="auth">
    <div class="row h-100">
      <div class="col-lg-5 col-12">
        <div id="auth-left">
          <div class="mb-5">
              <a href="{{ route('index') }}"><img src="{{ asset('holomoc.png') }}" alt="" width="170"></a>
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
</body>
</html>