@auth
@php
    $me = auth()->user();
    $isAdmin = (int) $me->role === 0;
    $first = \Illuminate\Support\Str::of($me->name)->trim()->explode(' ')->first();
    $initial = mb_strtoupper(mb_substr($me->name, 0, 1));
    $photo = $me->profile_image ? \Illuminate\Support\Facades\Storage::url($me->profile_image) : null;
@endphp
<details class="acc" data-account>
    <summary class="acc-b" aria-label="{{ __('Account menu') }}: {{ $me->name }}">
        <span class="acc-av notranslate" translate="no" aria-hidden="true">{{ $initial }}@if ($photo)<img src="{{ $photo }}" alt="" onerror="this.remove()">@endif</span>
        <span class="acc-n notranslate" translate="no">{{ $first }}</span>
        <span class="acc-chv">{{ \App\Support\Icon::svg('chevron', 14) }}</span>
    </summary>
    <div class="acc-m">
        <div class="acc-who">
            <p class="acc-state">{{ __('Signed in as') }}</p>
            <p class="acc-name notranslate" translate="no">{{ $me->name }}</p>
            <p class="acc-mail notranslate" translate="no">{{ $me->email }}</p>
        </div>
        <a href="{{ $isAdmin ? route('admin.dashboard') : route('profile') }}">{{ $isAdmin ? __('Admin dashboard') : __('My profile') }}</a>
        <a href="{{ $isAdmin ? route('admin.logout') : route('logout') }}">{{ __('Sign out') }}</a>
    </div>
</details>
@endauth
