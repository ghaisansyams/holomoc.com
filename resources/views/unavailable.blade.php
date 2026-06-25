@extends('layouts.user')
@section('title', 'Halaman Tidak Tersedia')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="d-flex flex-column align-items-center justify-content-center text-center" style="min-height: 50vh;">
        <h3 class="mb-3">Halaman Tidak Tersedia</h3>
        <p class="text-muted mb-4">Halaman ini sementara tidak dapat diakses. Silakan coba lagi nanti.</p>
        <a href="{{ route('index') }}" class="btn btn-success">Kembali ke Beranda</a>
    </div>
</div>
@endsection
