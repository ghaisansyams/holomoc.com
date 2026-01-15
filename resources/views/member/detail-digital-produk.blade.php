@extends('templates.pages')
@section('title', 'Program & Kurikulum')
@push('styles')
<style>
  .toggle-icon {
    font-size: 20px;
    text-decoration: none !important;
  }
  .card-header i {
    text-decoration: none !important;
  }

  .zoom-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .zoom-card:hover {
    transform: scale(1.02);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  }

  .image-wrapper {
    height: 270px;
    width: 100%;
    overflow: hidden;
    border-top-left-radius: 13px;
    border-top-right-radius: 13px;
    position: relative;
  }

  .image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.4s ease;
  }

  .image-wrapper img:hover {
    transform: scale(1.1);
  }

  .image-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 100%;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.5), transparent);
    opacity: 0;
    transition: opacity 0.4s ease;
    border-top-left-radius: 13px;
    border-top-right-radius: 13px;
    pointer-events: none;
  }

  .zoom-card:hover .image-overlay {
    opacity: 1;
  }
  .sketchfab-embed-wrapper {
    width: 100% !important;
  }
</style>
@endpush
@section('content')
<div class="row d-flex justify-content-between mb-0 mb-md-3">
  <div class="col-md-6 px-2 d-flex align-items-center" style="gap: 13px;">
    <a href="{{ route('member.course') }}" class="text-darcoration-none text-dark"><i class="fas fa-arrow-left" style="font-size: 20px;"></i></a>
    <div class="h3 font-weight-bold text-dark mb-0">{{ $digitalProduct->title }}</div>
  </div>
  <div class="col-md-6 px-2">
    <nav class="d-flex justify-content-start justify-content-md-end">
      <ol class="breadcrumb bg-transparent px-0 mb-0">
        <li class="breadcrumb-item small"><a href="{{ route('member.dashboard') }}">Member</a></li>
        <li class="breadcrumb-item small"><a href="{{ route('member.course') }}">Program & Kurikulum</a></li>
        <li class="breadcrumb-item small active">Rincian Materi</li>
      </ol>
    </nav>
  </div>
</div>
<div class="row">
    <div class="col-lg-8 px-2">
        <div class="card" style="border-radius: 13px;">
            
            <div class="card-body">
                @php
                  $embed = str_replace(
                    ['width="720"', 'height="480"'],
                    ['width="100%"', 'height="400"'],
                    $digitalProduct->embed_url
                  );
                @endphp

                <div>{!! $embed !!}</div>
                <div class="h5 font-weight-bold mt-2 mb-2">Deskripsi Produk</div>
                <div>{{ $digitalProduct->description ?? '' }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 px-2">
        <div class="card border zoom-card" style="border-radius: 13px;">
            <div class="image-wrapper position-relative">
              <img src="{{ asset('storage/' . $digitalProduct->thumbnail) }}" class="card-img-top zoom-hover" alt="">
              <div class="image-overlay"></div>
            </div>
            <div class="card-body d-flex flex-column">
                <div class="d-flex" style="gap: 5px;">
                    <span class="badge bg-light text-primary">{{ $digitalProduct->category->name }}</span>
                    <span class="badge bg-light text-primary">{{ $digitalProduct->format }}</span>
                </div>
                <div class="font-weight-bold text-dark h5 mt-3">{{ $digitalProduct->title }}</div>
                <div class="mt-2">
                  <a href="{{ $digitalProduct->download_url }}" class="btn btn-primary btn-block d-flex justify-content-between align-items-center">Donwload <i class="fas fa-chevron-right"></i>
                  </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://scripts.sirv.com/sirvjs/v3/sirv.js?modules=model"></script>
<script>
$(document).ready(function () {
  $('.collapse').on('show.bs.collapse', function () {
    $(this).prev().find('.toggle-icon')
      .removeClass('fa-chevron-down')
      .addClass('fa-chevron-up');
  });

  $('.collapse').on('hide.bs.collapse', function () {
    $(this).prev().find('.toggle-icon')
      .removeClass('fa-chevron-up')
      .addClass('fa-chevron-down');
  });
});
</script>
@endpush
