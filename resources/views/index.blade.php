@extends('layouts.user')
@section('title', 'Immersive Media Intergrator')
@section('meta_description', 'Holomoc is an immersive media integrator delivering interactive experiences through visual, audio, games, AR/VR, and spatial design for events and venues.')
@section('content')
<div 
    class="text-center mb-5 d-flex align-items-center"
    style="
      min-height: 100vh;
      background-image: linear-gradient(
        rgba(0,0,0,0.70),
        rgba(0,0,0,0.70)
      ), url('{{ $setting->background_image ? Storage::url($setting->background_image) : asset('bg.png') }}');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      color: #fff;
    "
  >
    <div class="container">
        <div class="col-10 col-md-12 display-5 mx-auto fw-bold mb-3 text-white">{{ $setting->title }}</div>

        <div class="mb-5 col-10 col-md-7 mx-auto fw-light text-white">{{ $setting->subtitle }}</div>

        <div class="d-flex flex-column flex-md-row gap-3 justify-content-center align-items-center">
            <a href="#more" class="btn btn-primary">
                View Works
            </a>
            <a href="{{ Storage::url($setting->brochure) }}" class="btn btn-success" download>
                Brochure <i class="bi bi-download"></i>
            </a>
        </div>
    </div>
</div>
<div class="p-3">
  <div id="more" class="col-md-10 mx-auto px-3">
      <div class="row g-3">
          @foreach ($widgets as $widget)
          <div class="col-6 col-md-3">
              <div class="card mb-0">
                  <div class="card-body d-flex flex-column justify-content-center align-items-center text-center" style="height: 130px;">
                      <div>
                          <img src="{{ $widget->icon ? Storage::url($widget->icon) : asset('star.png') }}" style="width: 50px; height: 50px; object-fit: cover;" class="mb-2">
                          <div>{{ $widget->name }}</div>
                      </div>
                  </div>
              </div>
          </div>
          @endforeach
      </div>
  </div>
  <div class="col-md-10 mx-auto">
      <div class="text-muted fw-light small px-3" style="margin-bottom: 50px;">{!! nl2br($setting->description) !!}</div>
      <div class="px-3 rounded" style="margin-bottom: 70px;">
          <img src="{{ $setting->description_image ? Storage::url($setting->description_image) : asset('about.png') }}" class="w-100 img-fluid" alt="">
      </div>
      <div class="mb-4 mb-md-5 fs-4 px-3">Products</div>
      <div class="row g-3" style="margin-bottom: 70px;">
          @foreach ($products as $product)
              <div class="col-12 col-md-6 d-flex">
                  <div class="card rounded-3 h-100 mb-0 w-100">
                    <div class="card-body p-3">
                          <div class="image-1x1 rounded mb-3" style="height:300px; overflow:hidden;">
                              @if($product->images->isNotEmpty())
                                  <img src="{{ Storage::url($product->images->first()->image) }}" class="" style="width:100%; height:100%; object-fit:cover;">
                              @else
                                  <img src="{{ asset('bg.png') }}" class="" style="width:100%; height:100%; object-fit:cover;">
                              @endif
                          </div>
                          <div class="fs-5 fw-bold text-success mb-2">{{ $product->name }}</div>
                          <div class="text-muted fw-light mb-4 small">{{ \Illuminate\Support\Str::limit($product->summary, 100, '...') }}</div>
                          <div class="text-end">
                              <a href="{{ route('product-detail', [
                                  'section' => $product->category->section->slug,
                                  'category' => $product->category->slug,
                                  'slug' => $product->slug,
                              ]) }}" class="text-muted fw-light small mt-auto">See More <i class="bi bi-arrow-right"></i></a>
                          </div>
                      </div>
                  </div>
              </div>
          @endforeach
      </div>

      <div class="mb-4 mb-md-5 fs-4 px-3">What We Do?</div>
      <div class="row g-3" style="margin-bottom: 70px;">
          @foreach ($services as $service)
              <div class="col-12 col-md-3 d-flex">
                  <div class="card rounded-3 h-100 mb-0">
                      <div class="card-body p-3">
                          <div class="fw-bold text-success mb-3">{{ $service->title }}</div>
                          <div class="text-muted fw-light small">{{ $service->description }}</div>
                      </div>
                  </div>
              </div>
          @endforeach
      </div>

      <div class="mb-4 mb-md-5 fs-4 text-center">Recent Clients</div>
      <div class="partnership-slider" style="margin-bottom: 50px;">
          @foreach ($partnerships as $partnership)
              <div>
                  @if (!empty($partnership->link))
                      <a href="{{ $partnership->link }}" target="_blank" rel="noopener noreferrer">
                          <img src="{{ Storage::url($partnership->logo) }}"
                              title="{{ $partnership->name }}"
                              alt="{{ $partnership->name }}">
                      </a>
                  @else
                      <img src="{{ Storage::url($partnership->logo) }}"
                          title="{{ $partnership->name }}"
                          alt="{{ $partnership->name }}">
                  @endif
              </div>
          @endforeach
      </div>
  </div>
</div>
@endsection
@push('script')
<script>
    $(document).ready(function () {
        $('.partnership-slider').slick({
            slidesToShow: 5,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 1000,
            arrows: false,
            dots: false,
            infinite: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 4
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 2
                    }
                }
            ]
        });
    });
</script>
@endpush