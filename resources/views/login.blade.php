@extends('layouts.portal')
@section('title', 'Sign in')
@section('meta_description', 'Sign in to your Holomoc account.')
@section('heading', 'Sign in')
@section('lead', 'Welcome back. Use your email or Google account.')
@section('content')
<form method="POST" action="{{ route('post-login') }}">
    @csrf
    <div class="pt-field">
        <div class="pt-row"><label for="email">Email</label></div>
        <div class="pt-input">
            <input id="email" type="email" name="email" placeholder="name@company.com" autocomplete="email" required value="{{ old('email') }}" @error('email') aria-invalid="true" @enderror>
        </div>
        @error('email')<p class="pt-err" role="alert">{{ $message }}</p>@enderror
    </div>
    <div class="pt-field">
        <div class="pt-row"><label for="password">Password</label><a href="{{ route('forgot-password') }}" class="pt-link">Forgot password?</a></div>
        <div class="pt-input has-eye">
            <input id="password" type="password" name="password" placeholder="Your password" autocomplete="current-password" required @error('password') aria-invalid="true" @enderror>
            <button type="button" class="pt-eye" aria-controls="password">Show</button>
        </div>
        @error('password')<p class="pt-err" role="alert">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="pt-btn">Sign in</button>
</form>
    <div class="pt-or">or</div>
    <a href="{{ route('google.redirect') }}" class="pt-btn is-alt">
        <img src="{{ asset('img/google.svg') }}" alt="">
        Continue with Google
    </a>
<p class="pt-switch">New to Holomoc? <a href="{{ route('register') }}" class="pt-link">Create an account</a></p>
@endsection
