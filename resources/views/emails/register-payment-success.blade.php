<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Payment Successful</title>
  <style>
    body {
      margin: 0;
      padding: 20px;
      background: #f7f7f7;
      font-family: Arial, sans-serif;
      color: #333;
    }
    .card {
      max-width: 600px;
      margin: auto;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .card-header {
      background-color: #6777EF;
      color: #fff;
      padding: 30px 20px;
      text-align: center;
    }
    .card-header h1 {
      margin: 0;
      font-size: 24px;
    }
    .card-body {
      padding: 30px 25px;
    }
    .logo {
      text-align: center;
      margin-bottom: 20px;
    }
    .logo img {
      height: 70px;
    }
    .details {
      margin-top: 20px;
    }
    .details table {
      width: 100%;
      border-collapse: collapse;
    }
    .details td {
      padding: 10px 0;
      vertical-align: top;
    }
    .details td:first-child {
      color: #555;
      width: 40%;
    }
    .btn {
      display: inline-block;
      padding: 12px 24px;
      background-color: #6777EF;
      color: #fff !important;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
    }
    .footer {
      margin-top: 30px;
      font-size: 0.85em;
      color: #999;
      text-align: center;
      padding-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="card-header">
      <h1>Payment Successfully Received</h1>
    </div>
    <div class="card-body">
      <div class="logo">
        <img src="{{ config('app.url') . '/' . env('APP_LOGO', '') }}" alt="">
      </div>

      <p>Thank you for your payment. Your account has been successfully activated. Below are your login details:</p>

      <div class="details">
        <table>
          <tr>
            <td><strong>Name</strong></td>
            <td>{{ $transaction->name ?? '' }}</td>
          </tr>
          <tr>
            <td><strong>Email</strong></td>
            <td>{{ $transaction->email ?? '' }}</td>
          </tr>
          <tr>
            <td><strong>Phone Number</strong></td>
            <td>{{ $transaction->phone_number ?? '' }}</td>
          </tr>
          <tr>
            <td><strong>Default Password</strong></td>
            <td>{{ $password ?? '' }}</td>
          </tr>
        </table>
      </div>

      <p>For security reasons, we recommend setting your own password immediately using the button below:</p>

      <div style="text-align: center; margin: 24px 0;">
        <a href="{{ $setNewPasswordURL ?? '' }}" class="btn">Set New Password</a>
      </div>

      <p style="margin-top: 0; color: #666; font-size: 0.95em;">
        If you prefer, you can continue using the default password above and change it later in your profile settings.
      </p>
    </div>
    <div class="footer">
      &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </div>
  </div>
</body>
</html>
