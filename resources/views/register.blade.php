@extends('layouts.auth')
@section('title', 'Register')
@section('meta_description', 'Create a Holomoc account to access immersive media services, interactive technology solutions, and project collaboration tools.')
@section('content')
<div class="fs-3 fw-bold mb-3">Sign Up.</div>
<p class="fs-5 text-muted mb-5">Get started by creating your account below.</p>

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

<form method="POST" action="{{ route('post-register') }}">
  @csrf

  <div class="form-group">
    <input type="text" class="form-control fs-5" name="name" placeholder="John Doe" value="{{ old('name') }}">
    @error('name')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="form-group">
    <input type="text" class="form-control number fs-5" name="phone_number" placeholder="08xxxxxxxxxx" value="{{ old('phone_number') }}">
    @error('phone_number')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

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

  <div class="form-group">
    <div class="password-wrapper">
      <input type="password" class="form-control fs-5 password-input" name="password_confirmation" placeholder="Please enter the same password again" value="{{ old('password_confirmation') }}">
      <button type="button" class="toggle-password">
        <i class="bi bi-eye-slash"></i>
      </button>
    </div>
    @error('password_confirmation')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <button type="submit" class="btn btn-primary btn-block fs-5">Sign Up</button>
  <div class="text-center my-2 small text-muted">OR</div>
  <a href="{{ route('google.redirect') }}" class="btn btn-light btn-block d-flex align-items-center justify-content-center gap-2">
    <img src="{{ asset('img/google.svg') }}" alt="Google" height="30">
    <span class="fs-5">Login with Google</span>
  </a>
</form>

<div class="text-center mt-5">
  <div class="fs-5 text-muted">Already have an account? <a href="{{ route('login') }}" class="font-bold">Log in</a>.</div>
</div>
@endsection
