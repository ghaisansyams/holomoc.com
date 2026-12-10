@extends('catalog.layout', ['pageType' => 'contact'])
@php use App\Support\Art; use App\Support\Icon; $phone = preg_replace('/[^0-9]/', '', $contact->phone_number ?? '62816712339'); @endphp
@section('title', __('Get In Touch'))
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><b>{{ __('Get in touch') }}</b>@endsection

@section('content')
<header class="phead">
    <div class="wrap">
        <span class="eyebrow rv">{{ __('Get in touch') }}</span>
        <h1 class="rv d1">{{ $page['title'] }}</h1>
        <p class="lede rv d2">{{ $page['lede'] }}</p>
    </div>
</header>

<div class="wrap" style="padding-block:24px 8px">
    <div class="contact">
        @include('catalog.partials.inquiry-form', ['success' => $page['success']])

        <div class="info">
            <ol class="card next rv d1">
                @foreach ($page['steps'] as $st)<li><span><b>{{ $st['title'] }}</b>{{ $st['text'] }}</span></li>@endforeach
            </ol>
            <div class="card row rv d2">{{ Icon::svg('pin', 20) }}<div><b>{{ __('Studio') }}</b><span>{{ $contact->address ?? '' }}</span></div></div>
            <div class="card row rv d2">{{ Icon::svg('mail', 20) }}<div><b>{{ __('Email') }}</b><a href="mailto:{{ $contact->email ?? '' }}">{{ $contact->email ?? '' }}</a></div></div>
            <div class="card row rv d3">{{ Icon::svg('phone', 20) }}<div><b>{{ __('WhatsApp') }}</b><a href="https://wa.me/{{ $phone }}" rel="noopener">+{{ $phone }}</a></div></div>
        </div>
    </div>
</div>
<div style="height:40px"></div>
@endsection
