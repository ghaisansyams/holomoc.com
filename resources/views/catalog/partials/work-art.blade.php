{{-- One flat drawing per catalog category, in the theme colours. Shapes: a = accent, b = soft accent, c = card, l = line, m = muted bar. --}}
<svg class="wd-art" viewBox="0 0 400 250" aria-hidden="true" focusable="false">
    <path class="g" d="M95 18v214M155 18v214M215 18v214M275 18v214M335 18v214M40 62h320M40 125h320M40 188h320"/>
    <path class="p" d="M66 40h12M72 34v12M330 214h12M336 208v12"/>
    @switch($slug)
        @case('ai-agents')
            <rect class="s" x="98" y="52" width="190" height="156" rx="14"/>
            <rect class="c" x="90" y="46" width="190" height="156" rx="14"/>
            <circle class="b" cx="122" cy="80" r="17"/><circle class="a" cx="122" cy="75" r="7"/><path class="a" d="M110 91c2-8 22-8 24 0z"/>
            <rect class="m" x="148" y="72" width="76" height="7" rx="3.5"/><rect class="m soft" x="148" y="86" width="50" height="6" rx="3"/>
            <rect class="b" x="108" y="112" width="116" height="28" rx="10"/><rect class="a" x="146" y="148" width="116" height="28" rx="10"/>
            <rect class="m" x="120" y="123" width="74" height="6" rx="3"/><rect class="w" x="160" y="159" width="70" height="6" rx="3"/>
            <rect class="a" x="294" y="76" width="52" height="40" rx="12"/><circle class="w" cx="309" cy="96" r="4"/><circle class="w" cx="320" cy="96" r="4"/><circle class="w" cx="331" cy="96" r="4"/>
            @break
        @case('ai-integration')
            <path class="l" d="M200 96V56M200 154v40M171 125H92M229 125h79M180 105l-62-44M220 145l62 44"/>
            <rect class="a" x="164" y="89" width="72" height="72" rx="14"/><rect class="w" x="184" y="109" width="32" height="32" rx="7"/><rect class="a" x="194" y="119" width="12" height="12" rx="3"/>
            <rect class="c" x="172" y="32" width="56" height="32" rx="9"/><rect class="m" x="184" y="45" width="32" height="6" rx="3"/>
            <rect class="c" x="52" y="108" width="52" height="34" rx="9"/><circle class="a" cx="78" cy="125" r="7"/>
            <rect class="c" x="296" y="108" width="52" height="34" rx="9"/><rect class="b" x="309" y="118" width="26" height="14" rx="4"/>
            <circle class="b" cx="112" cy="55" r="14"/><circle class="a" cx="112" cy="55" r="5"/>
            <rect class="c" x="264" y="174" width="56" height="32" rx="9"/><rect class="m" x="276" y="187" width="32" height="6" rx="3"/>
            @break
        @case('projection-mapping-1')
            <path class="b" d="M262 92l-168 38v-30z" opacity=".7"/><path class="b" d="M262 92l-120 118-26-34z" opacity=".45"/>
            <path class="a" d="M116 98l50-26 50 26-50 26z"/><path class="c" d="M116 98l50 26v62l-50-26z"/><path class="s2" d="M216 98l-50 26v62l50-26z"/>
            <path class="l" d="M133 118v33M150 127v33M183 127v33M200 118v33"/>
            <rect class="c" x="262" y="76" width="70" height="40" rx="10"/><circle class="a" cx="278" cy="96" r="10"/><rect class="m" x="296" y="92" width="26" height="7" rx="3.5"/>
            <path class="l" d="M297 116v74M276 190h42"/><path class="l" d="M78 204h244"/>
            @break
        @case('immersive-projection-1')
            <path class="b" d="M70 196V108C70 66 128 40 200 40s130 26 130 68v88z"/>
            <path class="l" d="M70 196V108C70 66 128 40 200 40s130 26 130 68v88M70 108c24 22 78 34 130 34s106-12 130-34M135 52v86M265 52v86"/>
            <circle class="a" cx="150" cy="86" r="13"/><circle class="w" cx="232" cy="74" r="6"/><circle class="a" cx="262" cy="108" r="8"/><circle class="w" cx="118" cy="116" r="5"/>
            <circle class="s2" cx="172" cy="160" r="11"/><path class="s2" d="M158 196c0-34 28-34 28 0z"/><circle class="s2" cx="228" cy="168" r="9"/><path class="s2" d="M216 196c0-27 24-27 24 0z"/>
            <path class="l" d="M52 196h296"/>
            @break
        @case('interactive-projection')
            <path class="c" d="M58 188l62-62h160l62 62z"/>
            <ellipse class="l" cx="200" cy="170" rx="30" ry="10"/><ellipse class="l" cx="200" cy="170" rx="58" ry="18" opacity=".6"/><ellipse class="l" cx="262" cy="158" rx="22" ry="7"/>
            <circle class="a" cx="200" cy="82" r="16"/><path class="a" d="M182 108q18-10 36 0l6 40h-12l-3 26h-18l-3-26h-12z"/>
            <circle class="b" cx="130" cy="164" r="7"/><circle class="b" cx="286" cy="174" r="6"/>
            <rect class="c" x="172" y="30" width="56" height="26" rx="8"/><circle class="a" cx="200" cy="43" r="7"/><path class="b" d="M184 56l-34 70h100l-34-70z" opacity=".4"/>
            @break
        @case('av-performance')
            <rect class="c" x="76" y="44" width="248" height="92" rx="12"/>
            <path class="eq" d="M100 116v-26M118 116V78M136 116V64M154 116V86M172 116V72M190 116V58M208 116V80M226 116V68M244 116V92M262 116V74M280 116V62M298 116V96"/>
            <rect class="s2" x="108" y="150" width="184" height="52" rx="10"/><circle class="c" cx="146" cy="176" r="18"/><circle class="a" cx="146" cy="176" r="5"/><circle class="c" cx="254" cy="176" r="18"/><circle class="a" cx="254" cy="176" r="5"/>
            <rect class="a" x="182" y="164" width="36" height="8" rx="4"/><rect class="w" x="182" y="180" width="36" height="8" rx="4"/>
            @break
        @case('digital-signage')
            <rect class="s" x="154" y="42" width="106" height="150" rx="14"/>
            <rect class="c" x="146" y="36" width="108" height="150" rx="14"/><rect class="b" x="158" y="48" width="84" height="56" rx="8"/><path class="a" d="M166 96l22-24 16 16 10-9 20 17z"/><circle class="a" cx="224" cy="64" r="6"/>
            <rect class="m" x="158" y="114" width="62" height="7" rx="3.5"/><rect class="m soft" x="158" y="128" width="84" height="6" rx="3"/><rect class="a" x="158" y="146" width="84" height="26" rx="8"/><rect class="w" x="182" y="156" width="36" height="6" rx="3"/>
            <path class="l" d="M200 186v20M170 208h60"/>
            <circle class="a" cx="268" cy="152" r="14"/><path class="w" d="M264 146l10 6-10 6z"/>
            <rect class="c" x="74" y="76" width="52" height="40" rx="10"/><rect class="m" x="86" y="88" width="28" height="6" rx="3"/><rect class="m soft" x="86" y="100" width="20" height="5" rx="2.5"/>
            @break
        @case('video-wall')
            @foreach ([0, 1, 2] as $col)
                @foreach ([0, 1] as $row)
                    <rect class="{{ ($col + $row) % 2 ? 'b' : 'c' }}" x="{{ 76 + $col * 84 }}" y="{{ 36 + $row * 56 }}" width="80" height="52" rx="7"/>
                @endforeach
            @endforeach
            <path class="eq" d="M92 76l16-14 14 8 22-18M262 132v-12M276 132v-22M290 132v-16M304 132v-28"/><circle class="a" cx="200" cy="62" r="15"/><circle class="w" cx="200" cy="62" r="6"/>
            <rect class="s2" x="112" y="172" width="176" height="30" rx="8"/><rect class="a" x="128" y="183" width="34" height="8" rx="4"/><rect class="w" x="172" y="183" width="22" height="8" rx="4"/><rect class="w" x="204" y="183" width="22" height="8" rx="4"/><circle class="a" cx="262" cy="187" r="6"/>
            @break
        @case('3d-visualization')
            <ellipse class="l" cx="200" cy="178" rx="116" ry="30" stroke-dasharray="6 7"/>
            <path class="a" d="M148 94l52-30 52 30-52 30z"/><path class="b" d="M148 94l52 30v62l-52-30z"/><path class="s2" d="M252 94l-52 30v62l52-30z"/>
            <path class="l" d="M148 94l52-30 52 30v62l-52 30-52-30zM148 94l52 30 52-30M200 124v62"/>
            <circle class="c" cx="148" cy="94" r="6"/><circle class="c" cx="252" cy="94" r="6"/><circle class="c" cx="200" cy="64" r="6"/><circle class="c" cx="200" cy="186" r="6"/>
            <rect class="c" x="286" y="52" width="58" height="74" rx="12"/><circle class="a" cx="304" cy="70" r="7"/><circle class="b" cx="326" cy="70" r="7"/><rect class="m" x="298" y="90" width="34" height="6" rx="3"/><rect class="m soft" x="298" y="104" width="24" height="5" rx="2.5"/>
            @break
        @default
            <rect class="c" x="110" y="62" width="180" height="126" rx="14"/><circle class="a" cx="200" cy="110" r="22"/><rect class="m" x="150" y="148" width="100" height="8" rx="4"/>
    @endswitch
</svg>
