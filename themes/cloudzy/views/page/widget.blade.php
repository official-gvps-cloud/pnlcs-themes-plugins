@php
    $type = $widget['type'] ?? '';
    $p = $widget['props'] ?? [];
    $align = $p['align'] ?? 'left';
    $alignStyle = 'text-align:'.$align.';';
    $czEdit = !empty($czEdit);
@endphp

@if($type === 'heading')
    @php $level = in_array((string) ($p['level'] ?? '2'), ['1', '2', '3'], true) ? (string) $p['level'] : '2'; @endphp
    @if($level === '1')
        <h1 class="czw-page-heading" style="{{ $alignStyle }}" @if($czEdit) data-cz-edit="text" contenteditable="true" spellcheck="false" @endif>{{ $p['text'] ?? '' }}</h1>
    @elseif($level === '3')
        <h3 class="czw-page-heading" style="{{ $alignStyle }}" @if($czEdit) data-cz-edit="text" contenteditable="true" spellcheck="false" @endif>{{ $p['text'] ?? '' }}</h3>
    @else
        <h2 class="czw-page-heading" style="{{ $alignStyle }}" @if($czEdit) data-cz-edit="text" contenteditable="true" spellcheck="false" @endif>{{ $p['text'] ?? '' }}</h2>
    @endif

@elseif($type === 'text')
    <p class="czw-page-text" style="{{ $alignStyle }}" @if($czEdit) data-cz-edit="text" contenteditable="true" spellcheck="false" @endif>{{ $p['text'] ?? '' }}</p>

@elseif($type === 'button')
    @php
        $style = $p['style'] ?? 'primary';
        $btnClass = match ($style) {
            'secondary' => 'czw-btn czw-btn--secondary',
            'ghost' => 'czw-btn czw-btn--ghost',
            default => 'czw-btn',
        };
    @endphp
    <div class="czw-page-btn-wrap" style="{{ $alignStyle }}">
        <a class="{{ $btnClass }}" href="{{ $p['url'] ?? '#' }}" @if($czEdit) data-cz-edit="label" @endif>{{ $p['label'] ?? 'Learn more' }}</a>
    </div>

@elseif($type === 'image')
    @php
        $src = (string) ($p['src'] ?? '');
        $url = '';
        if ($src !== '') {
            if (preg_match('#^https?://#i', $src) === 1) {
                $url = $src;
            } elseif (class_exists(\Modules\Addons\CloudzyStudio\Support\Branding::class)) {
                $url = \Modules\Addons\CloudzyStudio\Support\Branding::assetUrl($src);
            }
        }
    @endphp
    @if($url !== '')
        <figure class="czw-page-image">
            <img src="{{ $url }}" alt="{{ $p['alt'] ?? '' }}" loading="lazy">
        </figure>
    @elseif($czEdit)
        <figure class="czw-page-image czw-edit-empty-image">
            <span>Image — pick one in the panel</span>
        </figure>
    @endif

@elseif($type === 'spacer')
    <div class="czw-page-spacer czw-page-spacer--{{ $p['size'] ?? 'md' }}" aria-hidden="true"></div>

@elseif($type === 'hero')
    <div class="czw-page-hero" style="{{ $alignStyle }}">
        @if(($p['title'] ?? '') !== '' || $czEdit)
            <h1 class="czw-page-hero__title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h1>
        @endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)
            <p class="czw-page-hero__sub" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>
        @endif
        @if(($p['button_label'] ?? '') !== '')
            <a class="czw-btn" href="{{ $p['button_url'] ?? '#' }}" @if($czEdit) data-cz-edit="button_label" @endif>{{ $p['button_label'] }}</a>
        @endif
    </div>

@elseif($type === 'features')
    @if(($p['title'] ?? '') !== '' || $czEdit)
        <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
    @endif
    @if(($p['subtitle'] ?? '') !== '' || $czEdit)
        <p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>
    @endif
    <div class="czw-features__grid">
        @foreach(($p['items'] ?? []) as $item)
            <div class="czw-feature">
                <i class="{{ $item['icon'] ?? 'ri-check-line' }}" aria-hidden="true"></i>
                <h3 @if($czEdit) data-cz-edit="items.{{ $loop->index }}.title" contenteditable="true" spellcheck="false" @endif>{{ $item['title'] ?? '' }}</h3>
                <p @if($czEdit) data-cz-edit="items.{{ $loop->index }}.desc" contenteditable="true" spellcheck="false" @endif>{{ $item['desc'] ?? '' }}</p>
            </div>
        @endforeach
    </div>

