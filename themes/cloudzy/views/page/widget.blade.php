@php
    $type = $widget['type'] ?? '';
    $p = $widget['props'] ?? [];
    $align = $p['align'] ?? 'left';
    $alignStyle = 'text-align:'.$align.';';
    $variant = (string) ($p['variant'] ?? '');
    $czEdit = !empty($czEdit);
@endphp

@if($type === 'heading')
    @php $level = in_array((string) ($p['level'] ?? '2'), ['1', '2', '3'], true) ? (string) $p['level'] : '2'; @endphp
    @if($level === '1')
        <h1 class="czw-page-heading {{ $variant !== '' ? 'czw-page-heading--'.$variant : '' }}" style="{{ $alignStyle }}" @if($czEdit) data-cz-edit="text" contenteditable="true" spellcheck="false" @endif>{{ $p['text'] ?? '' }}</h1>
    @elseif($level === '3')
        <h3 class="czw-page-heading {{ $variant !== '' ? 'czw-page-heading--'.$variant : '' }}" style="{{ $alignStyle }}" @if($czEdit) data-cz-edit="text" contenteditable="true" spellcheck="false" @endif>{{ $p['text'] ?? '' }}</h3>
    @else
        <h2 class="czw-page-heading {{ $variant !== '' ? 'czw-page-heading--'.$variant : '' }}" style="{{ $alignStyle }}" @if($czEdit) data-cz-edit="text" contenteditable="true" spellcheck="false" @endif>{{ $p['text'] ?? '' }}</h2>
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
        <a class="{{ $btnClass }}" href="{{ $p['url'] ?? '#' }}"><span @if($czEdit) data-cz-edit="label" contenteditable="true" spellcheck="false" @endif>{{ $p['label'] ?? 'Learn more' }}</span></a>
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
        $imageLink = trim((string) ($p['link'] ?? '#'));
        $isRelativeImageLink = ($imageLink === '#' || ($imageLink !== '' && str_starts_with($imageLink, '/') && ! str_starts_with($imageLink, '//')));
        $isHttpImageLink = preg_match('#^https?://[^\s/]+(?:/[^\s]*)?$#i', $imageLink) === 1;
        if (! $isRelativeImageLink && ! $isHttpImageLink) { $imageLink = '#'; }
        $imageWidth = in_array((string) ($p['width'] ?? '100'), ['auto', '25', '50', '75', '100'], true) ? (string) ($p['width'] ?? '100') : '100';
        $imageHeight = in_array((string) ($p['height'] ?? 'auto'), ['auto', '160', '240', '320', '480'], true) ? (string) ($p['height'] ?? 'auto') : 'auto';
        $imageFit = in_array(($p['object_fit'] ?? 'cover'), ['cover', 'contain'], true) ? $p['object_fit'] : 'cover';
        $imageStyle = ($imageWidth === 'auto' ? 'width:auto;' : 'width:'.$imageWidth.'%;').($imageHeight === 'auto' ? 'height:auto;' : 'height:'.$imageHeight.'px;').'object-fit:'.$imageFit.';';
    @endphp
    @if($url !== '')
        <figure class="czw-page-image">
            @if(!$czEdit && $imageLink !== '#')<a href="{{ $imageLink }}">@endif
            <img src="{{ $url }}" alt="{{ $p['alt'] ?? '' }}" loading="lazy" style="{{ $imageStyle }}">
            @if(!$czEdit && $imageLink !== '#')</a>@endif
            @if(($p['caption'] ?? '') !== '' || $czEdit)<figcaption @if($czEdit) data-cz-edit="caption" contenteditable="true" spellcheck="false" @endif>{{ $p['caption'] ?? '' }}</figcaption>@endif
        </figure>
    @elseif($czEdit)
        <figure class="czw-page-image czw-edit-empty-image">
            <span>Image — pick one in the panel</span>
        </figure>
    @endif

@elseif($type === 'spacer')
    <div class="czw-page-spacer czw-page-spacer--{{ $p['size'] ?? 'md' }}" aria-hidden="true"></div>

