<div class="band rv">
    <span class="eyebrow">{{ __('Ready when you are') }}</span>
    <h2 class="h-2" style="margin-top:14px">{{ $b['title'] }}</h2>
    @if (!empty($b['text']))<p class="lede" style="margin-bottom:26px">{{ $b['text'] }}</p>@endif
    <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn btn-p" href="{{ $b['href'] ?: route('inquiry', ['product' => $product->slug]) }}">{{ __($b['button'] ?: 'Request a quote') }} {{ \App\Support\Icon::svg('arrow', 18) }}</a>
        <a class="btn btn-g" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone_number ?? '') }}?text={{ rawurlencode(__('Hi Holomoc, I am interested in') . ' ' . $product->name . ' (' . $url . ')') }}" rel="noopener">{{ __('Chat on WhatsApp') }}</a>
    </div>
</div>
