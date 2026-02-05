@extends('layouts.user')
@section('title', $game->name)
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('games') }}">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">games</li>
                        <li class="breadcrumb-item"></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section>
        <div class="row">
            <div class="col-12">
                <div class="card mb-0">
                    <div class="card-content">
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="fotorama mb-4 mb-md-0"
                                        data-nav="thumbs"
                                        data-width="100%"
                                        data-ratio="1/1"
                                        data-fit="cover"
                                        data-allowfullscreen="true"
                                        data-transition="crossfade"
                                        data-loop="true"
                                        data-autoplay="true"
                                        >
                                        @foreach ($game->gameImages as $gameImage)
                                            <img src="{{ asset('storage/' . $gameImage->image) }}"
                                                alt="{{ $game->name }}">
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h4 class="card-title mb-4">{{ $game->name }}</h4>
                                    <p class="mb-4">{{ $game->summary }}</p>
                                    <h4 class="mb-4">Rp {{ number_format((int) $game->price, 0, ',', '.') }}</h4>
                                    <div class="">
                                      @auth
                                          @if ($hasPurchased)
                                              <a href="{{ $game->download_url }}"
                                                class="btn btn-primary rounded-pill px-4" target="_blank">
                                                  Download
                                              </a>
                                          @else
                                              <a href="{{ route('game-checkout', ['game' => $game->slug]) }}"
                                                class="btn btn-primary rounded-pill px-4">
                                                  Get
                                              </a>
                                          @endif
                                          <a href="{{ route('game-rent', [
                                              'game' => $game->slug
                                          ]) }}" class="btn btn-warning rounded-pill px-4">
                                              Rent
                                          </a>
                                      @else
                                          <a href="{{ route('login') }}"
                                            class="btn btn-primary rounded-pill px-4">
                                              Get
                                          </a>
                                          <a href="{{ route('login') }}"
                                            class="btn btn-warning rounded-pill px-4">
                                              Rent
                                          </a>
                                      @endauth
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="card-text">
                                    <div class="tinymce-content">
                                        {!! request()->isSecure()
                                            ? preg_replace('/(src|href)=["\']?(http:\/\/|\/\/)/i', '$1="https://', $game->description)
                                            : $game->description
                                        !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection