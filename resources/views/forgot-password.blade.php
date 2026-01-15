@extends('templates.authentications')
@section('title', 'Lupa Password')
@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-md-6">
      <div class="title">
        <img src="{{ asset('pd.png') }}" alt="Logo">
        <h1>Lupa Kata Sandi</h1>
        <p>Masukkan alamat email Anda, kami akan mengirimkan link untuk mengatur ulang kata sandi Anda.</p>
      </div>
    </div>
  </div>

  <form method="POST" action="{{ route('post-forgot-password') }}">
    @csrf
    <div class="row g-4 justify-content-center">
      <div class="col-12 col-md-6">
        <div class="pricing-card p-4 h-100">
          <h4 class="mb-3">Formulir Permintaan Reset</h4>
          <div class="info mb-3">
            Pastikan email yang Anda masukkan adalah email yang terdaftar di sistem kami.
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

          <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="email" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <button type="submit" class="btn btn-primary btn-package w-100">Kirim Tautan Reset</button>

          <div class="text-center small mt-3">
            <a href="{{ route('login') }}">Kembali ke halaman masuk</a>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection
