@extends('layouts.portal')
@section('title', 'Forgot password')
@section('heading', 'Forgot password')
@section('lead', 'Enter your email and we will send you a reset link.')
@section('content')
<form method="POST" action="{{ route('post-forgot-password') }}">
    @csrf
    <div class="pt-field">
        <div class="pt-row"><label for="email">Email</label></div>
        <div class="pt-input">
            <input id="email" type="email" name="email" placeholder="name@company.com" autocomplete="email" required value="{{ old('email') }}" @error('email') aria-invalid="true" @enderror>
        </div>
        @error('email')<p class="pt-err" role="alert">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="pt-btn">Send reset link</button>
</form>
<p class="pt-switch">Remembered it? <a href="{{ route('login') }}" class="pt-link">Sign in</a></p>
@endsection
