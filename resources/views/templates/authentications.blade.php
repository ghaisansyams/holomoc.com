<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="{{ asset('pd.png') }}" type="image/png">
  <title>@yield('title')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: #f7f7f7;
      font-family: Arial, sans-serif;
      padding: 40px 20px;
      margin: 0;
    }

    .title {
      text-align: center;
      margin-bottom: 40px;
    }

    .title img {
      height: 50px;
      margin-bottom: 15px;
    }

    .title h1 {
      font-size: 32px;
      color: #444;
    }

    .title p {
      color: #666;
      max-width: 600px;
      margin: auto;
      font-size: 16px;
    }

    .pricing-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
      display: flex;
      flex-direction: column;
    }

    .btn-package {
      margin-top: auto;
      font-weight: bold;
      border-radius: 8px;
    }

    .invoice-summary table {
      width: 100%;
      font-size: 14px;
    }

    .invoice-summary td {
      padding: 8px 0;
      vertical-align: top;
    }

    .invoice-summary td:first-child {
      width: 40%;
      color: #666;
    }

    .invoice-summary ul {
      padding-left: 0;
      list-style: none;
      margin: 0;
    }

    .invoice-summary li {
      display: flex;
      align-items: flex-start;
      font-size: 14px;
      padding: 4px 0;
    }

    .invoice-summary li i {
      color: #28a745;
      margin-right: 6px;
      font-size: 14px;
      margin-top: 3px;
    }

    .total-box {
      background-color: #f1f1f1;
      border-radius: 10px;
      padding: 12px 16px;
      margin-top: 10px;
      font-size: 16px;
      font-weight: bold;
      display: flex;
      justify-content: space-between;
    }

    .info {
      background-color: #f1f1f1;
      border-radius: 10px;
      padding: 12px 16px;
      font-size: 13px;
      font-weight: normal;
      display: flex;
    }

    @media (max-width: 575px) {
      .container {
        padding-left: 15px;
        padding-right: 15px;
      }

      .row.g-4 {
        row-gap: 20px !important;
      }
    }

    .bank-radio-option {
      display: block;
      cursor: pointer;
    }

    .bank-radio-option input[type="radio"] {
      display: none;
    }

    .bank-radio-card {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 14px;
      border: 2.5px solid #ddd;
      border-radius: 8px;
      background-color: #fff;
      transition: 0.2s ease-in-out;
    }

    .bank-radio-option input[type="radio"]:checked + .bank-radio-card {
      background-color: #f0f3ff;
      border: 2.5px solid #6777EF;
    }

    .indicator {
      width: 16px;
      height: 16px;
      border: 2px solid #ccc;
      border-radius: 50%;
      flex-shrink: 0;
      position: relative;
      transition: border 0.2s;
    }

    .bank-radio-option input[type="radio"]:checked + .bank-radio-card .indicator {
      border-color: #6777EF;
      background-color: #6777EF;
      box-shadow: inset 0 0 0 3px #fff;
    }

    .bank-radio-card .small {
      font-size: 12px;
    }
  </style>
</head>
<body>
  <div class="container">
    @yield('content')
  </div>

  @yield('modal')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script>
    $(document).ready(function(){
      $('.number').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
      });
    });
  </script>
  @stack('scripts')
</body>
</html>