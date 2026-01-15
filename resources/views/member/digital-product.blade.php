@extends('templates.pages')
@section('title', 'Produk Digital')
@push('styles')
<style>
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
</style>
@endpush
@section('content')
<div class="row d-flex justify-content-between mb-0 mb-md-3">
  <div class="col-md-6 px-2">
    <div class="h3 font-weight-bold text-dark mb-0">Produk Digital</div>
  </div>
  <div class="col-md-6 px-2">
    <nav class="d-flex justify-content-start justify-content-md-end">
      <ol class="breadcrumb bg-transparent px-0 mb-0">
        <li class="breadcrumb-item small"><a href="{{ route('member.dashboard') }}">Member</a></li>
        <li class="breadcrumb-item small active">Produk Digital</li>
      </ol>
    </nav>
  </div>
</div>
<div class="row">
    @foreach ($digitalProducts as $digitalProduct)
        <div class="col-lg-3 p-2">
            <div class="card border h-100 zoom-card" style="border-radius: 13px;">
                <div class="image-wrapper position-relative">
                  <img src="{{ asset('storage/' . $digitalProduct->thumbnail) }}" class="card-img-top zoom-hover" alt="">
                  <div class="image-overlay"></div>
                </div>
                <div class="card-body d-flex flex-column justify-content-between p-3">
                    <div>
                        <div class="d-flex" style="gap: 5px;"><span class="badge bg-light text-primary">{{ $digitalProduct->category->name }}</span><span class="badge bg-light text-primary">{{ $digitalProduct->format }}</span></div>
                        <div class="font-weight-bold text-dark h5 mt-3">{{ $digitalProduct->title }}</div>
                        <div>{{ \Illuminate\Support\Str::limit($digitalProduct->description, 70, '...') }}</div>
                    </div>
                    <a href="{{ route('member.digital-product.detail', ['slug' => $digitalProduct->slug]) }}" class="btn btn-primary btn-block">Lihat Detail Produk</a>
                </div>
            </div>
        </div>
    @endforeach

    <div class="col-12 mt-4 d-flex justify-content-center">
      {{ $digitalProducts->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection