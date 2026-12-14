@extends('layouts.portal')
@section('title', 'Create account')
@section('meta_description', 'Create a Holomoc account.')
@section('heading', 'Create account')
@section('lead', 'Fill in your details to get started.')
@section('content')
<form method="POST" action="{{ route('post-register') }}">
    @csrf
    <div class="pt-field">
        <div class="pt-row"><label for="name">Full name</label></div>
        <div class="pt-input">
            <input id="name" type="text" name="name" placeholder="Your name" autocomplete="name" required value="{{ old('name') }}" @error('name') aria-invalid="true" @enderror>
        </div>
        @error('name')<p class="pt-err" role="alert">{{ $message }}</p>@enderror
    </div>
    <div class="pt-field">
        <div class="pt-row"><label for="phone_number">Phone number</label></div>
        <div class="pt-input">
            <input id="phone_number" type="tel" name="phone_number" placeholder="08xxxxxxxxxx" autocomplete="tel" required inputmode="numeric" data-digits value="{{ old('phone_number') }}" @error('phone_number') aria-invalid="true" @enderror>
        </div>
        @error('phone_number')<p class="pt-err" role="alert">{{ $message }}</p>@enderror
    </div>
    <div class="pt-field">
        <div class="pt-row"><label for="email">Email</label></div>
        <div class="pt-input">
            <input id="email" type="email" name="email" placeholder="name@company.com" autocomplete="email" required value="{{ old('email') }}" @error('email') aria-invalid="true" @enderror>
        </div>
        @error('email')<p class="pt-err" role="alert">{{ $message }}</p>@enderror
    </div>
    <div class="pt-field">
        <div class="pt-row"><label for="password">Password</label></div>
        <div class="pt-input has-eye">
            <input id="password" type="password" name="password" placeholder="Create a password" autocomplete="new-password" required @error('password') aria-invalid="true" @enderror>
            <button type="button" class="pt-eye" aria-controls="password">Show</button>
        </div>
        <p class="pt-hint">At least 8 characters with an uppercase letter, a number and a symbol.</p>
        @error('password')<p class="pt-err" role="alert">{{ $message }}</p>@enderror
    </div>
    <div class="pt-field">
        <div class="pt-row"><label for="password_confirmation">Confirm password</label></div>
        <div class="pt-input has-eye">
            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Repeat the password" autocomplete="new-password" required @error('password_confirmation') aria-invalid="true" @enderror>
            <button type="button" class="pt-eye" aria-controls="password_confirmation">Show</button>
        </div>
        @error('password_confirmation')<p class="pt-err" role="alert">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="pt-btn">Create account</button>
</form>
    <div class="pt-or">or</div>
    <a href="{{ route('google.redirect') }}" class="pt-btn is-alt">
        <img src="{{ asset('img/google.svg') }}" alt="">
        Continue with Google
    </a>
<p class="pt-switch">Already have an account? <a href="{{ route('login') }}" class="pt-link">Sign in</a></p>
@endsection
