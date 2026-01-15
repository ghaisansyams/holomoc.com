@extends('templates.authentications')
@section('title', 'Reset Password')
@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-md-6">
      <div class="title">
        <img src="{{ asset('pd.png') }}" alt="Logo">
        <h1>Reset Kata Sandi</h1>
        <p>Silakan masukkan kata sandi baru Anda untuk mengatur ulang akun Anda.</p>
      </div>
    </div>
  </div>

  <form method="POST" action="{{ route('post-reset-password') }}">
    @csrf
    <div class="row g-4 justify-content-center">
      <div class="col-12 col-md-6">
        <div class="pricing-card p-4 h-100">
          <h4 class="mb-3">Formulir Ubah Kata Sandi</h4>
          <div class="info mb-3">
            Pastikan kata sandi baru Anda kuat dan berbeda dari sebelumnya.
          </div>

          <div>
            @if(Session::get('success'))
              <div class="alert alert-important alert-primary" role="alert">
                {{ Session::get('success') }}
              </div>
            @endif
          
            @if(Session::get('error'))
              <div class="alert alert-important alert-danger" role="alert">
                {{ Session::get('error') }}
              </div>
            @endif
          </div>

          <input type="hidden" name="token" value="{{ $token }}">
          <input type="hidden" name="email" value="{{ $email }}">

          <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi Baru</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            <div class="form-text">
              Kata sandi minimal 8 karakter dan harus mengandung huruf besar, huruf kecil, angka, dan simbol (@$!%*#?&).
            </div>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" required>
            <div class="form-text">
              Masukkan kembali kata sandi yang sama untuk konfirmasi.
            </div>
            @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>


          <button type="submit" class="btn btn-primary btn-package w-100">Reset Kata Sandi</button>

          <div class="text-center small mt-3">
            <a href="{{ route('login') }}">Kembali ke halaman masuk</a>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection
