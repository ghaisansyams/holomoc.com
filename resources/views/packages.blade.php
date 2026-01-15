<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="{{ asset('pd.png') }}" type="image/png">
  <title>Paket Berlangganan</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: #f7f7f7;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 40px 20px;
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
      height: 100%;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .pricing-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .pricing-header {
      background-color: #6777EF;
      color: #fff;
      padding: 25px 20px;
      text-align: center;
      border-top-left-radius: 16px;
      border-top-right-radius: 16px;
    }

    .pricing-header.orange {
      background-color: #ff9800;
    }

    .pricing-header h2 {
      font-size: 22px;
      margin: 0;
    }

    .pricing-description {
      padding: 15px 20px 0;
      font-size: 14px;
      color: #555;
    }

    .price-group {
      text-align: center;
      margin: 20px 0;
    }

    .price {
      font-size: 28px;
      font-weight: bold;
      color: #333;
    }

    .duration {
      font-size: 14px;
      color: #888;
    }

    .features {
      padding: 0 20px;
      flex-grow: 1;
    }

    .features ul {
      padding-left: 0;
      list-style: none;
    }

    .features li {
      padding: 8px 0;
      font-size: 14px;
      display: flex;
      align-items: flex-start;
      gap: 8px;
      color: #333;
    }

    .features li i {
      color: #28a745;
      min-width: 20px;
      font-size: 16px;
      margin-top: 2px;
    }

    .btn-package {
      margin: 20px;
      font-weight: bold;
      border-radius: 8px;
    }

    .btn-orange {
      background-color: #ff9800;
      color: white;
    }

    .btn-orange:hover {
      background-color: #e68900;
      color: white;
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
  </style>
</head>
<body>

  <div class="container">
    
    <div class="row justify-content-center">
      <div class="col-12 col-md-6">
        <div class="title">
          <img src="{{ asset('pd.png') }}" alt="Logo">
          <h1>Paket Berlangganan</h1>
          <p>Kami menyediakan berbagai pilihan paket yang fleksibel untuk mendukung kebutuhan pengguna individu hingga organisasi besar.</p>
        </div>
      </div>
    </div>

    <div class="row g-4 justify-content-center">
      @foreach ($packages as $package)
        <div class="col-12 col-sm-6 col-md-4 d-flex">
          <div class="pricing-card w-100">
            <div class="pricing-header">
              <h2>{{ $package->name }}</h2>
            </div>

            <div class="pricing-description">{{ $package->description }}</div>

            <div class="price-group">
              <div class="price">{{ $package->formatted_price }}</div>
              <div class="duration">{{ $package->duration_label }}</div>
            </div>

            <div class="features">
              <ul>
                @foreach ($package->packageFeatures as $feature)
                  <li>
                    <i class="fa-solid fa-circle-check"></i> {{ $feature->name }}
                  </li>
                @endforeach
              </ul>
            </div>

            <a href="{{ route('register', ['package' => $package->slug]) }}"
              class="btn btn-primary btn-package">
              Pilih Paket
            </a>
          </div>
        </div>
      @endforeach
    </div>
  </div>

</body>
</html>
