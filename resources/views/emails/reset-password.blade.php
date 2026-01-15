<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Password Reset Request</title>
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
      <h1>Password Reset Request</h1>
    </div>
    <div class="card-body">
      <div class="logo">
        <img src="{{ config('app.url') . '/' . env('APP_LOGO', '') }}" alt="">
      </div>

      <p>Hi {{ $user->name ?? 'User' }},</p>

      <p>We received a request to reset your account password on <strong>{{ config('app.name') }}</strong>. If this was you, please click the button below to create a new password.</p>

      <div style="text-align: center; margin: 24px 0;">
        <a href="{{ $setNewPasswordURL ?? '' }}" class="btn">Create New Password</a>
      </div>

      <p style="color: #666; font-size: 0.95em;">
        If you did not initiate this request, no further action is needed and your current password will remain unchanged.
      </p>

      <p style="margin-top: 30px; font-size: 0.95em;">Thank you,<br>The {{ config('app.name') }} Team</p>
    </div>
    <div class="footer">
      &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </div>
  </div>
</body>
</html>