@elseif($type === 'steps')
    @if(($p['title'] ?? '') !== '' || $czEdit)
        <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
    @endif
    <div class="czw-steps__grid" style="margin-top:34px;">
        @foreach(($p['items'] ?? []) as $index => $item)
            <div class="czw-step">
                <span class="czw-step__num">{{ $index + 1 }}</span>
                <h3 @if($czEdit) data-cz-edit="items.{{ $index }}.title" contenteditable="true" spellcheck="false" @endif>{{ $item['title'] ?? '' }}</h3>
                <p @if($czEdit) data-cz-edit="items.{{ $index }}.desc" contenteditable="true" spellcheck="false" @endif>{{ $item['desc'] ?? '' }}</p>
            </div>
        @endforeach
    </div>

@elseif($type === 'faq')
    @if(($p['title'] ?? '') !== '' || $czEdit)
        <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
    @endif
    <div class="faq" style="max-width:760px;margin:24px auto 0;">
        @foreach(($p['items'] ?? []) as $item)
            <div class="faq__item">
                <button type="button" class="faq__question" @if($czEdit) data-cz-edit="items.{{ $loop->index }}.question" contenteditable="true" spellcheck="false" @endif>{{ $item['question'] ?? '' }}</button>
                <div class="faq__answer" @if($czEdit) data-cz-edit="items.{{ $loop->index }}.answer" contenteditable="true" spellcheck="false" @endif>{{ $item['answer'] ?? '' }}</div>
            </div>
        @endforeach
    </div>

@elseif($type === 'cta')
    <div class="czw-page-cta" style="text-align:center;">
        @if(($p['title'] ?? '') !== '' || $czEdit)
            <h2 class="czw-page-cta__title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
        @endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)
            <p class="czw-page-cta__sub" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>
        @endif
        @if(($p['button_label'] ?? '') !== '')
            <a class="czw-btn" href="{{ $p['button_url'] ?? '#' }}" @if($czEdit) data-cz-edit="button_label" @endif>{{ $p['button_label'] }}</a>
        @endif
    </div>

@elseif($type === 'domain-search')
    @php
        // TLD options mirror the working PNLCS domain-search page: ALL enabled
        // extensions from domain pricing. The homepage controller only passes
        // a capped list of popular TLDs, so prefer the addon's Catalog (full
        // list, same source as the search page), then any passed collection,
        // then a small static fallback. The controller reads `domain` and `tld`
        // (default .com) from GET /client/domain-search and splits an already
        // dotted domain itself.
        $czTlds = collect();
        if (class_exists(\Modules\Addons\CloudzyStudio\Support\Catalog::class)) {
            try {
                $czTlds = collect(\Modules\Addons\CloudzyStudio\Support\Catalog::tlds());
            } catch (\Throwable) {
                $czTlds = collect();
            }
        }
        if ($czTlds->isEmpty() && isset($domainPricing) && $domainPricing && $domainPricing->count()) {
            foreach ($domainPricing as $czTld) {
                $czExt = '.'.ltrim((string) ($czTld->extension ?? ''), '.');
                if ($czExt !== '.') { $czTlds->push($czExt); }
            }
            $czTlds = $czTlds->unique()->values();
        }
        if ($czTlds->isEmpty()) {
            $czTlds = collect(['.com', '.net', '.org', '.io', '.co', '.dev', '.app', '.online']);
        }
    @endphp
    <div class="czw-page-embed">
        @if(($p['title'] ?? '') !== '' || $czEdit)<h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>@endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)<p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>@endif
        <form class="czw-page-domain" action="{{ url('/client/domain-search') }}" method="get" @if($czEdit) onsubmit="return false;" @endif>
            <input type="text" name="domain" placeholder="example.com" aria-label="Domain" required>
            <select name="tld" class="czw-page-domain__tld" aria-label="Domain extension">
                @foreach($czTlds as $czExt)
                    <option value="{{ $czExt }}">{{ $czExt }}</option>
                @endforeach
            </select>
            <button type="submit" class="czw-btn">Search</button>
        </form>
        <div class="czw-page-tlds">
            @foreach($czTlds->take(8) as $czExt)
                <span class="czw-page-tld">{{ $czExt }}</span>
            @endforeach
        </div>
    </div>

@elseif($type === 'hosting-plans')
    <div class="czw-page-embed">
        @if(($p['title'] ?? '') !== '' || $czEdit)<h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>@endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)<p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>@endif
        <div class="czw-page-plans">
            @forelse(($products ?? collect())->take(6) as $product)
                <div class="czw-page-plan">
                    <h3>{{ $product->name ?? '' }}</h3>
                    @if(!empty($product->description))
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $product->description), 100) }}</p>
                    @endif
                    <a class="czw-btn czw-btn--ghost" href="{{ url('/client/store') }}">View plans</a>
                </div>
            @empty
                <p class="czw-page-text" style="text-align:center;">No plans available.</p>
            @endforelse
        </div>
    </div>

@elseif($type === 'html')
    <div class="czw-page-html">{!! $p['html'] ?? '' !!}</div>
@endif