@elseif($type === 'hero')
    <div class="czw-page-hero czw-page-hero--{{ $variant !== '' ? $variant : 'centered' }}" style="{{ $alignStyle }}">
        @if(($p['badge_text'] ?? '') !== '')
            <div class="czw-page-hero__badge" @if($czEdit) data-cz-edit="badge_text" contenteditable="true" spellcheck="false" @endif>{{ $p['badge_text'] ?? '' }}</div>
        @endif
        @if(($p['title'] ?? '') !== '' || $czEdit)
            <h1 class="czw-page-hero__title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h1>
        @endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)
            <p class="czw-page-hero__sub" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>
        @endif
        @if(($p['description'] ?? '') !== '')
            <p class="czw-page-hero__description" @if($czEdit) data-cz-edit="description" contenteditable="true" spellcheck="false" @endif>{{ $p['description'] ?? '' }}</p>
        @endif
        @if(($p['stat_1_text'] ?? '') !== '' || ($p['stat_2_text'] ?? '') !== '')
            <div class="czw-page-hero__stats">
                @foreach([1, 2] as $czStat)
                    @if(($p['stat_'.$czStat.'_text'] ?? '') !== '')
                        <span class="czw-page-hero__stat">
                            @if(($p['stat_'.$czStat.'_icon'] ?? '') !== '')<i class="{{ $p['stat_'.$czStat.'_icon'] }}" aria-hidden="true"></i>@endif
                            <span @if($czEdit) data-cz-edit="stat_{{ $czStat }}_text" contenteditable="true" spellcheck="false" @endif>{{ $p['stat_'.$czStat.'_text'] ?? '' }}</span>
                        </span>
                    @endif
                @endforeach
            </div>
        @endif
        @if(($p['button_label'] ?? '') !== '')
            <a class="czw-btn" href="{{ $p['button_url'] ?? '#' }}"><span @if($czEdit) data-cz-edit="button_label" contenteditable="true" spellcheck="false" @endif>{{ $p['button_label'] }}</span></a>
        @endif
        @if(($p['callout_1_text'] ?? '') !== '' || ($p['callout_2_text'] ?? '') !== '')
            <div class="czw-page-hero__callouts">
                @foreach([1, 2] as $czCallout)
                    @if(($p['callout_'.$czCallout.'_text'] ?? '') !== '')
                        <span class="czw-page-hero__callout">
                            @if(($p['callout_'.$czCallout.'_icon'] ?? '') !== '')<i class="{{ $p['callout_'.$czCallout.'_icon'] }}" aria-hidden="true"></i>@endif
                            <span @if($czEdit) data-cz-edit="callout_{{ $czCallout }}_text" contenteditable="true" spellcheck="false" @endif>{{ $p['callout_'.$czCallout.'_text'] ?? '' }}</span>
                        </span>
                    @endif
                @endforeach
            </div>
        @endif
    </div>

@elseif($type === 'features')
    @if(($p['title'] ?? '') !== '' || $czEdit)
        <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
    @endif
    @if(($p['subtitle'] ?? '') !== '' || $czEdit)
        <p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>
    @endif
    <div class="czw-features__grid czw-features__grid--{{ $variant !== '' ? $variant : 'grid' }}">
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
    <div class="czw-steps__grid czw-steps__grid--{{ $variant !== '' ? $variant : 'default' }}" style="margin-top:34px;">
        @foreach(($p['items'] ?? []) as $index => $item)
            <div class="czw-step">
                <span class="czw-step__num">{{ $index + 1 }}</span>
                <h3 @if($czEdit) data-cz-edit="items.{{ $index }}.title" contenteditable="true" spellcheck="false" @endif>{{ $item['title'] ?? '' }}</h3>
                <p @if($czEdit) data-cz-edit="items.{{ $index }}.desc" contenteditable="true" spellcheck="false" @endif>{{ $item['desc'] ?? '' }}</p>
            </div>
        @endforeach
    </div>

@elseif($type === 'faq')
    @php $faqGroup = 'cz-faq-'.\Illuminate\Support\Str::uuid(); @endphp
    @if(($p['title'] ?? '') !== '' || $czEdit)
        <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
    @endif
    @if(($p['subtitle'] ?? '') !== '')
        <p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>
    @endif
    <div class="faq faq--{{ $variant !== '' ? $variant : 'simple' }}" style="max-width:760px;margin:24px auto 0;">
        @foreach(($p['items'] ?? []) as $item)
            <details class="faq__item" @if($czEdit) open @else name="{{ $faqGroup }}" @endif>
                <summary class="faq__question" @if($czEdit) data-cz-edit="items.{{ $loop->index }}.question" contenteditable="true" spellcheck="false" @endif>{{ $item['question'] ?? '' }}</summary>
                <div class="faq__answer" @if($czEdit) data-cz-edit="items.{{ $loop->index }}.answer" contenteditable="true" spellcheck="false" @endif>{{ $item['answer'] ?? '' }}</div>
            </details>
        @endforeach
    </div>

@elseif($type === 'cta')
    <div class="czw-page-cta czw-page-cta--{{ $variant !== '' ? $variant : 'plain' }}" style="text-align:center;">
        @if(($p['title'] ?? '') !== '' || $czEdit)
            <h2 class="czw-page-cta__title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
        @endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)
            <p class="czw-page-cta__sub" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>
        @endif
        @if(($p['button_label'] ?? '') !== '')
            <a class="czw-btn" href="{{ $p['button_url'] ?? '#' }}"><span @if($czEdit) data-cz-edit="button_label" contenteditable="true" spellcheck="false" @endif>{{ $p['button_label'] }}</span></a>
        @endif
        @if(($p['note'] ?? '') !== '')
            <p class="czw-page-cta__note" @if($czEdit) data-cz-edit="note" contenteditable="true" spellcheck="false" @endif>{{ $p['note'] ?? '' }}</p>
        @endif
    </div>

