@extends('templates.authentications')
@section('title', 'Login')
@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-md-6">
      <div class="title">
        <img src="{{ asset('pd.png') }}" alt="Logo">
        <h1>Login Admin</h1>
        <p>Masuk ke panel administrasi untuk mengelola data pengguna, konten, dan sistem aplikasi. Pastikan Anda menggunakan akun dengan hak akses yang sesuai.</p>
      </div>
    </div>
  </div>

  <form method="POST" action="{{ route('admin.post-login') }}">
    @csrf
    <div class="row g-4 justify-content-center">
      <div class="col-12 col-md-6">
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

        <div class="pricing-card p-4 h-100">
          <h4 class="mb-3">Form Login Admin</h4>
          
          <div class="info mb-3">
            Masukkan email dan kata sandi akun admin Anda untuk mengakses fitur manajemen dan pengaturan sistem.
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <button type="submit" class="btn btn-primary btn-package w-100">Masuk</button>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection
