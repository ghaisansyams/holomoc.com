<section class="sec" style="padding-top:0">
    <div class="wrap">
        <div class="band rv">
            <span class="eyebrow">{{ __($eyebrow ?? 'Next step') }}</span>
            <h2 class="h-2" style="margin-top:14px">{{ __($title ?? 'Have a venue in mind?') }}</h2>
            <p class="lede" style="margin-bottom:28px">{{ __($text ?? 'Tell us about the space, the audience and the goal. We will come back with a concept, a rough budget and a timeline.') }}</p>
            <div style="display:flex;gap:12px;flex-wrap:wrap">
                <a class="btn btn-p" href="{{ route('inquiry') }}">{{ __($button ?? 'Request a quote') }} {{ \App\Support\Icon::svg('arrow', 18) }}</a>
                <a class="btn btn-g" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone_number ?? '62816712339') }}" rel="noopener">{{ __('Chat on WhatsApp') }}</a>
            </div>
        </div>
    </div>
</section>