@elseif($type === 'domain-search')
    @php
        // Keep the existing domain + TLD selector contract, while showing
        // registration prices from the enabled PNLCS domain-pricing catalogue.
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
        $czDomainCards = isset($domainPricing) && $domainPricing && method_exists($domainPricing, 'count') && $domainPricing->count()
            ? collect($domainPricing)
            : collect();
        if ($czDomainCards->isEmpty() && class_exists(\Modules\Addons\CloudzyStudio\Support\Catalog::class)) {
            try {
                $czDomainCards = collect(\Modules\Addons\CloudzyStudio\Support\Catalog::domainPricing());
            } catch (\Throwable) {
                $czDomainCards = collect();
            }
        }
        $czDomainPlaceholder = (string) ($p['placeholder'] ?? 'Enter your domain name...');
    @endphp
    <div class="czw-page-embed czw-page-embed--domain czw-page-embed--{{ $variant !== '' ? $variant : 'default' }}">
        @if(($p['title'] ?? '') !== '' || $czEdit)<h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>@endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)<p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>@endif
        <form class="czw-page-domain" action="{{ url('/client/domain-search') }}" method="get" @if($czEdit) onsubmit="return false;" @endif>
            <input type="text" name="domain" placeholder="{{ $czDomainPlaceholder }}" aria-label="Domain" required>
            <select name="tld" class="czw-page-domain__tld" aria-label="Domain extension">
                @foreach($czTlds as $czExt)
                    <option value="{{ $czExt }}" @selected($czExt === '.com')>{{ $czExt }}</option>
                @endforeach
            </select>
            <button type="submit" class="czw-btn">{{ __('common.actions.search') }}</button>
        </form>
        @if($czDomainCards->isNotEmpty())
            <div class="czw-domain-pricing czw-domain-pricing--{{ $variant === 'compact' ? 'compact' : 'cards' }}">
                @foreach($czDomainCards->take(8) as $czDomain)
                    @php $czExt = '.'.ltrim((string) ($czDomain->extension ?? ''), '.'); @endphp
                    @if($czExt !== '.')
                        <a class="czw-domain-price" href="{{ url('/client/domain-search') }}">
                            <strong>{{ $czExt }}</strong>
                            <span class="czw-domain-price__amount">
                                @if(function_exists('domain_money_fmt'))
                                    {{ domain_money_fmt($czDomain->register_price ?? 0) }}
                                @else
                                    {{ number_format((float) ($czDomain->register_price ?? 0), 2) }}
                                @endif
                                <small>/{{ __('client.domain_search.per_year') }}</small>
                            </span>
                            <span class="czw-domain-price__action">{{ __('common.actions.register') }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif
    </div>

@elseif($type === 'docker-apps')
    @php
        $czApps = is_array($apps ?? null) ? $apps : [];
        if ($czApps === [] && class_exists(\Modules\Addons\CloudzyStudio\Support\Catalog::class)) {
            try {
                $czApps = \Modules\Addons\CloudzyStudio\Support\Catalog::dockerApps();
            } catch (\Throwable) {
                $czApps = [];
            }
        }
        $czAppCount = count($czApps);
        $czAppLimit = (string) ($p['limit'] ?? '24');
        $czShownApps = $czAppLimit === 'all'
            ? $czApps
            : array_slice($czApps, 0, max(1, min(96, (int) $czAppLimit ?: 24)));
        $czHasHighlights = trim((string) ($p['point_1'] ?? '').(string) ($p['point_2'] ?? '').(string) ($p['point_3'] ?? '')) !== '';
    @endphp
    @if($czAppCount > 0 || $czEdit)
        <div class="czw-docker-apps czw-docker-apps--{{ $variant !== '' ? $variant : 'showcase' }}">
            <div class="czw-docker-apps__intro">
                @if(($p['eyebrow'] ?? '') !== '' || $czEdit)
                    <span class="czw-docker-apps__eyebrow" @if($czEdit) data-cz-edit="eyebrow" contenteditable="true" spellcheck="false" @endif>{{ $p['eyebrow'] ?? '' }}</span>
                @endif
                @if(($p['title'] ?? '') !== '' || $czEdit)
                    <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
                @endif
                @if(($p['subtitle'] ?? '') !== '' || $czEdit)
                    <p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>
                @endif
                @if($czHasHighlights)
                    <ul class="czw-docker-apps__highlights">
                        @foreach([1, 2, 3] as $czPoint)
                            @php $czPointText = (string) ($p['point_'.$czPoint] ?? ''); @endphp
                            @if($czPointText !== '')
                                <li><i class="ri-check-line" aria-hidden="true"></i><span @if($czEdit) data-cz-edit="point_{{ $czPoint }}" contenteditable="true" spellcheck="false" @endif>{{ $czPointText }}</span></li>
                            @endif
                        @endforeach
                    </ul>
                @endif
                @if(($p['cta_text'] ?? '') !== '' || ($p['cta2_text'] ?? '') !== '')
                    <div class="czw-docker-apps__actions">
                        @if(($p['cta_text'] ?? '') !== '')
                            <a class="czw-btn" href="{{ $p['cta_url'] ?? '#' }}"><span @if($czEdit) data-cz-edit="cta_text" contenteditable="true" spellcheck="false" @endif>{{ $p['cta_text'] }}</span></a>
                        @endif
                        @if(($p['cta2_text'] ?? '') !== '')
                            <a class="czw-btn czw-btn--ghost" href="{{ $p['cta2_url'] ?? '#' }}"><span @if($czEdit) data-cz-edit="cta2_text" contenteditable="true" spellcheck="false" @endif>{{ $p['cta2_text'] }}</span></a>
                        @endif
                    </div>
                @endif
            </div>
            <div class="czw-docker-apps__catalogue">
                @if($czAppCount > 0)
                    <div class="czw-docker-apps__grid">
                        @foreach($czShownApps as $czApp)
                            @php
                                $czAppName = trim((string) ($czApp['name'] ?? '')) ?: (string) ($czApp['slug'] ?? '');
                                $czAppLogo = (string) ($czApp['logo_url_local'] ?? '');
                                $czAppLine = trim((string) ($czApp['tagline'] ?? '')) ?: (string) ($czApp['description'] ?? '');
                                $czAppHue = crc32((string) ($czApp['slug'] ?? $czAppName)) % 360;
                                $czAppInitial = mb_strtoupper(mb_substr($czAppName, 0, 1));
                            @endphp
                            <div class="czw-docker-app" title="{{ $czAppLine }}">
                                @if(!empty($czApp['is_featured']))<span class="czw-docker-app__star" aria-label="Featured">★</span>@endif
                                @if($czAppLogo !== '')
                                    <img class="czw-docker-app__logo" src="{{ $czAppLogo }}" alt="" loading="lazy">
                                @else
                                    <span class="czw-docker-app__mark" style="--czw-app-hue:{{ $czAppHue }}">{{ $czAppInitial }}</span>
                                @endif
                                <span class="czw-docker-app__name">{{ $czAppName }}</span>
                            </div>
                        @endforeach
                    </div>
                    @if($czAppCount > count($czShownApps))
                        <p class="czw-docker-apps__more">{{ $czAppCount - count($czShownApps) }} more apps in the catalogue</p>
                    @endif
                @elseif($czEdit)
                    <div class="czw-edit-empty-image"><span>Live Docker app catalogue will appear here when available.</span></div>
                @endif
            </div>
        </div>
    @endif

@elseif($type === 'promo-cards')
    @php $czPromoItems = is_array($p['items'] ?? null) ? $p['items'] : []; @endphp
    @if(($p['title'] ?? '') !== '' || ($p['subtitle'] ?? '') !== '' || $czPromoItems !== [] || $czEdit)
        <div class="czw-page-embed czw-page-embed--promos">
            @if(($p['title'] ?? '') !== '')<h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>@endif
            @if(($p['subtitle'] ?? '') !== '')<p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>@endif
            @if(count(array_filter($czPromoItems, static fn ($item) => is_array($item) && (($item['title'] ?? '') !== '' || ($item['new_price'] ?? '') !== ''))))
                <div class="czw-promo-cards czw-promo-cards--{{ $variant === 'compact' ? 'compact' : 'cards' }}">
                    @foreach($czPromoItems as $czIndex => $czPromo)
                        @if(($czPromo['title'] ?? '') !== '' || ($czPromo['new_price'] ?? '') !== '' || $czEdit)
                            <article class="czw-promo-card">
                                <div class="czw-promo-card__content">
                                    <h3 @if($czEdit) data-cz-edit="items.{{ $czIndex }}.title" contenteditable="true" spellcheck="false" @endif>{{ $czPromo['title'] ?? '' }}</h3>
                                    @if(($czPromo['subtitle'] ?? '') !== '' || $czEdit)<p @if($czEdit) data-cz-edit="items.{{ $czIndex }}.subtitle" contenteditable="true" spellcheck="false" @endif>{{ $czPromo['subtitle'] ?? '' }}</p>@endif
                                    <div class="czw-promo-card__price">
                                        @if(($czPromo['old_price'] ?? '') !== '')<del @if($czEdit) data-cz-edit="items.{{ $czIndex }}.old_price" contenteditable="true" spellcheck="false" @endif>{{ $czPromo['old_price'] }}</del>@endif
                                        @if(($czPromo['new_price'] ?? '') !== '')<strong @if($czEdit) data-cz-edit="items.{{ $czIndex }}.new_price" contenteditable="true" spellcheck="false" @endif>{{ $czPromo['new_price'] }}</strong>@endif
                                        @if(($czPromo['period'] ?? '') !== '')<span @if($czEdit) data-cz-edit="items.{{ $czIndex }}.period" contenteditable="true" spellcheck="false" @endif>{{ $czPromo['period'] }}</span>@endif
                                    </div>
                                </div>
                                @if(($czPromo['cta_text'] ?? '') !== '')
                                    <a class="czw-btn czw-btn--ghost" href="{{ $czPromo['cta_url'] ?? '#' }}"><span @if($czEdit) data-cz-edit="items.{{ $czIndex }}.cta_text" contenteditable="true" spellcheck="false" @endif>{{ $czPromo['cta_text'] }}</span></a>
                                @endif
                            </article>
                        @endif
                    @endforeach
                </div>
            @elseif($czEdit)
                <div class="czw-edit-empty-image"><span>Add promotion cards in the widget inspector.</span></div>
            @endif
        </div>
    @endif

@elseif($type === 'hosting-plans')
    <div class="czw-page-embed czw-page-embed--plans">
        @if(($p['title'] ?? '') !== '' || $czEdit)<h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>@endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)<p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>@endif
        @php
            $czProductType = in_array((string) ($p['product_type'] ?? 'all'), ['all', 'hosting', 'vps'], true) ? (string) ($p['product_type'] ?? 'all') : 'all';
            $czPlanLimit = max(1, min(8, (int) ($p['limit'] ?? 6)));
            // The homepage (WelcomeController) and the homepage-builder canvas
            // pass their catalogue down; managed pages and Studio page
            // previews render through PageController, which passes nothing
            // and cannot be changed. When the incoming $products is absent or
            // empty, self-load the visible catalogue the same way — hidden
            // and retired products excluded, eager-loaded relations included
            // — so the widget still paints plans. Homepage behaviour is
            // untouched: it only reads this path when its own query came
            // back empty.
            $czPlanSource = ($products ?? collect());
            if (! $czPlanSource instanceof \Illuminate\Support\Collection) {
                $czPlanSource = collect($czPlanSource);
            }
            if ($czPlanSource->isEmpty() && class_exists(\App\Models\Product::class)) {
                try {
                    $czPlanSource = \App\Models\Product::with('pricing', 'group', 'translations', 'terms')
                        ->where('hidden', false)
                        ->where('retired', false)
                        ->orderBy('sort_order')
                        ->get();
                } catch (\Throwable $czPlanException) {
                    $czPlanSource = collect();
                }
            }
            $czPlanProducts = $czPlanSource->filter(static function ($product) use ($czProductType) {
                if ($czProductType === 'hosting') {
                    return (string) ($product->type ?? '') === 'hosting';
                }
                if ($czProductType === 'vps') {
                    $groupName = strtolower((string) ($product->group->name ?? ''));
                    return (string) ($product->type ?? '') === 'vps' || str_contains($groupName, 'vps');
                }
                return true;
            })->take($czPlanLimit);
    @endphp
    @if(method_exists($czPlanProducts, 'loadMissing')) @php $czPlanProducts->loadMissing(['pricing', 'terms']); @endphp @endif
    <div class="czw-page-plans czw-page-plans--{{ $variant !== '' ? $variant : 'cards' }}">
            @if(($p['aside_title'] ?? '') !== '' || ($p['aside_text'] ?? '') !== '' || ($p['aside_button_label'] ?? '') !== '')
                <aside class="czw-plan-aside">
                    @if(($p['aside_icon'] ?? '') !== '')<i class="{{ $p['aside_icon'] }} czw-plan-aside__icon" aria-hidden="true"></i>@endif
                    @if(($p['aside_title'] ?? '') !== '')<h3 @if($czEdit) data-cz-edit="aside_title" contenteditable="true" spellcheck="false" @endif>{{ $p['aside_title'] ?? '' }}</h3>@endif
                    @if(($p['aside_text'] ?? '') !== '')<p @if($czEdit) data-cz-edit="aside_text" contenteditable="true" spellcheck="false" @endif>{{ $p['aside_text'] ?? '' }}</p>@endif
                    @if(($p['aside_button_label'] ?? '') !== '')
                        <a class="czw-btn czw-btn--ghost" href="{{ $p['aside_button_url'] ?? '#' }}"><span @if($czEdit) data-cz-edit="aside_button_label" contenteditable="true" spellcheck="false" @endif>{{ $p['aside_button_label'] }}</span></a>
                    @endif
                </aside>
            @endif
            @forelse($czPlanProducts as $product)
                @php
                    $czCycles = [];
                    try {
                        if (method_exists($product, 'pricedCycles')) {
                            $czCycles = $product->pricedCycles($currency?->id ?? null);
                        }
                    } catch (\Throwable) {
                        $czCycles = [];
                    }
                    $czCycle = (string) (array_key_first($czCycles) ?? '');
                    $czPrice = $czCycle !== '' ? ($czCycles[$czCycle] ?? null) : null;
                    $czPriceByOptions = false;
                    try {
                        $czPriceByOptions = method_exists($product, 'pricedByOptions') && $product->pricedByOptions();
                    } catch (\Throwable) {
                        $czPriceByOptions = false;
                    }
                    // PNLCS 1.40 priced-by-options products list their own
                    // price as 0; show the cheapest option combination instead.
                    if ($czPriceByOptions && $czCycle !== '' && method_exists($product, 'startingPriceFor')) {
                        try {
                            $czPrice = $product->startingPriceFor($czCycle, $currency?->id ?? null);
                        } catch (\Throwable) {
                            $czPrice = null;
                        }
                    }
                    $czConfig = is_array($product->config_options ?? null)
                        ? $product->config_options
                        : (json_decode((string) ($product->config_options ?? ''), true) ?: []);
                    $czFeatures = [];
                    foreach (range(1, 7) as $czFeatureIndex) {
                        if (! empty($czConfig['f'.$czFeatureIndex])) {
                            $czFeatures[] = (string) $czConfig['f'.$czFeatureIndex];
                        }
                    }
                    if ($czFeatures === [] && method_exists($product, 'resourceSummary')) {
                        $czFeatures = array_map(static fn ($row) => (string) ($row['text'] ?? ''), $product->resourceSummary());
                    }
                    $czDescription = method_exists($product, 'descriptionText')
                        ? (string) $product->descriptionText()
                        : (string) ($product->description ?? '');
                    $czConfigureUrl = '';
                    try {
                        $czConfigureUrl = route('client.store.configure', $product);
                    } catch (\Throwable) {
                    }
                    if ($czConfigureUrl === '') {
                        $czConfigureUrl = url('/client/store/configure/'.($product->slug ?? $product->id ?? ''));
                    }
                @endphp
                <article class="czw-page-plan {{ ! empty($product->is_featured) ? 'czw-page-plan--featured' : '' }}">
                    @if(! empty($product->is_featured))<span class="czw-page-plan__badge">{{ __('sections.hosting.most_popular') }}</span>@endif
                    <h3>{{ $product->name ?? '' }}</h3>
                    @if($czDescription !== '')
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($czDescription), 160) }}</p>
                    @endif
                    @if($czFeatures !== [])
                        <ul class="czw-page-plan__features">
                            @foreach($czFeatures as $czFeature)
                                <li><i class="ri-check-line" aria-hidden="true"></i>{{ $czFeature }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="czw-page-plan__price">
                        @if($czPrice !== null)
                            @php $czPriceText = function_exists('display_money_fmt') ? display_money_fmt($czPrice) : number_format((float) $czPrice, 2); @endphp
                            @if($czPriceByOptions)
                                {{ __('client.cart.price_from', ['price' => $czPriceText]) }}
                            @else
                                {{ $czPriceText }}
                            @endif
                            <small>/{{ $czCycle === 'monthly' ? 'mo' : $czCycle }}</small>
                        @else
                            {{ __('client.store.contact_us') }}
                        @endif
                    </div>
                    <a class="czw-btn czw-btn--ghost" href="{{ $czConfigureUrl }}">{{ __('sections.hosting.get_started') }}</a>
                </article>
            @empty
                @if($czEdit)<p class="czw-page-text" style="text-align:center;">No active products match this widget’s filter.</p>@endif
            @endforelse
        </div>
    </div>

@elseif($type === 'gallery')
    @php $czCols = in_array((string) ($p['cols'] ?? '3'), ['2', '3', '4'], true) ? (string) $p['cols'] : '3'; @endphp
    @if(($p['title'] ?? '') !== '' || $czEdit)
        <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
    @endif
    <div class="czw-gallery czw-gallery--{{ $czCols }}">
        @foreach(($p['items'] ?? []) as $item)
            @php
                $gSrc = (string) ($item['src'] ?? '');
                $gUrl = $gSrc === '' ? '' : (preg_match('#^https?://#i', $gSrc) === 1
                    ? $gSrc
                    : (class_exists(\Modules\Addons\CloudzyStudio\Support\Branding::class) ? \Modules\Addons\CloudzyStudio\Support\Branding::assetUrl($gSrc) : ''));
            @endphp
            @if($gUrl !== '')
                <figure class="czw-gallery__item"><img src="{{ $gUrl }}" alt="{{ $item['alt'] ?? '' }}" loading="lazy"></figure>
            @elseif($czEdit)
                <figure class="czw-gallery__item czw-edit-empty-image"><span>Image</span></figure>
            @endif
        @endforeach
    </div>

@elseif($type === 'testimonials')
    @if(($p['title'] ?? '') !== '' || $czEdit)
        <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
    @endif
    @if(($p['subtitle'] ?? '') !== '')
        <p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>
    @endif
    <div class="czw-testimonials czw-testimonials--{{ $variant !== '' ? $variant : 'cards' }}">
        @foreach(($p['items'] ?? []) as $item)
            <figure class="czw-testimonial">
                <blockquote @if($czEdit) data-cz-edit="items.{{ $loop->index }}.quote" contenteditable="true" spellcheck="false" @endif>{{ $item['quote'] ?? '' }}</blockquote>
                <figcaption>
                    <strong @if($czEdit) data-cz-edit="items.{{ $loop->index }}.name" contenteditable="true" spellcheck="false" @endif>{{ $item['name'] ?? '' }}</strong>
                    <span @if($czEdit) data-cz-edit="items.{{ $loop->index }}.role" contenteditable="true" spellcheck="false" @endif>{{ $item['role'] ?? '' }}</span>
                </figcaption>
            </figure>
        @endforeach
    </div>

@elseif($type === 'stats')
    @if(($p['title'] ?? '') !== '')
        <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
    @endif
    <div class="czw-stats czw-stats--{{ $variant !== '' ? $variant : 'row' }}">
        @foreach(($p['items'] ?? []) as $item)
            <div class="czw-stat">
                <strong @if($czEdit) data-cz-edit="items.{{ $loop->index }}.value" contenteditable="true" spellcheck="false" @endif>{{ $item['value'] ?? '' }}</strong>
                <span @if($czEdit) data-cz-edit="items.{{ $loop->index }}.label" contenteditable="true" spellcheck="false" @endif>{{ $item['label'] ?? '' }}</span>
            </div>
        @endforeach
    </div>

@elseif($type === 'logos')
    @if(($p['title'] ?? '') !== '' || $czEdit)
        <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
    @endif
    <div class="czw-logos">
        @foreach(($p['items'] ?? []) as $item)
            @php
                $lSrc = (string) ($item['src'] ?? '');
                $lUrl = $lSrc === '' ? '' : (preg_match('#^https?://#i', $lSrc) === 1
                    ? $lSrc
                    : (class_exists(\Modules\Addons\CloudzyStudio\Support\Branding::class) ? \Modules\Addons\CloudzyStudio\Support\Branding::assetUrl($lSrc) : ''));
            @endphp
            @if($lUrl !== '')
                <img src="{{ $lUrl }}" alt="{{ $item['alt'] ?? '' }}" loading="lazy">
            @endif
        @endforeach
    </div>

@elseif($type === 'tabs')
    @if(($p['title'] ?? '') !== '' || $czEdit)
        <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
    @endif
    <div class="czw-tabs">
        @foreach(($p['items'] ?? []) as $index => $item)
            <details class="czw-tab" @if($index === 0) open @endif>
                <summary @if($czEdit) data-cz-edit="items.{{ $index }}.title" contenteditable="true" spellcheck="false" @endif>{{ $item['title'] ?? '' }}</summary>
                <div class="czw-tab__body" @if($czEdit) data-cz-edit="items.{{ $index }}.body" contenteditable="true" spellcheck="false" @endif>{{ $item['body'] ?? '' }}</div>
            </details>
        @endforeach
    </div>

@elseif($type === 'video')
    @php
        $vUrl = (string) ($p['url'] ?? '');
        $embed = '';
        if (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/)([A-Za-z0-9_-]{6,20})#', $vUrl, $m) === 1) {
            $embed = 'https://www.youtube-nocookie.com/embed/'.$m[1];
        } elseif (preg_match('#vimeo\.com/(\d{4,12})#', $vUrl, $m) === 1) {
            $embed = 'https://player.vimeo.com/video/'.$m[1];
        }
    @endphp
    @if($embed !== '')
        <figure class="czw-page-video">
            <div class="czw-page-video__frame">
                <iframe src="{{ $embed }}" title="{{ $p['title'] ?? 'Video' }}" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
            @if(($p['title'] ?? '') !== '')
                <figcaption>{{ $p['title'] }}</figcaption>
            @endif
        </figure>
    @elseif($czEdit)
        <div class="czw-edit-empty-image"><span>Video — paste a YouTube or Vimeo URL</span></div>
    @endif

