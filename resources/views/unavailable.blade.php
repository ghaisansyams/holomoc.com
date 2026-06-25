@extends('layouts.user')
@section('title', 'Page Unavailable')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="d-flex flex-column align-items-center justify-content-center text-center" style="min-height: 50vh;">
        <h3 class="mb-3">Page Unavailable</h3>
        <p class="text-muted mb-4">This page is currently unavailable. Please try again later.</p>
        <a href="{{ route('index') }}" class="btn btn-success">Back to Home</a>
    </div>
</div>
@endsection
