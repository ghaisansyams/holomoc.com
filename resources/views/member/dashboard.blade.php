@extends('templates.pages')
@section('title', 'Dashboard')
@section('content')
<div class="row">
  <div class="col-12">
    <div class="col-12 col-md-8 text-center mx-auto">
      <div class="font-weight-bold h1 text-center text-dark">Welcome to <span class="text-warning">Pelajar Digital</span></div>
      <div class="h5 mt-3">Selamat {{ auth()->user()->name }}! Kamu sudah 1 langkah lebih awal dari teman-teman yang lain 😊</div>
      <div class="h5 mt-3">Langkah selanjutnya silahkan tonton VIDEO PENTING dibawah ini ya.</div>
    </div>
    @foreach ($tutorials as $tutorial)
      <div class="mt-5">
        <div class="h4 font-weight-bold text-dark text-center mb-3">{{ $tutorial->title }}</div>
        @switch($tutorial->type)
          @case('url')
            <div class="embed-responsive embed-responsive-16by9">
              <iframe class="embed-responsive-item"
                  src="{{ str_replace('watch?v=', 'embed/', explode('&', $tutorial->url)[0]) }}"
                  allowfullscreen>
              </iframe>
            </div>
          @break
          @case('embed')
            <div class="d-flex justify-content-center mb-3">{!! $tutorial->url !!}</div>
          @break
        @endswitch
      </div>
    @endforeach
    <div class="mt-5">
      <div class="h4 font-weight-bold text-dark text-center">Info Kopdar & Update Seputar Digital Marketing (Klik link dibawah) :</div>
      <div class="d-flex flex-md-row flex-column justify-content-center mt-5" style="gap: 5px;">
        <a href="https://chat.whatsapp.com/FtCQvAC2JLP8jTxGrYYO8P" target="_blank" class="btn btn-success p-2 px-4" style="font-size: 15px; border-radius: 30px;"><i class="fab fa-whatsapp"></i> Join Channel WhatsApp</a>
        <a href="" target="_blank" class="btn btn-info p-2 px-4" style="font-size: 15px; border-radius: 30px;"><i class="fab fa-telegram-plane"></i> Join Channel Telegram</a>
      </div>
    </div>
    <div class="mt-5">
      <div class="h4 font-weight-bold text-dark text-center">Ada pertanyaan atau kendala teknis? Silahkan hubungi tim konsultan kami :</div>
      <div class="text-center mt-3"><a href="https://wa.me/08161118236" target="_blank" class="btn btn-success p-2 px-4" style="font-size: 15px; border-radius: 30px;"><i class="fab fa-whatsapp"></i> Hubungi Kami via WhatsApp</a></div>
      <div class="justify-content-center mt-3" style="display: flex; gap: 10px;">
        <a href="" target="_blank" class="text-dark"><i style="font-size: 35px !important;" class="fab fa-facebook-f"></i></a>
        <a href="" target="_blank" class="text-dark"><i style="font-size: 35px !important;" class="fab fa-instagram"></i></a>
        <a href="" target="_blank" class="text-dark"><i style="font-size: 35px !important;" class="fab fa-youtube"></i></a>
      </div>
    </div>
</div>
@endsection
@push('scripts')
@if(Session::get('logout_other_device'))
  <script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            icon: 'info',
            title: 'Sesi Lain Dihentikan',
            text: 'Anda sebelumnya login di perangkat lain. Sesi tersebut telah diakhiri demi keamanan.',
            confirmButtonText: 'Oke'
        });
    });
  </script>
@endif
@endpush
