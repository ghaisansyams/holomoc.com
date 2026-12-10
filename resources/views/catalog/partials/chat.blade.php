@php
    $phone = preg_replace('/[^0-9]/', '', $contact->phone_number ?? '');
    // Ready answers: no AI call, so they never use the quota.
    $ready = [
        ['q' => __('What does Holomoc do?'), 'a' => __('We build immersive media, projection mapping, interactive displays, games, simulators and AI solutions, from concept to installation.'), 'links' => [['name' => __('Browse the catalog'), 'url' => route('all-products')]]],
        ['q' => __('Where is the studio?'), 'a' => $contact->address ?? __('Ask us on WhatsApp.'), 'links' => []],
        ['q' => __('How do I get a quote?'), 'a' => __('Add products to your shortlist or send us your brief with the Request a quote form.'), 'links' => [['name' => __('Request a quote'), 'url' => route('inquiry')]]],
    ];
@endphp
<div class="hc" data-chat data-url="{{ route('chat') }}" data-error="{{ __('Something went wrong. Please try again.') }}">
    <section class="hc-panel" id="hcPanel" role="dialog" aria-label="{{ __('Holomoc assistant') }}" hidden>
        <header class="hc-head">
            <div><b>{{ __('Holomoc assistant') }}</b><span>{{ __('Ask about our products and services') }}</span></div>
            <button type="button" class="iconbtn" data-chat-close aria-label="{{ __('Close chat') }}">{{ \App\Support\Icon::svg('x', 18) }}</button>
        </header>
        <div class="hc-log" data-chat-log aria-live="polite">
            <div class="hc-msg is-bot">{{ __('Hello. What would you like to know?') }}</div>
            <div class="hc-quick" data-chat-quick>
                @foreach ($ready as $r)
                    <button type="button" class="hc-q" data-answer="{{ json_encode($r) }}">{{ $r['q'] }}</button>
                @endforeach
            </div>
        </div>
        <form class="hc-form" data-chat-form>
            <input type="text" name="message" maxlength="400" autocomplete="off" aria-label="{{ __('Your question') }}" placeholder="{{ __('Type your question') }}">
            <button type="submit" class="hc-send" aria-label="{{ __('Send') }}">{{ \App\Support\Icon::svg('arrow', 18) }}</button>
        </form>
        <p class="hc-note">{{ __('Answers are written by AI and can be wrong. Please do not share personal data.') }}@if ($phone) <a href="https://wa.me/{{ $phone }}" target="_blank" rel="noopener">WhatsApp</a>@endif</p>
    </section>
    <button type="button" class="hc-fab" data-chat-open aria-expanded="false" aria-controls="hcPanel" aria-label="{{ __('Open chat') }}">{{ \App\Support\Icon::svg('chat', 24) }}</button>
</div>