@elseif($type === 'pricing-compare')
    <div class="czw-page-embed czw-page-embed--compare">
        @if(($p['title'] ?? '') !== '' || $czEdit)<h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>@endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)<p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>@endif
        <div class="czw-compare">
            @foreach(($p['items'] ?? []) as $index => $item)
                <div class="czw-compare__col">
                    <h3 @if($czEdit) data-cz-edit="items.{{ $index }}.plan" contenteditable="true" spellcheck="false" @endif>{{ $item['plan'] ?? '' }}</h3>
                    <div class="czw-compare__price" @if($czEdit) data-cz-edit="items.{{ $index }}.price" contenteditable="true" spellcheck="false" @endif>{{ $item['price'] ?? '' }}</div>
                    <ul>
                        @foreach(array_filter(array_map('trim', explode('|', (string) ($item['features'] ?? '')))) as $feature)
                            <li>{{ $feature }}</li>
                        @endforeach
                    </ul>
                    <a class="czw-btn czw-btn--ghost" href="{{ url('/client/store') }}">Choose</a>
                </div>
            @endforeach
        </div>
    </div>

@elseif($type === 'contact-form')
    @php $formId = 'cz-contact-'.\Illuminate\Support\Str::uuid(); @endphp
    @php
        $czContactDepartments = $czEdit
            ? collect()
            : \App\Models\TicketDepartment::with('translations')->where('hidden', false)->orderBy('sort_order')->get();
    @endphp
    <div class="czw-page-form">
        @if(($p['title'] ?? '') !== '' || $czEdit)<h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>@endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)<p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>@endif
        @if(session()->has('success'))
            <div class="czw-form-feedback czw-form-feedback--success" role="status">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="czw-form-feedback czw-form-feedback--error" role="alert">
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('client.contact.submit') }}" method="POST" @if($czEdit) onsubmit="return false;" @endif>
            @csrf
            <label for="{{ $formId }}-name">Your name</label>
            <input id="{{ $formId }}-name" type="text" name="name" value="{{ old('name', auth()->user()?->full_name) }}" maxlength="100" autocomplete="name" required>
            <label for="{{ $formId }}-email">Email address</label>
            <input id="{{ $formId }}-email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" maxlength="200" autocomplete="email" required>
            <label for="{{ $formId }}-department">Department</label>
            <select id="{{ $formId }}-department" name="department_id" required>
                <option value="">Select a department</option>
                @foreach($czContactDepartments as $department)
                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->localizedName() }}</option>
                @endforeach
            </select>
            <label for="{{ $formId }}-subject">Subject</label>
            <input id="{{ $formId }}-subject" type="text" name="subject" value="{{ old('subject') }}" maxlength="200" required>
            <label for="{{ $formId }}-message">Message</label>
            <textarea id="{{ $formId }}-message" name="message" rows="5" maxlength="5000" required>{{ old('message') }}</textarea>
            @includeIf('client.partials.form-spam-guard')
            @if(! $__env->exists('client.partials.form-spam-guard'))
                {{-- PNLCS 1.37–1.39 has no FormSpamGuard partial; keep the
                     honeypot those releases check. --}}
                <div class="czw-form-honeypot" aria-hidden="true">
                    <label for="{{ $formId }}-website">Leave this field empty</label>
                    <input id="{{ $formId }}-website" type="text" name="website_url" tabindex="-1" autocomplete="off">
                </div>
            @endif
            @unless($czEdit)
                @include('client.partials.recaptcha', ['form' => 'contact'])
            @endunless
            <button type="submit" class="czw-btn">{{ $p['button_label'] ?? 'Send message' }}</button>
        </form>
    </div>

