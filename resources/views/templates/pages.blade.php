<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <link rel="icon" href="{{ asset('pd.png') }}" type="image/png">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title')</title>
  <link rel="stylesheet" href="{{ asset('vendor/stisla/assets/modules/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/stisla/assets/modules/fontawesome/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/stisla/assets/modules/datatables/datatables.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/stisla/assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.bootstrap4.min.css">
  <link rel="stylesheet" href="{{ asset('vendor/stisla/assets/modules/select2/dist/css/select2.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/stisla/assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/stisla/assets/css/components.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: "Montserrat", sans-serif;
    }
    .main-sidebar::after {
      background-color: #082430 !important;
    }

    .main-sidebar .sidebar-menu {
      padding: 0 10px !important;
    }

    .main-sidebar .sidebar-menu > li {
      margin-bottom: 5px !important;
    }

    body:not(.sidebar-mini) .main-sidebar .sidebar-menu > li.active > a,
    body:not(.sidebar-mini) .main-sidebar .sidebar-menu li > a:hover {
      background-color: rgba(128, 128, 128, 0.5) !important;
      color: #ffffff !important;
      border-radius: 8px !important;
      width: 100% !important;
      margin-left: 0 !important;
    }

    body:not(.sidebar-mini) .sidebar-style-2 .sidebar-menu > li.active > a:before {
      background-color: transparent !important;
    }

    .sidebar-mini .main-sidebar .sidebar-menu > li.active > a,
    .sidebar-mini .main-sidebar .sidebar-menu > li:hover > a {
      background-color: transparent !important;
      box-shadow: none !important;
      margin-left: 0 !important;
      padding-right: 0 !important;
      border-radius: 0 !important;
      width: 100% !important;
    }

    .sidebar-mini .main-sidebar .sidebar-menu > li.active > a i,
    .sidebar-mini .main-sidebar .sidebar-menu > li:hover > a i {
      background-color: rgba(128, 128, 128, 0.5) !important;
      border-radius: 8px !important;
      padding: 10px !important;
      width: 40px !important;
      height: 40px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      box-shadow: none !important;
    }

    .sidebar-bottom-link {
      position: absolute !important;
      bottom: 10px !important;
      width: 100% !important;
      text-align: center !important;
    }

    .sidebar-bottom-link a.nav-link {
      display: flex !important;
      align-items: center !important;
      justify-content: flex-start !important;
      padding: 10px 20px !important;
      color: #ffffff !important;
      text-decoration: none !important;
      border-radius: 8px !important;
      margin: 0 10px !important;
      font-weight: 500 !important;
      width: calc(100% - 20px) !important;
      height: 50px !important;
    }

    .sidebar-bottom-link a.nav-link i {
      margin-right: 10px !important;
      font-size: 16px !important;
    }

    .sidebar-mini .sidebar-bottom-link a.nav-link {
      justify-content: center !important;
      padding: 0 !important;
      width: 40px !important;
      height: 40px !important;
      margin: 0 auto !important;
      border-radius: 8px !important;
    }

    .sidebar-mini .sidebar-bottom-link a.nav-link span {
      display: none !important;
    }

    .sidebar-mini .sidebar-bottom-link a.nav-link i {
      margin: 0 !important;
      font-size: 16px !important;
      width: 100% !important;
      height: 100% !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
    }

    .main-content {
      padding-top: 120px !important;
    }

    .reoder {
      cursor: move !important;
      vertical-align: middle !important;
    }

    .select2-container {
      width: 100% !important;
    }

    .select2-container--default .select2-selection--single,
    .select2-container--default .select2-selection--multiple {
      width: 100% !important;
    }
  </style>
  @stack('styles')
</head>
<body>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      @include('templates.subtemplates.navbar')
      @include('templates.subtemplates.sidebar')
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            @yield('content')
          </div>
        </section>
      </div>
      @include('templates.subtemplates.footer')
    </div>
  </div>
  <script src="{{ asset('vendor/stisla/assets/modules/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/modules/popper.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/modules/tooltip.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/modules/bootstrap/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/modules/nicescroll/jquery.nicescroll.min.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/modules/moment.min.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/js/stisla.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/js/page/bootstrap-modal.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/modules/datatables/datatables.min.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/modules/datatables/Select-1.2.4/js/dataTables.select.min.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/js/page/modules-datatables.js') }}"></script>
  <script src="https://cdn.datatables.net/rowreorder/1.4.1/js/dataTables.rowReorder.min.js"></script>
  <script src="{{ asset('vendor/stisla/assets/js/scripts.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/js/custom.js') }}"></script>
  <script src="{{ asset('vendor/stisla/assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
  <script src="{{ asset('vendor/loadingoverlay.min.js') }}"></script>
  <script src="{{ asset('vendor/sweetalert2@11.js') }}"></script>
  @stack('modal')
  @stack('scripts')
  <script type="text/javascript">
    $(document).ready(function(){
      $('.number').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
      });

      $('.select2').select2({});

      $('.select3').select2({
        tags: true
      });
    });
  </script>
</body>
</html>