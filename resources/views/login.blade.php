@extends('layouts.auth')
@section('title', 'Login')
@section('meta_description', 'Log in to your Holomoc account to manage projects, access services, and monitor immersive media and interactive experience solutions.')
@section('content')
<div class="fs-3 fw-bold mb-3">Sign In.</div>
<p class="fs-5 text-muted mb-5">Please sign in using your email and password to continue to the system.</p>

@if (Session::get('success'))
  <div class="alert alert-important alert-primary" role="alert">
    {{ Session::get('success') }}
  </div>
@endif

@if (Session::get('error'))
  <div class="alert alert-danger">
    {{ Session::get('error') }}
  </div>
@endif

<form method="POST" action="{{ route('post-login') }}">
  @csrf
    <div class="form-group">
      <input type="email" class="form-control fs-5" name="email" placeholder="johndoe@example.com" value="{{ old('email') }}">
      @error('email')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
      <div class="password-wrapper">
        <input type="password" class="form-control fs-5 password-input" name="password" placeholder="Include uppercase, number, and symbol." value="{{ old('password') }}">
        <button type="button" class="toggle-password">
          <i class="bi bi-eye-slash"></i>
        </button>
      </div>
      @error('password')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary btn-block fs-5">Sign In</button>
    <div class="text-center my-2 small text-muted">OR</div>
    <a href="{{ route('google.redirect') }}" class="btn btn-light btn-block d-flex align-items-center justify-content-center gap-2">
      <img src="{{ asset('img/google.svg') }}" alt="Google" height="30">
      <span class="fs-5">Login with Google</span>
    </a>
</form>

<div class="text-center mt-5">
  <div class="fs-5 text-muted">Don’t have an account? <a href="{{ route('register') }}" class="font-bold">Sign up</a>.</div>
  <div class="fs-5 text-muted"><a href="{{ route('forgot-password') }}" class="font-bold">Forgot password?</a>.</div>
</div>
@endsection