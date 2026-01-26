@extends('layouts.auth')
@section('title', 'Reset Password')
@section('content')
<div class="fs-3 fw-bold mb-3">Reset Password.</div>
<p class="fs-5 text-muted mb-5">Create a new password for your account.</p>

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

<form method="POST" action="{{ route('post-reset-password') }}">
  @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">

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
    <button type="submit" class="btn btn-primary btn-block fs-5">Reset Password</button>
</form>

<div class="text-center mt-5">
  <div class="fs-5 text-muted">Already have an account? <a href="{{ route('login') }}" class="font-bold">Log in</a>.</div>
</div>
@endsection