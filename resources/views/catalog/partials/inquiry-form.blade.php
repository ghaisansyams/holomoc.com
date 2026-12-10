@php use App\Support\Icon; @endphp
        <div class="card form rv">
            <div class="ok-box" id="okBox">
                <span style="width:56px;height:56px;border-radius:50%;background:var(--ember);color:var(--ink);display:grid;place-items:center">{{ Icon::svg('check', 28) }}</span>
                <h2 class="h-3" style="font-size:1.6rem">{{ __('Request received.') }}</h2>
                <p class="muted" style="max-width:44ch">{{ $success }}</p>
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
                {{-- what the visitor wants to ask about: the catalog menu, several choices allowed --}}
                @php $groups = collect($nav ?? [])->filter(fn ($n) => !isset($n['heading']) && !empty($n['all'])); @endphp
                <div class="fld">
                    <span class="fld-l" id="svcLabel">{{ __('What would you like to ask about?') }}</span>
                    <details class="svc" data-ms>
                        <summary aria-labelledby="svcLabel svcValue">
                            <span class="svc-value" id="svcValue">
                                <span class="svc-empty" data-ms-empty>{{ __('Choose one or more services') }}</span>
                                <span class="svc-chips" data-ms-chips data-remove="{{ __('Remove') }}"></span>
                            </span>{{ Icon::svg('chevron', 18) }}</summary>
                        <div class="svc-list" role="group" aria-labelledby="svcLabel">
                            @foreach ($groups as $g)
                                <fieldset>
                                    <legend>{{ $g['label'] }}</legend>
                                    @forelse ($g['children'] as $c)
                                        <label><input type="checkbox" name="services[]" value="{{ $g['label'] }}: {{ $c['label'] }}"><span>{{ $c['label'] }}</span></label>
                                    @empty
                                        <label><input type="checkbox" name="services[]" value="{{ $g['label'] }}"><span>{{ $g['label'] }}</span></label>
                                    @endforelse
                                </fieldset>
                            @endforeach
                            <fieldset><legend>{{ __('Other') }}</legend><label><input type="checkbox" name="services[]" value="Something else"><span>{{ __('Something else') }}</span></label></fieldset>
                        </div>
                    </details>
                </div>
                <div class="fld"><label for="f-msg">{{ __('Tell us about the project') }}</label><textarea id="f-msg" name="message" placeholder="{{ __('Venue, expected visitors, preferred date, budget range, anything that helps.') }}" required></textarea><div class="err" data-err="message"></div></div>
                <button class="btn btn-p" type="submit" style="justify-self:start">{{ __('Send request') }}</button>
            </form>
        </div>
