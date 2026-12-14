@extends('layouts.portal')
@section('title', 'Reset password')
@section('heading', 'Reset password')
@section('lead', 'Choose a new password for your account.')
@section('content')
<form method="POST" action="{{ route('post-reset-password') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">
    <div class="pt-field">
        <div class="pt-row"><label for="password">New password</label></div>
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
    <button type="submit" class="pt-btn">Reset password</button>
</form>
<p class="pt-switch">Back to <a href="{{ route('login') }}" class="pt-link">sign in</a></p>
@endsection
