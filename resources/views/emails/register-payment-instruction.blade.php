<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Registration Payment Instructions</title>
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
      <h1>Complete Your Registration</h1>
    </div>
    <div class="card-body">
      <div class="logo">
        <img src="{{ config('app.url') . '/' . env('APP_LOGO', '') }}" alt="">
      </div>

      <p>Thank you for registering. To complete your registration, please transfer the registration fee to the account below:</p>

      <div class="details">
        <table>
          <tr>
            <td><strong>Transaction Number</strong></td>
            <td>{{ '#' . $transaction->transaction_number ?? '-' }}</td>
          </tr>
          <tr>
            <td><strong>Bank Name</strong></td>
            <td>{{ $transaction->bank->bank_name ?? '-' }}</td>
          </tr>
          <tr>
            <td><strong>Bank Account Name</strong></td>
            <td>{{ $transaction->bank->bank_account_name  ?? '-' }}</td>
          </tr>
          <tr>
            <td><strong>Bank Account Number</strong></td>
            <td>{{ $transaction->bank->bank_account_number ?? '-' }}</td>
          </tr>
          <tr>
            <td><strong>Total</strong></td>
            <td>{{ 'Rp ' . number_format((int) $transaction->package->price ?? 0, 0, ',', '.') }}</td>
          </tr>
          <tr>
            <td><strong>Expired At</strong></td>
            <td>{{ \Carbon\Carbon::parse($transaction->expired_at)->locale('id')->isoFormat('D MMMM Y HH:mm:ss') }}</td>
          </tr>
        </table>
      </div>

      <p>After transferring the exact amount to the account number above, please allow up to 24 hours for the activation process.</p>
    </div>
    <div class="footer">
      &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </div>
  </div>
</body>
</html>
