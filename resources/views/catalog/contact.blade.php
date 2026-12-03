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
        <div class="card form rv">
            <div class="ok-box" id="okBox">
                <span style="width:56px;height:56px;border-radius:50%;background:var(--ember);color:var(--ink);display:grid;place-items:center">{{ Icon::svg('check', 28) }}</span>
                <h2 class="h-3" style="font-size:1.6rem">{{ __('Request received.') }}</h2>
                <p class="muted" style="max-width:44ch">{{ $page['success'] }}</p>
                <a class="btn btn-p" id="okWa" href="#" target="_blank" rel="noopener">{{ __('Continue on WhatsApp') }}</a>
            </div>
            <form id="inquiryForm" action="{{ route('inquiry-submit') }}" method="POST" novalidate
                  @if ($product) data-product="{{ $product->slug }}" data-product-name="{{ $product->name }}" data-product-art="{{ $product->coverUrl() }}" @endif
                  style="display:grid;gap:18px">
                @csrf
                <div>
                    <h2 class="h-3" style="margin-bottom:4px">{{ __('Solutions of interest') }}</h2>
                    <p class="muted" style="font-size:14px;margin-bottom:12px">{{ __('Collected from your shortlist. Remove anything you do not need.') }}</p>
                    <div class="qitems" id="quoteItems"></div>
                </div>
                <div class="f2c">
                    <div class="fld"><label for="f-name">{{ __('Full name') }}</label><input id="f-name" name="name" autocomplete="name" required><div class="err" data-err="name"></div></div>
                    <div class="fld"><label for="f-phone">{{ __('Phone / WhatsApp') }}</label><input id="f-phone" name="phone_number" type="tel" autocomplete="tel" required><div class="err" data-err="phone_number"></div></div>
                </div>
                <div class="fld"><label for="f-email">{{ __('Work email') }}</label><input id="f-email" name="email" type="email" autocomplete="email" required><div class="err" data-err="email"></div></div>
                <div class="fld"><label for="f-msg">{{ __('Tell us about the project') }}</label><textarea id="f-msg" name="message" placeholder="{{ __('Venue, expected visitors, preferred date, budget range, anything that helps.') }}" required></textarea><div class="err" data-err="message"></div></div>
                <button class="btn btn-p" type="submit" style="justify-self:start">{{ __('Send request') }}</button>
            </form>
        </div>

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
