@extends('layouts.auth')
@section('title', 'Forgot Password')
@section('content')
<div class="fs-3 fw-bold mb-3">Forgot Password.</div>
<p class="fs-5 text-muted mb-5">Please enter your email address. A password reset link will be sent to your email.</p>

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

<form method="POST" action="{{ route('post-forgot-password') }}">
  @csrf
    <div class="form-group">
      <input type="email" class="form-control fs-5" name="email" placeholder="johndoe@example.com" value="{{ old('email') }}">
      @error('email')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary btn-block fs-5">Request Reset Password Link</button>
</form>

<div class="text-center mt-5">
  <div class="fs-5 text-muted">Already have an account? <a href="{{ route('login') }}" class="font-bold">Log in</a>.</div>
</div>
@endsection