@elseif($type === 'newsletter')
    @php $emailId = 'cz-newsletter-email-'.\Illuminate\Support\Str::uuid(); @endphp
    @php
        $czNewsletterOrigin = request()->getSchemeAndHttpHost();
        $czNewsletterEndpoint = class_exists(\Modules\Addons\CloudzyStudio\Support\NewsletterEndpoint::class)
            ? \Modules\Addons\CloudzyStudio\Support\NewsletterEndpoint::resolve(config('services.cloudzy_newsletter_endpoint'), $czNewsletterOrigin)
            : null;
        $czNewsletterSameOrigin = $czNewsletterEndpoint !== null
            && \Modules\Addons\CloudzyStudio\Support\NewsletterEndpoint::sameOrigin($czNewsletterEndpoint, $czNewsletterOrigin);
    @endphp
    <div class="czw-page-newsletter">
        @if(($p['title'] ?? '') !== '' || $czEdit)<h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>@endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)<p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>@endif
        @if($czNewsletterEndpoint)
            <form class="czw-page-newsletter__form" action="{{ $czNewsletterEndpoint }}" method="POST" @if($czEdit) onsubmit="return false;" @endif>
                @if($czNewsletterSameOrigin) @csrf @endif
                <label for="{{ $emailId }}">Email address</label>
                <input id="{{ $emailId }}" type="email" name="email" placeholder="you@example.com" autocomplete="email" required>
                <label class="czw-newsletter-consent">
                    <input type="checkbox" name="consent" value="1" required>
                    <span>I agree to receive newsletter emails. I can unsubscribe at any time.</span>
                </label>
                <button type="submit" class="czw-btn">{{ $p['button_label'] ?? 'Subscribe' }}</button>
            </form>
        @else
            <p class="czw-form-feedback czw-form-feedback--setup" role="status">Newsletter signup is not configured yet. Please contact the site administrator.</p>
        @endif
    </div>

