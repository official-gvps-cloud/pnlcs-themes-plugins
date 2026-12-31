{{-- Original layered SVG artwork for the `illustration` page widget.
     Decorative only (aria-hidden), drawn entirely from the theme tokens so
     light/dark schemes and the Website builder's Light/Dark preview follow
     the active palette. Animation is CSS-only in website.css and disabled
     under prefers-reduced-motion; nothing here needs JavaScript. --}}
@php
    // Mirrors the illustration widget's variants in Support/Widgets.php; the
    // hardcoded list keeps this partial working when the addon is absent
    // (the theme runs standalone). First six keys are the launch artwork:
    // stored documents spell them exactly, so they never change.
    $czIllusVariant = in_array($variant ?? '', [
        'banner', 'panel', 'wordpress', 'migration', 'support', 'studio',
        'cloud-servers', 'vps-rack', 'ssl-shield', 'domain-globe', 'database',
        'security-scan', 'cdn', 'backup', 'monitoring', 'team', 'rocket', 'mail', 'checkout',
    ], true)
        ? $variant
        : 'banner';
@endphp
<svg class="czw-illus__svg czw-illus__svg--{{ $czIllusVariant }}" viewBox="0 0 560 400" role="img" aria-hidden="true" focusable="false">
    @if($czIllusVariant === 'banner')
        {{-- Layered cloud-hosting banner: sky, sun, clouds, two layers of
             drifting hills and three floating product cards. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-grid" aria-hidden="true">
            <path d="M18 118 H542 M18 218 H542 M18 318 H542 M138 18 V382 M278 18 V382 M418 18 V382"/>
        </g>
        <circle class="czw-art-accent czw-art-pulse" cx="448" cy="96" r="35"/>
        <circle class="czw-art-accent-soft czw-art-pulse" cx="448" cy="96" r="52"/>
        <g class="czw-art-float czw-art-float--slow">
            <path class="czw-art-panel czw-art-outline" d="M76 144 a26 26 0 0 1 10 -50 a34 34 0 0 1 65 5 a23 23 0 0 1 3 45 z"/>
            <path class="czw-art-line" d="M111 116 q6 -14 20 -12"/>
        </g>
        <g class="czw-art-drift">
            <path class="czw-art-primary-soft" d="M18 308 C118 250 198 346 292 300 C376 258 458 316 542 280 V382 H18 Z"/>
            <path class="czw-art-primary czw-art-wave" d="M18 340 C136 292 210 366 330 326 C416 296 490 330 542 314 V382 H18 Z"/>
            <path class="czw-art-accent-soft" d="M18 368 C150 330 286 388 542 350 V382 H18 Z"/>
        </g>
        <g class="czw-art-float">
            <rect class="czw-art-panel czw-art-outline" x="112" y="112" width="316" height="188" rx="18"/>
            <path class="czw-art-panel-2" d="M112 146 H428 V130 a18 18 0 0 0 -18 -18 H130 a18 18 0 0 0 -18 18 Z"/>
            <circle class="czw-art-accent" cx="136" cy="130" r="5"/>
            <circle class="czw-art-accent-soft" cx="152" cy="130" r="5"/>
            <circle class="czw-art-accent-soft" cx="168" cy="130" r="5"/>
            <rect class="czw-art-primary" x="136" y="168" width="150" height="18" rx="9"/>
            <rect class="czw-art-muted-soft" x="136" y="198" width="236" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="136" y="218" width="188" height="9" rx="4.5"/>
            <rect class="czw-art-primary-soft" x="136" y="248" width="72" height="26" rx="13"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="224" y="248" width="72" height="26" rx="13"/>
            <g class="czw-art-bars">
                <rect class="czw-art-primary" x="336" y="244" width="14" height="28" rx="5"/>
                <rect class="czw-art-accent" x="356" y="224" width="14" height="48" rx="5"/>
                <rect class="czw-art-primary" x="376" y="234" width="14" height="38" rx="5"/>
            </g>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="356" y="194" width="154" height="116" rx="16"/>
            <rect class="czw-art-primary-soft" x="372" y="212" width="52" height="52" rx="12"/>
            <path class="czw-art-primary" d="M384 238 h28 M398 224 v28"/>
            <rect class="czw-art-ink" x="438" y="220" width="54" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="438" y="238" width="40" height="7" rx="3.5"/>
            <path class="czw-art-line-strong" d="M372 286 q18 -16 36 0 t36 0 t36 0"/>
            <circle class="czw-art-accent czw-art-pulse" cx="480" cy="280" r="5"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="66" y="242" width="120" height="56" rx="14"/>
            <circle class="czw-art-primary-soft" cx="92" cy="270" r="14"/>
            <path class="czw-art-primary" d="M92 262 v16 M84 270 h16"/>
            <rect class="czw-art-ink" x="116" y="258" width="50" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="116" y="274" width="36" height="7" rx="3.5"/>
        </g>
        <circle class="czw-art-accent czw-art-pulse" cx="90" cy="88" r="5"/>
        <circle class="czw-art-primary-soft-dot" cx="514" cy="230" r="7"/>
        <circle class="czw-art-accent-soft-dot" cx="300" cy="88" r="6"/>

    @elseif($czIllusVariant === 'panel')
        {{-- Control panel showcase: window chrome, sidebar, gauge, graph
             and monitor rows. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float">
            <rect class="czw-art-panel czw-art-outline" x="74" y="56" width="412" height="288" rx="18"/>
            <path class="czw-art-panel-2" d="M74 96 H486 V74 a18 18 0 0 0 -18 -18 H92 a18 18 0 0 0 -18 18 Z"/>
            <circle class="czw-art-accent" cx="98" cy="76" r="5"/>
            <circle class="czw-art-accent-soft" cx="114" cy="76" r="5"/>
            <circle class="czw-art-accent-soft" cx="130" cy="76" r="5"/>
            <rect class="czw-art-primary-soft" x="74" y="96" width="106" height="248" rx="0"/>
            <circle class="czw-art-primary" cx="104" cy="128" r="14"/>
            <rect class="czw-art-ink" x="96" y="154" width="60" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="96" y="180" width="68" height="7" rx="3.5"/>
            <rect class="czw-art-primary" x="86" y="206" width="82" height="26" rx="8"/>
            <rect class="czw-art-muted-soft" x="96" y="250" width="58" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="96" y="272" width="48" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="96" y="294" width="64" height="7" rx="3.5"/>
            <rect class="czw-art-panel czw-art-outline" x="198" y="114" width="270" height="92" rx="12"/>
            <path class="czw-art-line-strong czw-art-dash" d="M212 184 L246 158 L278 170 L312 140 L350 154 L392 128 L442 136"/>
            <circle class="czw-art-accent czw-art-pulse" cx="442" cy="136" r="5"/>
            <rect class="czw-art-panel czw-art-outline" x="198" y="220" width="122" height="108" rx="12"/>
            <circle class="czw-art-primary-soft" cx="259" cy="270" r="34"/>
            <circle class="czw-art-line-strong" cx="259" cy="270" r="24"/>
            <path class="czw-art-primary" d="M259 270 L259 248 A22 22 0 0 1 279 280 Z"/>
            <rect class="czw-art-muted-soft" x="226" y="310" width="66" height="6" rx="3"/>
            <rect class="czw-art-panel czw-art-outline" x="334" y="220" width="134" height="108" rx="12"/>
            <g class="czw-art-bars">
                <rect class="czw-art-primary" x="354" y="282" width="14" height="28" rx="5"/>
                <rect class="czw-art-accent" x="378" y="258" width="14" height="52" rx="5"/>
                <rect class="czw-art-primary" x="402" y="270" width="14" height="40" rx="5"/>
                <rect class="czw-art-accent" x="426" y="244" width="14" height="66" rx="5"/>
            </g>
            <rect class="czw-art-muted-soft" x="354" y="238" width="54" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="112" y="88" width="150" height="58" rx="14"/>
            <circle class="czw-art-accent czw-art-pulse" cx="138" cy="117" r="9"/>
            <rect class="czw-art-ink" x="156" y="105" width="76" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="156" y="121" width="56" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="342" y="296" width="164" height="62" rx="14"/>
            <circle class="czw-art-primary-soft" cx="368" cy="327" r="14"/>
            <path class="czw-art-primary" d="M360 327 l5 6 l11 -12"/>
            <rect class="czw-art-ink" x="392" y="315" width="84" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="392" y="332" width="58" height="7" rx="3.5"/>
        </g>
        <circle class="czw-art-accent czw-art-pulse" cx="484" cy="72" r="6"/>
        <circle class="czw-art-primary-soft-dot" cx="64" cy="312" r="8"/>

    @elseif($czIllusVariant === 'wordpress')
        {{-- WordPress hosting split: a plain page card becomes a managed
             site card, with a moving link along the path between them. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="48" y="112" width="178" height="184" rx="16"/>
            <path class="czw-art-panel-2" d="M48 142 H226 V128 a16 16 0 0 0 -16 -16 H64 a16 16 0 0 0 -16 16 Z"/>
            <circle class="czw-art-muted-dot" cx="66" cy="130" r="4"/>
            <circle class="czw-art-muted-dot" cx="80" cy="130" r="4"/>
            <rect class="czw-art-muted-soft" x="70" y="164" width="96" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="70" y="184" width="134" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="70" y="202" width="118" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="70" y="228" width="134" height="44" rx="8"/>
            <rect class="czw-art-muted-soft" x="70" y="278" width="72" height="7" rx="3.5"/>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M238 204 H312" stroke-width="4" stroke-linecap="round"/>
        <path class="czw-art-primary" d="M318 204 l-16 -10 v20 z"/>
        <circle class="czw-art-accent czw-art-pulse" cx="276" cy="204" r="6"/>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="332" y="82" width="182" height="236" rx="16"/>
            <path class="czw-art-panel-2" d="M332 118 H514 V102 a16 16 0 0 0 -16 -16 H348 a16 16 0 0 0 -16 16 Z"/>
            <circle class="czw-art-accent" cx="350" cy="102" r="5"/>
            <circle class="czw-art-accent-soft" cx="366" cy="102" r="5"/>
            <circle class="czw-art-accent-soft" cx="382" cy="102" r="5"/>
            <rect class="czw-art-primary-soft" x="350" y="136" width="146" height="68" rx="10"/>
            <path class="czw-art-accent-soft" d="M350 184 q30 -26 56 -6 t42 -2 t48 -4 v22 H350 Z"/>
            <circle class="czw-art-accent czw-art-pulse" cx="468" cy="152" r="10"/>
            <rect class="czw-art-ink" x="350" y="220" width="98" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="350" y="240" width="132" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="350" y="258" width="104" height="7" rx="3.5"/>
            <rect class="czw-art-primary" x="350" y="280" width="70" height="22" rx="11"/>
        </g>
        <g class="czw-art-bob">
            <circle class="czw-art-panel czw-art-outline" cx="335" cy="170" r="28"/>
            <path class="czw-art-stroke-primary" d="M322 162 l6 20 l7 -14 l7 14 l6 -20" stroke-width="4"/>
        </g>
        <g class="czw-art-orbit">
            <circle class="czw-art-accent" cx="264" cy="96" r="6"/>
            <circle class="czw-art-primary-soft-dot" cx="264" cy="112" r="4"/>
        </g>
        <circle class="czw-art-accent czw-art-pulse" cx="150" cy="80" r="7"/>
        <path class="czw-art-line" d="M96 88 h28 M110 74 v28"/>

    @elseif($czIllusVariant === 'migration')
        {{-- Migration scene: source and destination racks with a flowing
             dotted route and a confirmation badge. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="54" y="118" width="132" height="216" rx="16"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="70" y="136" width="100" height="34" rx="7"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="70" y="178" width="100" height="34" rx="7"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="70" y="220" width="100" height="34" rx="7"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="70" y="262" width="100" height="34" rx="7"/>
            <circle class="czw-art-muted-dot" cx="84" cy="153" r="4"/>
            <circle class="czw-art-muted-dot" cx="84" cy="195" r="4"/>
            <circle class="czw-art-accent czw-art-pulse" cx="84" cy="237" r="4"/>
            <circle class="czw-art-muted-dot" cx="84" cy="279" r="4"/>
            <rect class="czw-art-muted-soft" x="96" y="149" width="58" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="96" y="191" width="46" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="96" y="233" width="62" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="96" y="275" width="40" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="372" y="86" width="138" height="248" rx="16"/>
            <rect class="czw-art-primary-soft czw-art-outline" x="388" y="104" width="106" height="36" rx="7"/>
            <rect class="czw-art-primary-soft czw-art-outline" x="388" y="148" width="106" height="36" rx="7"/>
            <rect class="czw-art-primary-soft czw-art-outline" x="388" y="192" width="106" height="36" rx="7"/>
            <rect class="czw-art-primary-soft czw-art-outline" x="388" y="236" width="106" height="36" rx="7"/>
            <rect class="czw-art-primary-soft czw-art-outline" x="388" y="280" width="106" height="36" rx="7"/>
            <circle class="czw-art-accent czw-art-pulse" cx="402" cy="122" r="4"/>
            <circle class="czw-art-accent" cx="402" cy="166" r="4"/>
            <circle class="czw-art-accent" cx="402" cy="210" r="4"/>
            <circle class="czw-art-accent" cx="402" cy="254" r="4"/>
            <circle class="czw-art-accent" cx="402" cy="298" r="4"/>
            <rect class="czw-art-ink" x="416" y="117" width="56" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="416" y="161" width="46" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="416" y="205" width="60" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="416" y="249" width="42" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="416" y="293" width="52" height="7" rx="3.5"/>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M190 226 C236 140 300 296 368 182" stroke-width="4" stroke-linecap="round"/>
        <path class="czw-art-primary" d="M378 166 l-20 6 l14 14 z"/>
        <g class="czw-art-float">
            <circle class="czw-art-accent" cx="282" cy="128" r="26"/>
            <path class="czw-art-check" d="M270 128 l8 9 l16 -17" stroke-width="4"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="204" y="286" width="146" height="56" rx="14"/>
            <circle class="czw-art-primary-soft" cx="230" cy="314" r="14"/>
            <path class="czw-art-stroke-primary" d="M222 314 l6 6 l10 -12" stroke-width="3"/>
            <rect class="czw-art-ink" x="254" y="303" width="76" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="254" y="320" width="52" height="7" rx="3.5"/>
        </g>
        <circle class="czw-art-accent czw-art-pulse" cx="492" cy="86" r="5"/>
        <circle class="czw-art-primary-soft-dot" cx="86" cy="86" r="7"/>

    @elseif($czIllusVariant === 'support')
        {{-- Support desk: headset agent, live chat bubbles and a ticket
             card with pulsing presence rings. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <circle class="czw-art-primary-soft czw-art-pulse" cx="280" cy="164" r="92"/>
        <circle class="czw-art-panel czw-art-outline" cx="280" cy="164" r="106"/>
        <g class="czw-art-float czw-art-float--slow">
            <circle class="czw-art-primary-soft" cx="280" cy="144" r="42"/>
            <circle class="czw-art-primary" cx="280" cy="136" r="28"/>
            <rect class="czw-art-primary" x="256" y="160" width="48" height="20" rx="10"/>
            <path class="czw-art-stroke-primary" d="M312 132 a36 36 0 0 0 -64 0" stroke-width="10"/>
            <rect class="czw-art-primary" x="232" y="130" width="18" height="42" rx="9"/>
            <rect class="czw-art-primary" x="310" y="130" width="18" height="42" rx="9"/>
            <path class="czw-art-stroke-primary" d="M310 172 q-2 26 -28 26" stroke-width="5"/>
            <circle class="czw-art-accent" cx="278" cy="198" r="5"/>
            <path class="czw-art-panel-2" d="M232 216 q48 26 96 0 l0 36 q-48 26 -96 0 z"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="58" y="70" width="152" height="60" rx="18"/>
            <path class="czw-art-panel czw-art-outline" d="M78 130 l-6 20 l22 -16 z"/>
            <circle class="czw-art-accent czw-art-typing" cx="98" cy="100" r="6"/>
            <circle class="czw-art-accent czw-art-typing czw-art-typing--2" cx="122" cy="100" r="6"/>
            <circle class="czw-art-accent czw-art-typing czw-art-typing--3" cx="146" cy="100" r="6"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="364" y="104" width="144" height="78" rx="18"/>
            <path class="czw-art-panel czw-art-outline" d="M484 182 l8 20 l-24 -16 z"/>
            <rect class="czw-art-ink" x="382" y="124" width="96" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="382" y="144" width="76" height="7" rx="3.5"/>
            <rect class="czw-art-primary" x="382" y="160" width="52" height="8" rx="4"/>
        </g>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="88" y="232" width="170" height="104" rx="16"/>
            <rect class="czw-art-primary-soft" x="106" y="250" width="34" height="34" rx="10"/>
            <path class="czw-art-stroke-primary" d="M116 267 l6 6 l10 -12" stroke-width="3"/>
            <rect class="czw-art-ink" x="150" y="252" width="84" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="150" y="270" width="62" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="106" y="300" width="128" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="106" y="316" width="96" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="344" y="246" width="158" height="82" rx="16"/>
            <rect class="czw-art-primary" x="362" y="264" width="58" height="10" rx="5"/>
            <rect class="czw-art-muted-soft" x="362" y="286" width="112" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="362" y="303" width="82" height="8" rx="4"/>
          </g>
        <circle class="czw-art-accent czw-art-pulse" cx="468" cy="72" r="6"/>
        <circle class="czw-art-primary-soft-dot" cx="76" cy="308" r="8"/>

    @elseif($czIllusVariant === 'studio')
        {{-- Agency studio scene: pen nib over fanned brand swatches with
             selection handles and floating geometric marks. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="74" y="86" width="196" height="252" rx="18" transform="rotate(-8 172 212)"/>
            <circle class="czw-art-primary" cx="122" cy="134" r="28" transform="rotate(-8 172 212)"/>
            <rect class="czw-art-ink" x="106" y="182" width="108" height="10" rx="5" transform="rotate(-8 172 212)"/>
            <rect class="czw-art-muted-soft" x="106" y="204" width="82" height="8" rx="4" transform="rotate(-8 172 212)"/>
            <rect class="czw-art-primary-soft" x="104" y="238" width="118" height="62" rx="10" transform="rotate(-8 172 212)"/>
            <path class="czw-art-stroke-accent" d="M124 258 l26 26 M150 258 l-26 26" transform="rotate(-8 172 212)" stroke-width="4"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="286" y="66" width="196" height="252" rx="18" transform="rotate(7 384 192)"/>
            <rect class="czw-art-primary-soft" x="312" y="100" width="144" height="86" rx="10" transform="rotate(7 384 192)"/>
            <circle class="czw-art-accent" cx="350" cy="132" r="18" transform="rotate(7 384 192)"/>
            <path class="czw-art-primary" d="M404 118 l32 54 h-64 z" transform="rotate(7 384 192)"/>
            <rect class="czw-art-ink" x="312" y="210" width="118" height="10" rx="5" transform="rotate(7 384 192)"/>
            <rect class="czw-art-muted-soft" x="312" y="232" width="88" height="8" rx="4" transform="rotate(7 384 192)"/>
            <rect class="czw-art-primary" x="312" y="262" width="74" height="24" rx="12" transform="rotate(7 384 192)"/>
        </g>
        <g class="czw-art-float">
            <circle class="czw-art-panel czw-art-outline" cx="278" cy="204" r="58"/>
            <path class="czw-art-primary" d="M278 150 l30 48 l-30 58 l-30 -58 z"/>
            <circle class="czw-art-panel" cx="278" cy="214" r="9"/>
            <path class="czw-art-stroke-accent" d="M278 150 l0 40" stroke-width="4"/>
            <path class="czw-art-line" d="M236 246 h84" stroke-dasharray="4 5"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="370" y="292" width="142" height="56" rx="14"/>
            <circle class="czw-art-primary" cx="398" cy="320" r="12"/>
            <circle class="czw-art-accent" cx="424" cy="320" r="12"/>
            <circle class="czw-art-primary-soft-dot" cx="450" cy="320" r="12"/>
            <rect class="czw-art-muted-soft" x="468" y="316" width="30" height="8" rx="4"/>
        </g>
        <g class="czw-art-orbit">
            <circle class="czw-art-accent" cx="154" cy="84" r="8"/>
            <path class="czw-art-primary" d="M154 66 l6 12 l-12 0 z"/>
            <rect class="czw-art-primary-soft-dot" x="72" y="314" width="16" height="16" rx="4"/>
            <circle class="czw-art-accent-soft-dot" cx="492" cy="92" r="7"/>
        </g>
        {{-- Selection handles around the central nib. --}}
        <g class="czw-art-line-strong" fill="none" stroke-width="2">
            <rect x="200" y="132" width="156" height="156" rx="18" stroke-dasharray="5 6"/>
            <rect class="czw-art-panel" x="194" y="126" width="12" height="12" rx="3"/>
            <rect class="czw-art-panel" x="350" y="126" width="12" height="12" rx="3"/>
            <rect class="czw-art-panel" x="194" y="282" width="12" height="12" rx="3"/>
            <rect class="czw-art-panel" x="350" y="282" width="12" height="12" rx="3"/>
        </g>
        <path class="czw-art-primary czw-art-bob" d="M460 214 l34 14 l-14 6 l-6 14 z"/>

    @elseif($czIllusVariant === 'cloud-servers')
        {{-- Cloud servers: a cloud above three linked rack cards, traffic
             flowing down dashed routes. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-grid" aria-hidden="true">
            <path d="M18 118 H542 M18 218 H542 M18 318 H542 M138 18 V382 M278 18 V382 M418 18 V382"/>
        </g>
        <g class="czw-art-float czw-art-float--slow">
            <path class="czw-art-panel czw-art-outline" d="M96 160 a30 30 0 0 1 12 -58 a38 38 0 0 1 72 6 a26 26 0 0 1 4 52 z"/>
            <path class="czw-art-line" d="M136 128 q8 -16 24 -14"/>
            <rect class="czw-art-primary" x="126" y="136" width="44" height="8" rx="4"/>
            <circle class="czw-art-accent czw-art-pulse" cx="190" cy="130" r="6"/>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M118 176 C126 200 128 208 132 224" stroke-width="3" stroke-linecap="round"/>
        <path class="czw-art-line-strong czw-art-dash" d="M152 176 C204 208 246 214 272 226" stroke-width="3" stroke-linecap="round"/>
        <path class="czw-art-line-strong czw-art-dash" d="M178 176 C280 210 380 216 428 228" stroke-width="3" stroke-linecap="round"/>
        <path class="czw-art-primary" d="M126 232 l12 -4 v10 z"/>
        <path class="czw-art-primary" d="M266 232 l12 -4 v10 z"/>
        <path class="czw-art-primary" d="M422 234 l12 -4 v10 z"/>
        <g class="czw-art-float">
            <rect class="czw-art-panel czw-art-outline" x="64" y="240" width="150" height="98" rx="14"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="80" y="256" width="118" height="20" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="80" y="282" width="118" height="20" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="80" y="308" width="118" height="20" rx="6"/>
            <circle class="czw-art-accent czw-art-pulse" cx="94" cy="266" r="4"/>
            <circle class="czw-art-muted-dot" cx="94" cy="292" r="4"/>
            <circle class="czw-art-muted-dot" cx="94" cy="318" r="4"/>
            <rect class="czw-art-muted-soft" x="108" y="262" width="70" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="108" y="288" width="58" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="108" y="314" width="66" height="8" rx="4"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="205" y="240" width="150" height="98" rx="14"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="221" y="256" width="118" height="20" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="221" y="282" width="118" height="20" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="221" y="308" width="118" height="20" rx="6"/>
            <circle class="czw-art-muted-dot" cx="235" cy="266" r="4"/>
            <circle class="czw-art-accent" cx="235" cy="292" r="4"/>
            <circle class="czw-art-accent czw-art-pulse" cx="235" cy="318" r="4"/>
            <rect class="czw-art-muted-soft" x="249" y="262" width="62" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="249" y="288" width="70" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="249" y="314" width="54" height="8" rx="4"/>
        </g>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="346" y="240" width="150" height="98" rx="14"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="362" y="256" width="118" height="20" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="362" y="282" width="118" height="20" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="362" y="308" width="118" height="20" rx="6"/>
            <circle class="czw-art-accent czw-art-pulse" cx="376" cy="266" r="4"/>
            <circle class="czw-art-accent" cx="376" cy="292" r="4"/>
            <circle class="czw-art-muted-dot" cx="376" cy="318" r="4"/>
            <rect class="czw-art-muted-soft" x="390" y="262" width="66" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="390" y="288" width="52" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="390" y="314" width="68" height="8" rx="4"/>
        </g>
        <circle class="czw-art-accent czw-art-pulse" cx="486" cy="94" r="6"/>
        <circle class="czw-art-primary-soft-dot" cx="70" cy="120" r="7"/>
        <circle class="czw-art-accent-soft-dot" cx="320" cy="80" r="5"/>

    @elseif($czIllusVariant === 'vps-rack')
        {{-- VPS rack: one tall chassis of units with LEDs, a patch panel
             wired in and a usage card floating beside it. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="196" y="66" width="148" height="276" rx="14"/>
            <path class="czw-art-panel-2" d="M196 106 H344 V84 a18 18 0 0 0 -18 -18 H214 a18 18 0 0 0 -18 18 Z"/>
            <circle class="czw-art-accent" cx="216" cy="90" r="5"/>
            <circle class="czw-art-accent-soft" cx="232" cy="90" r="5"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="212" y="122" width="116" height="28" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="212" y="156" width="116" height="28" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="212" y="190" width="116" height="28" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="212" y="224" width="116" height="28" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="212" y="258" width="116" height="28" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="212" y="292" width="116" height="28" rx="6"/>
            <circle class="czw-art-accent czw-art-pulse" cx="228" cy="136" r="4"/>
            <circle class="czw-art-muted-dot" cx="228" cy="170" r="4"/>
            <circle class="czw-art-accent" cx="228" cy="204" r="4"/>
            <circle class="czw-art-muted-dot" cx="228" cy="238" r="4"/>
            <circle class="czw-art-accent czw-art-pulse" cx="228" cy="272" r="4"/>
            <circle class="czw-art-muted-dot" cx="228" cy="306" r="4"/>
            <rect class="czw-art-muted-soft" x="242" y="132" width="64" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="242" y="166" width="52" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="242" y="200" width="70" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="242" y="234" width="46" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="242" y="268" width="60" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="242" y="302" width="56" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="392" y="120" width="112" height="168" rx="14"/>
            <rect class="czw-art-muted-soft" x="410" y="140" width="76" height="7" rx="3.5"/>
            <g class="czw-art-line" stroke-width="2">
                <rect x="406" y="158" width="18" height="14" rx="3"/>
                <rect x="430" y="158" width="18" height="14" rx="3"/>
                <rect x="454" y="158" width="18" height="14" rx="3"/>
                <rect x="406" y="180" width="18" height="14" rx="3"/>
                <rect x="430" y="180" width="18" height="14" rx="3"/>
                <rect x="454" y="180" width="18" height="14" rx="3"/>
            </g>
            <circle class="czw-art-accent czw-art-pulse" cx="415" cy="165" r="3"/>
            <circle class="czw-art-accent" cx="439" cy="165" r="3"/>
            <circle class="czw-art-muted-dot" cx="463" cy="165" r="3"/>
            <circle class="czw-art-accent" cx="415" cy="187" r="3"/>
            <circle class="czw-art-muted-dot" cx="439" cy="187" r="3"/>
            <circle class="czw-art-accent czw-art-pulse" cx="463" cy="187" r="3"/>
            <path class="czw-art-line-strong czw-art-dash" d="M448 288 V258" stroke-width="3" stroke-linecap="round"/>
            <rect class="czw-art-primary" x="436" y="210" width="24" height="10" rx="5"/>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M388 204 C370 204 356 204 348 204" stroke-width="3" stroke-linecap="round"/>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="60" y="150" width="112" height="132" rx="14"/>
            <rect class="czw-art-muted-soft" x="78" y="170" width="66" height="8" rx="4"/>
            <g class="czw-art-bars">
                <rect class="czw-art-primary" x="82" y="228" width="12" height="34" rx="4"/>
                <rect class="czw-art-accent" x="102" y="208" width="12" height="54" rx="4"/>
                <rect class="czw-art-primary" x="122" y="220" width="12" height="42" rx="4"/>
                <rect class="czw-art-accent" x="142" y="200" width="12" height="62" rx="4"/>
            </g>
            <rect class="czw-art-muted-soft" x="78" y="192" width="76" height="6" rx="3"/>
        </g>
        <circle class="czw-art-accent czw-art-pulse" cx="500" cy="72" r="6"/>
        <circle class="czw-art-primary-soft-dot" cx="70" cy="330" r="8"/>

    @elseif($czIllusVariant === 'ssl-shield')
        {{-- SSL: a big padlock shield over a certificate card with a
             verified ribbon, plus issue/renew chips. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="58" y="112" width="168" height="180" rx="14"/>
            <rect class="czw-art-primary-soft" x="76" y="134" width="64" height="64" rx="12"/>
            <path class="czw-art-stroke-primary" d="M92 168 l7 7 l13 -14" stroke-width="4"/>
            <rect class="czw-art-ink" x="76" y="216" width="112" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="76" y="238" width="88" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="76" y="256" width="102" height="7" rx="3.5"/>
            <circle class="czw-art-accent czw-art-pulse" cx="204" cy="258" r="14"/>
            <path class="czw-art-check" d="M197 258 l5 6 l10 -12" stroke-width="4"/>
        </g>
        <g class="czw-art-float">
            <path class="czw-art-panel czw-art-outline" d="M292 74 L400 114 V216 C400 280 354 318 292 336 C230 318 184 280 184 216 V114 Z"/>
            <path class="czw-art-panel-2" d="M292 96 L382 128 V216 C382 268 344 300 292 316 C240 300 202 268 202 216 V128 Z"/>
            <rect class="czw-art-panel czw-art-outline" x="256" y="160" width="72" height="58" rx="10"/>
            <path class="czw-art-line-strong" d="M268 160 v-14 a24 24 0 0 1 48 0 v14" stroke-width="6"/>
            <circle class="czw-art-primary" cx="292" cy="186" r="7"/>
            <path class="czw-art-line" d="M292 193 v12"/>
            <path class="czw-art-check" d="M238 246 l24 26 l56 -56" stroke-width="7"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="424" y="96" width="92" height="58" rx="12"/>
            <rect class="czw-art-primary" x="440" y="112" width="34" height="10" rx="5"/>
            <rect class="czw-art-muted-soft" x="440" y="130" width="52" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="428" y="266" width="92" height="58" rx="12"/>
            <circle class="czw-art-accent" cx="448" cy="292" r="10"/>
            <path class="czw-art-check" d="M443 292 l4 5 l8 -10" stroke-width="3"/>
            <rect class="czw-art-muted-soft" x="466" y="284" width="42" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="466" y="298" width="34" height="6" rx="3"/>
        </g>
        <circle class="czw-art-accent czw-art-pulse" cx="500" cy="200" r="5"/>
        <circle class="czw-art-primary-soft-dot" cx="66" cy="80" r="7"/>

    @elseif($czIllusVariant === 'domain-globe')
        {{-- Domain search: a wireframe globe with an orbiting result and a
             live search card with extension chips. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <circle class="czw-art-panel czw-art-outline" cx="212" cy="168" r="98"/>
            <ellipse class="czw-art-line" cx="212" cy="168" rx="98" ry="40"/>
            <ellipse class="czw-art-line" cx="212" cy="168" rx="44" ry="98"/>
            <path class="czw-art-line" d="M118 128 H306 M118 208 H306"/>
            <circle class="czw-art-primary-soft" cx="244" cy="142" r="26"/>
            <circle class="czw-art-primary-soft-dot" cx="176" cy="196" r="14"/>
            <circle class="czw-art-accent czw-art-pulse" cx="188" cy="118" r="8"/>
        </g>
        <g class="czw-art-orbit">
            <ellipse class="czw-art-line" cx="212" cy="168" rx="132" ry="52" stroke-dasharray="7 8"/>
            <circle class="czw-art-accent" cx="344" cy="168" r="7"/>
            <circle class="czw-art-primary-soft-dot" cx="344" cy="190" r="4"/>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M332 196 C368 220 388 236 402 252" stroke-width="3" stroke-linecap="round"/>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="308" y="252" width="196" height="76" rx="14"/>
            <circle class="czw-art-accent" cx="336" cy="290" r="12"/>
            <path class="czw-art-stroke-accent" d="M345 299 l14 14" stroke-width="4"/>
            <rect class="czw-art-muted-soft" x="362" y="272" width="118" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="362" y="292" width="86" height="8" rx="4"/>
            <rect class="czw-art-primary" x="362" y="308" width="60" height="12" rx="6"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="330" y="96" width="70" height="34" rx="10"/>
            <rect class="czw-art-primary" x="344" y="108" width="42" height="9" rx="4.5"/>
            <rect class="czw-art-panel czw-art-outline" x="410" y="112" width="70" height="34" rx="10"/>
            <rect class="czw-art-accent" x="424" y="124" width="42" height="9" rx="4.5"/>
            <rect class="czw-art-panel czw-art-outline" x="452" y="160" width="66" height="34" rx="10"/>
            <rect class="czw-art-primary-soft" x="464" y="172" width="42" height="9" rx="4.5"/>
        </g>
        <circle class="czw-art-accent czw-art-pulse" cx="66" cy="300" r="7"/>
        <circle class="czw-art-primary-soft-dot" cx="100" cy="70" r="6"/>

    @elseif($czIllusVariant === 'database')
        {{-- Database: three stacked cylinders with a key/query card and a
             running-jobs bar chart. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <path class="czw-art-panel czw-art-outline" d="M126 128 a88 20 0 0 1 176 0 V168 a88 20 0 0 1 -176 0 Z"/>
            <ellipse class="czw-art-primary-soft czw-art-outline" cx="214" cy="128" rx="88" ry="20"/>
            <path class="czw-art-panel czw-art-outline" d="M126 176 V216 a88 20 0 0 0 176 0 V176"/>
            <path class="czw-art-panel czw-art-outline" d="M126 224 V264 a88 20 0 0 0 176 0 V224"/>
            <ellipse class="czw-art-panel czw-art-outline" cx="214" cy="284" rx="88" ry="20"/>
            <circle class="czw-art-accent czw-art-pulse" cx="150" cy="136" r="5"/>
            <path class="czw-art-line" d="M150 168 v14 M278 168 v14 M150 216 v14 M278 216 v14"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="352" y="96" width="152" height="150" rx="14"/>
            <rect class="czw-art-muted-soft" x="370" y="118" width="96" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="370" y="140" width="116" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="370" y="162" width="76" height="8" rx="4"/>
            <circle class="czw-art-accent" cx="382" cy="206" r="10"/>
            <path class="czw-art-line" d="M382 216 v16"/>
            <rect class="czw-art-primary" x="400" y="216" width="40" height="12" rx="6"/>
            <circle class="czw-art-accent czw-art-pulse" cx="470" cy="140" r="6"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="356" y="266" width="148" height="74" rx="14"/>
            <rect class="czw-art-muted-soft" x="374" y="284" width="70" height="8" rx="4"/>
            <g class="czw-art-bars">
                <rect class="czw-art-primary" x="378" y="316" width="12" height="14" rx="4"/>
                <rect class="czw-art-accent" x="398" y="306" width="12" height="24" rx="4"/>
                <rect class="czw-art-primary" x="418" y="312" width="12" height="18" rx="4"/>
                <rect class="czw-art-accent" x="438" y="300" width="12" height="30" rx="4"/>
                <rect class="czw-art-primary" x="458" y="310" width="12" height="20" rx="4"/>
            </g>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M306 168 C330 172 338 176 350 180" stroke-width="3" stroke-linecap="round"/>
        <circle class="czw-art-primary-soft-dot" cx="88" cy="330" r="8"/>
        <circle class="czw-art-accent-soft-dot" cx="500" cy="70" r="6"/>

    @elseif($czIllusVariant === 'security-scan')
        {{-- Security scan: a radar sweep over ringed scope with flagged
             results and a clean bill card. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <circle class="czw-art-panel czw-art-outline" cx="212" cy="188" r="112"/>
            <circle class="czw-art-line" cx="212" cy="188" r="78"/>
            <circle class="czw-art-line" cx="212" cy="188" r="44"/>
            <path class="czw-art-line" d="M100 188 H324 M212 76 V300"/>
            <path class="czw-art-primary-soft" d="M212 188 L212 76 A112 112 0 0 1 308 122 Z" opacity="0.9"/>
            <circle class="czw-art-accent czw-art-pulse" cx="258" cy="128" r="7"/>
            <circle class="czw-art-accent" cx="160" cy="240" r="5"/>
            <circle class="czw-art-primary-soft-dot" cx="276" cy="236" r="6"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="368" y="76" width="140" height="140" rx="14"/>
            <rect class="czw-art-muted-soft" x="386" y="96" width="76" height="8" rx="4"/>
            <circle class="czw-art-accent" cx="392" cy="126" r="6"/>
            <rect class="czw-art-muted-soft" x="406" y="120" width="72" height="8" rx="4"/>
            <circle class="czw-art-accent czw-art-pulse" cx="392" cy="152" r="6"/>
            <rect class="czw-art-muted-soft" x="406" y="146" width="60" height="8" rx="4"/>
            <circle class="czw-art-muted-dot" cx="392" cy="178" r="6"/>
            <rect class="czw-art-muted-soft" x="406" y="172" width="80" height="8" rx="4"/>
            <rect class="czw-art-primary" x="386" y="192" width="56" height="10" rx="5"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="376" y="244" width="128" height="76" rx="14"/>
            <circle class="czw-art-accent" cx="404" cy="282" r="16"/>
            <path class="czw-art-check" d="M395 282 l6 8 l12 -16" stroke-width="4"/>
            <rect class="czw-art-ink" x="428" y="266" width="58" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="428" y="286" width="48" height="7" rx="3.5"/>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M326 188 C344 188 352 188 364 188" stroke-width="3" stroke-linecap="round"/>
        <circle class="czw-art-accent-soft-dot" cx="80" cy="86" r="7"/>
        <circle class="czw-art-primary-soft-dot" cx="90" cy="316" r="8"/>

    @elseif($czIllusVariant === 'cdn')
        {{-- CDN: a hub ringed by edge nodes, request beams in and content
             beams out. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <circle class="czw-art-line" cx="280" cy="182" r="118" stroke-dasharray="6 7" opacity="0.8"/>
        <circle class="czw-art-line" cx="280" cy="182" r="76" stroke-dasharray="4 6" opacity="0.6"/>
        <g class="czw-art-float">
            <circle class="czw-art-panel czw-art-outline" cx="280" cy="182" r="52"/>
            <circle class="czw-art-primary-soft" cx="280" cy="182" r="30"/>
            <circle class="czw-art-accent czw-art-pulse" cx="280" cy="182" r="10"/>
            <path class="czw-art-line" d="M280 134 v-8 M280 230 v8 M232 182 h-8 M328 182 h8"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="244" y="64" width="72" height="34" rx="10"/>
            <circle class="czw-art-accent" cx="262" cy="81" r="4"/>
            <rect class="czw-art-muted-soft" x="274" y="77" width="30" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="244" y="266" width="72" height="34" rx="10"/>
            <circle class="czw-art-accent" cx="262" cy="283" r="4"/>
            <rect class="czw-art-muted-soft" x="274" y="279" width="30" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="424" y="122" width="80" height="34" rx="10"/>
            <circle class="czw-art-accent" cx="442" cy="139" r="4"/>
            <rect class="czw-art-muted-soft" x="454" y="135" width="38" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="424" y="216" width="80" height="34" rx="10"/>
            <circle class="czw-art-accent" cx="442" cy="233" r="4"/>
            <rect class="czw-art-muted-soft" x="454" y="229" width="38" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="56" y="122" width="80" height="34" rx="10"/>
            <circle class="czw-art-accent" cx="74" cy="139" r="4"/>
            <rect class="czw-art-muted-soft" x="86" y="135" width="38" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="56" y="216" width="80" height="34" rx="10"/>
            <circle class="czw-art-accent" cx="74" cy="233" r="4"/>
            <rect class="czw-art-muted-soft" x="86" y="229" width="38" height="7" rx="3.5"/>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M318 158 L420 140" stroke-width="3" stroke-linecap="round"/>
        <path class="czw-art-line-strong czw-art-dash" d="M318 206 L420 232" stroke-width="3" stroke-linecap="round"/>
        <path class="czw-art-line-strong czw-art-dash" d="M242 158 L140 140" stroke-width="3" stroke-linecap="round"/>
        <path class="czw-art-line-strong czw-art-dash" d="M242 206 L140 232" stroke-width="3" stroke-linecap="round"/>
        <path class="czw-art-line-strong czw-art-dash" d="M276 210 V262" stroke-width="3" stroke-linecap="round"/>
        <path class="czw-art-line-strong czw-art-dash" d="M284 154 V102" stroke-width="3" stroke-linecap="round"/>
        <circle class="czw-art-primary-soft-dot" cx="64" cy="322" r="8"/>
        <circle class="czw-art-accent-soft-dot" cx="500" cy="298" r="6"/>

    @elseif($czIllusVariant === 'backup')
        {{-- Backup: a snapshot cabinet with a circular refresh over it and
             restore points marching along a timeline. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="76" y="128" width="180" height="196" rx="16"/>
            <path class="czw-art-panel-2" d="M76 170 H256 V146 a18 18 0 0 0 -18 -18 H94 a18 18 0 0 0 -18 18 Z"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="94" y="192" width="144" height="34" rx="8"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="94" y="236" width="144" height="34" rx="8"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="94" y="280" width="144" height="34" rx="8"/>
            <circle class="czw-art-accent czw-art-pulse" cx="110" cy="209" r="5"/>
            <circle class="czw-art-muted-dot" cx="110" cy="253" r="5"/>
            <circle class="czw-art-muted-dot" cx="110" cy="297" r="5"/>
            <rect class="czw-art-muted-soft" x="126" y="205" width="76" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="126" y="249" width="60" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="126" y="293" width="70" height="8" rx="4"/>
        </g>
        <g class="czw-art-float">
            <circle class="czw-art-panel czw-art-outline" cx="256" cy="110" r="46"/>
            <path class="czw-art-stroke-accent" d="M238 98 a22 22 0 0 1 40 6" stroke-width="5"/>
            <path class="czw-art-accent" d="M284 92 l6 16 l-17 -2 z"/>
            <path class="czw-art-stroke-primary" d="M274 124 a22 22 0 0 1 -40 -6" stroke-width="5"/>
            <path class="czw-art-primary" d="M228 128 l-6 -16 l17 2 z"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="300" y="92" width="212" height="66" rx="14"/>
            <rect class="czw-art-primary" x="318" y="110" width="44" height="10" rx="5"/>
            <rect class="czw-art-muted-soft" x="374" y="110" width="108" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="318" y="132" width="160" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="300" y="178" width="212" height="66" rx="14"/>
            <rect class="czw-art-primary-soft" x="318" y="196" width="44" height="10" rx="5"/>
            <rect class="czw-art-muted-soft" x="374" y="196" width="96" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="318" y="218" width="140" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="300" y="264" width="212" height="66" rx="14"/>
            <rect class="czw-art-accent-soft" x="318" y="282" width="44" height="10" rx="5"/>
            <rect class="czw-art-muted-soft" x="374" y="282" width="88" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="318" y="304" width="120" height="7" rx="3.5"/>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M262 226 C280 226 286 226 296 226" stroke-width="3" stroke-linecap="round"/>
        <circle class="czw-art-accent czw-art-pulse" cx="500" cy="348" r="5"/>
        <circle class="czw-art-primary-soft-dot" cx="60" cy="88" r="7"/>

    @elseif($czIllusVariant === 'monitoring')
        {{-- Monitoring: a metrics board with a heartbeat trace, an alert
             badge and a healthy-resources card. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="64" y="84" width="312" height="222" rx="16"/>
            <path class="czw-art-panel-2" d="M64 124 H376 V102 a18 18 0 0 0 -18 -18 H82 a18 18 0 0 0 -18 18 Z"/>
            <circle class="czw-art-accent" cx="88" cy="108" r="5"/>
            <circle class="czw-art-accent-soft" cx="104" cy="108" r="5"/>
            <circle class="czw-art-accent-soft" cx="120" cy="108" r="5"/>
            <g class="czw-art-grid" aria-hidden="true">
                <path d="M84 160 H356 M84 200 H356 M84 240 H356"/>
            </g>
            <path class="czw-art-stroke-primary" d="M84 244 h48 l14 -30 l16 52 l14 -38 l12 22 h44 l16 -44 l18 62 l14 -50 h70" stroke-width="5"/>
            <circle class="czw-art-accent czw-art-pulse" cx="352" cy="212" r="8"/>
            <rect class="czw-art-muted-soft" x="84" y="276" width="90" height="8" rx="4"/>
        </g>
        <g class="czw-art-bob">
            <circle class="czw-art-accent" cx="404" cy="102" r="26"/>
            <rect class="czw-art-panel" x="400" y="86" width="8" height="22" rx="4"/>
            <circle class="czw-art-panel" cx="404" cy="116" r="3"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="396" y="140" width="120" height="166" rx="14"/>
            <rect class="czw-art-muted-soft" x="414" y="160" width="66" height="8" rx="4"/>
            <path class="czw-art-line" d="M414 196 a34 34 0 0 1 68 0" stroke-width="3"/>
            <path class="czw-art-stroke-accent" d="M448 196 v-24" stroke-width="4"/>
            <circle class="czw-art-accent" cx="448" cy="196" r="4"/>
            <rect class="czw-art-muted-soft" x="414" y="222" width="84" height="7" rx="3.5"/>
            <rect class="czw-art-primary" x="414" y="242" width="52" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="414" y="264" width="70" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="414" y="282" width="58" height="7" rx="3.5"/>
        </g>
        <circle class="czw-art-primary-soft-dot" cx="80" cy="340" r="8"/>
        <circle class="czw-art-accent-soft-dot" cx="500" cy="60" r="6"/>

    @elseif($czIllusVariant === 'team')
        {{-- Team: three agent cards around a shared line, presence dots and
             a handover ticket. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <path class="czw-art-line-strong czw-art-dash" d="M139 226 C220 262 340 262 421 226" stroke-width="3" stroke-linecap="round"/>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="74" y="96" width="130" height="150" rx="16"/>
            <circle class="czw-art-primary-soft" cx="139" cy="140" r="24"/>
            <circle class="czw-art-primary" cx="139" cy="134" r="15"/>
            <path class="czw-art-primary" d="M121 158 a18 14 0 0 1 36 0 Z"/>
            <rect class="czw-art-ink" x="98" y="186" width="70" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="98" y="206" width="82" height="7" rx="3.5"/>
            <circle class="czw-art-accent czw-art-pulse" cx="186" cy="112" r="6"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="205" y="82" width="130" height="150" rx="16"/>
            <circle class="czw-art-primary-soft" cx="270" cy="126" r="24"/>
            <circle class="czw-art-primary" cx="270" cy="120" r="15"/>
            <path class="czw-art-primary" d="M252 144 a18 14 0 0 1 36 0 Z"/>
            <rect class="czw-art-ink" x="229" y="172" width="70" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="229" y="192" width="76" height="7" rx="3.5"/>
            <circle class="czw-art-accent czw-art-pulse" cx="317" cy="98" r="6"/>
        </g>
        <g class="czw-art-float">
            <rect class="czw-art-panel czw-art-outline" x="336" y="96" width="130" height="150" rx="16"/>
            <circle class="czw-art-primary-soft" cx="401" cy="140" r="24"/>
            <circle class="czw-art-primary" cx="401" cy="134" r="15"/>
            <path class="czw-art-primary" d="M383 158 a18 14 0 0 1 36 0 Z"/>
            <rect class="czw-art-ink" x="360" y="186" width="70" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="360" y="206" width="82" height="7" rx="3.5"/>
            <circle class="czw-art-accent czw-art-pulse" cx="448" cy="112" r="6"/>
        </g>
        <g class="czw-art-bob">
            <rect class="czw-art-panel czw-art-outline" x="168" y="286" width="204" height="62" rx="14"/>
            <circle class="czw-art-accent czw-art-typing" cx="196" cy="318" r="6"/>
            <circle class="czw-art-accent czw-art-typing czw-art-typing--2" cx="218" cy="318" r="6"/>
            <circle class="czw-art-accent czw-art-typing czw-art-typing--3" cx="240" cy="318" r="6"/>
            <rect class="czw-art-ink" x="262" y="304" width="84" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="262" y="322" width="60" height="7" rx="3.5"/>
        </g>
        <circle class="czw-art-primary-soft-dot" cx="64" cy="300" r="8"/>
        <circle class="czw-art-accent-soft-dot" cx="496" cy="76" r="6"/>

    @elseif($czIllusVariant === 'rocket')
        {{-- Rocket: a launch ascending past clouds with a pulsing flame and
             speed dashes. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-drift" opacity="0.9">
            <path class="czw-art-line" d="M96 132 h34 M120 116 v32"/>
            <circle class="czw-art-accent czw-art-pulse" cx="470" cy="96" r="7"/>
            <circle class="czw-art-primary-soft-dot" cx="494" cy="180" r="6"/>
            <circle class="czw-art-accent-soft-dot" cx="86" cy="240" r="5"/>
        </g>
        <g class="czw-art-float" transform="rotate(-12 280 190)">
            <path class="czw-art-panel czw-art-outline" d="M280 74 C314 112 324 178 314 244 H246 C236 178 246 112 280 74 Z"/>
            <circle class="czw-art-primary-soft czw-art-outline" cx="280" cy="166" r="20"/>
            <circle class="czw-art-accent czw-art-pulse" cx="280" cy="166" r="8"/>
            <path class="czw-art-panel-2 czw-art-outline" d="M250 216 L216 268 L252 252 Z"/>
            <path class="czw-art-panel-2 czw-art-outline" d="M310 216 L344 268 L308 252 Z"/>
            <path class="czw-art-panel-2" d="M250 244 h60 v16 a30 10 0 0 1 -60 0 Z"/>
            <path class="czw-art-accent czw-art-pulse" d="M258 266 C258 300 280 318 280 318 C280 318 302 300 302 266 Z"/>
            <path class="czw-art-primary" d="M270 266 C270 286 280 296 280 296 C280 296 290 286 290 266 Z"/>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M180 300 C220 262 232 246 246 230" stroke-width="4" stroke-linecap="round"/>
        <path class="czw-art-line-strong czw-art-dash" d="M392 306 C352 270 336 252 322 234" stroke-width="4" stroke-linecap="round"/>
        <g class="czw-art-bob">
            <path class="czw-art-panel-2" d="M96 330 a22 22 0 0 1 22 -20 a28 28 0 0 1 54 -2 a18 18 0 0 1 22 22 z"/>
            <path class="czw-art-panel-2" d="M400 344 a20 20 0 0 1 20 -18 a26 26 0 0 1 50 -2 a16 16 0 0 1 20 20 z"/>
        </g>
        <circle class="czw-art-accent czw-art-pulse" cx="120" cy="70" r="6"/>
        <circle class="czw-art-primary-soft-dot" cx="500" cy="330" r="7"/>

    @elseif($czIllusVariant === 'mail')
        {{-- Mail: an open envelope sending letters along a dashed route to
             the inbox server. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <rect class="czw-art-panel czw-art-outline" x="118" y="88" width="140" height="92" rx="10"/>
            <rect class="czw-art-muted-soft" x="136" y="108" width="86" height="8" rx="4"/>
            <rect class="czw-art-muted-soft" x="136" y="128" width="104" height="8" rx="4"/>
            <rect class="czw-art-primary" x="136" y="150" width="56" height="10" rx="5"/>
            <circle class="czw-art-accent czw-art-pulse" cx="236" cy="104" r="6"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="96" y="176" width="204" height="140" rx="14"/>
            <path class="czw-art-panel-2" d="M96 196 L198 262 L300 196"/>
            <path class="czw-art-line" d="M96 306 L182 240 M300 306 L214 240"/>
            <circle class="czw-art-accent czw-art-pulse" cx="292" cy="192" r="5"/>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M312 246 C348 246 356 246 366 246" stroke-width="4" stroke-linecap="round"/>
        <path class="czw-art-primary" d="M372 246 l-16 -9 v18 z"/>
        <g class="czw-art-float">
            <rect class="czw-art-panel czw-art-outline" x="384" y="150" width="128" height="196" rx="14"/>
            <path class="czw-art-panel-2" d="M384 190 H512 V168 a18 18 0 0 0 -18 -18 H402 a18 18 0 0 0 -18 18 Z"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="400" y="208" width="96" height="30" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="400" y="246" width="96" height="30" rx="6"/>
            <rect class="czw-art-panel-2 czw-art-outline" x="400" y="284" width="96" height="30" rx="6"/>
            <circle class="czw-art-accent" cx="416" cy="223" r="4"/>
            <circle class="czw-art-accent" cx="416" cy="261" r="4"/>
            <circle class="czw-art-accent czw-art-pulse" cx="416" cy="299" r="4"/>
            <rect class="czw-art-muted-soft" x="430" y="219" width="52" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="430" y="257" width="44" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="430" y="295" width="58" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-bob">
            <circle class="czw-art-panel czw-art-outline" cx="140" cy="340" r="20"/>
            <path class="czw-art-line" d="M126 336 l10 10 l18 -20"/>
        </g>
        <circle class="czw-art-accent-soft-dot" cx="76" cy="76" r="7"/>
        <circle class="czw-art-primary-soft-dot" cx="500" cy="96" r="6"/>

    @elseif($czIllusVariant === 'checkout')
        {{-- Checkout: a cart rolling a card into a locked payment panel
             with a receipt tick. --}}
        <rect class="czw-art-bg" x="18" y="18" width="524" height="364" rx="30"/>
        <g class="czw-art-float czw-art-float--slow">
            <path class="czw-art-stroke-primary" d="M84 132 h30 l12 12" stroke-width="5" stroke-linecap="round"/>
            <path class="czw-art-panel czw-art-outline" d="M112 144 L136 214 H286 L308 152 H126" />
            <path class="czw-art-primary-soft" d="M140 160 H290 L274 198 H156 Z"/>
            <circle class="czw-art-panel czw-art-outline" cx="168" cy="240" r="14"/>
            <circle class="czw-art-accent czw-art-pulse" cx="168" cy="240" r="5"/>
            <circle class="czw-art-panel czw-art-outline" cx="256" cy="240" r="14"/>
            <circle class="czw-art-accent czw-art-pulse" cx="256" cy="240" r="5"/>
        </g>
        <path class="czw-art-line-strong czw-art-dash" d="M316 196 C344 196 352 196 362 196" stroke-width="4" stroke-linecap="round"/>
        <g class="czw-art-float">
            <rect class="czw-art-panel czw-art-outline" x="374" y="128" width="140" height="94" rx="14"/>
            <rect class="czw-art-primary" x="374" y="144" width="140" height="18"/>
            <rect class="czw-art-accent" x="392" y="176" width="34" height="24" rx="5"/>
            <path class="czw-art-line" d="M392 188 h34"/>
            <rect class="czw-art-muted-soft" x="438" y="180" width="58" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="438" y="196" width="44" height="7" rx="3.5"/>
        </g>
        <g class="czw-art-bob">
            <circle class="czw-art-panel czw-art-outline" cx="500" cy="140" r="24"/>
            <path class="czw-art-line-strong" d="M490 140 v-8 a10 10 0 0 1 20 0 v8" stroke-width="4"/>
            <circle class="czw-art-accent" cx="500" cy="144" r="4"/>
            <path class="czw-art-line" d="M500 147 v8"/>
        </g>
        <g class="czw-art-float czw-art-float--delay">
            <rect class="czw-art-panel czw-art-outline" x="384" y="248" width="120" height="98" rx="14"/>
            <rect class="czw-art-ink" x="402" y="268" width="70" height="9" rx="4.5"/>
            <rect class="czw-art-muted-soft" x="402" y="288" width="84" height="7" rx="3.5"/>
            <rect class="czw-art-muted-soft" x="402" y="304" width="62" height="7" rx="3.5"/>
            <rect class="czw-art-primary" x="402" y="322" width="48" height="12" rx="6"/>
        </g>
        <g class="czw-art-bob">
            <circle class="czw-art-accent" cx="322" cy="290" r="18"/>
            <path class="czw-art-check" d="M313 290 l6 8 l12 -16" stroke-width="4"/>
        </g>
        <circle class="czw-art-primary-soft-dot" cx="70" cy="330" r="8"/>
        <circle class="czw-art-accent-soft-dot" cx="512" cy="86" r="6"/>
    @endif
</svg>