@elseif($type === 'illustration')
    @php
        // Same list the illustration partial whitelists (and the addon's
        // Support/Widgets.php registry declares); unknown variants fall back
        // to the launch banner artwork.
        $czIllusVariant = in_array($variant, [
            'banner', 'panel', 'wordpress', 'migration', 'support', 'studio',
            'cloud-servers', 'vps-rack', 'ssl-shield', 'domain-globe', 'database',
            'security-scan', 'cdn', 'backup', 'monitoring', 'team', 'rocket', 'mail', 'checkout',
        ], true)
            ? $variant
            : 'banner';
    @endphp
    <div class="czw-illus czw-illus--{{ $czIllusVariant }}">
        <div class="czw-illus__copy">
            @if(($p['eyebrow'] ?? '') !== '' || $czEdit)
                <span class="czw-illus__eyebrow" @if($czEdit) data-cz-edit="eyebrow" contenteditable="true" spellcheck="false" @endif>{{ $p['eyebrow'] ?? '' }}</span>
            @endif
            @if(($p['title'] ?? '') !== '' || $czEdit)
                <h2 class="czw-illus__title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
            @endif
            @if(($p['text'] ?? '') !== '' || $czEdit)
                <p class="czw-illus__text" @if($czEdit) data-cz-edit="text" contenteditable="true" spellcheck="false" @endif>{{ $p['text'] ?? '' }}</p>
            @endif
            @if(($p['button_label'] ?? '') !== '')
                <div class="czw-illus__actions">
                    <a class="czw-btn" href="{{ $p['button_url'] ?? '#' }}"><span @if($czEdit) data-cz-edit="button_label" contenteditable="true" spellcheck="false" @endif>{{ $p['button_label'] }}</span></a>
                </div>
            @endif
            @if(($p['note'] ?? '') !== '')
                <p class="czw-illus__note" @if($czEdit) data-cz-edit="note" contenteditable="true" spellcheck="false" @endif>{{ $p['note'] ?? '' }}</p>
            @endif
        </div>
        <div class="czw-illus__stage">
            @include('page.illustration', ['variant' => $czIllusVariant])
        </div>
    </div>

@elseif($type === 'html')
    <div class="czw-page-html">{!! $p['html'] ?? '' !!}</div>
@endif
