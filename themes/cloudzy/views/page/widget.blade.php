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
        @if(($p['title'] ?? '') !== '' || $czEdit)
            <h1 class="czw-page-hero__title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h1>
        @endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)
            <p class="czw-page-hero__sub" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>
        @endif
        @if(($p['button_label'] ?? '') !== '')
            <a class="czw-btn" href="{{ $p['button_url'] ?? '#' }}"><span @if($czEdit) data-cz-edit="button_label" contenteditable="true" spellcheck="false" @endif>{{ $p['button_label'] }}</span></a>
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
    @if(($p['title'] ?? '') !== '' || $czEdit)
        <h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
    @endif
    <div class="faq faq--{{ $variant !== '' ? $variant : 'simple' }}" style="max-width:760px;margin:24px auto 0;">
        @foreach(($p['items'] ?? []) as $item)
            <div class="faq__item">
                <button type="button" class="faq__question" @if($czEdit) data-cz-edit="items.{{ $loop->index }}.question" contenteditable="true" spellcheck="false" @endif>{{ $item['question'] ?? '' }}</button>
                <div class="faq__answer" @if($czEdit) data-cz-edit="items.{{ $loop->index }}.answer" contenteditable="true" spellcheck="false" @endif>{{ $item['answer'] ?? '' }}</div>
            </div>
        @endforeach
    </div>

@elseif($type === 'cta')
    <div class="czw-page-cta czw-page-cta--{{ $variant !== '' ? $variant : 'banner' }}" style="text-align:center;">
        @if(($p['title'] ?? '') !== '' || $czEdit)
            <h2 class="czw-page-cta__title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>
        @endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)
            <p class="czw-page-cta__sub" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>
        @endif
        @if(($p['button_label'] ?? '') !== '')
            <a class="czw-btn" href="{{ $p['button_url'] ?? '#' }}"><span @if($czEdit) data-cz-edit="button_label" contenteditable="true" spellcheck="false" @endif>{{ $p['button_label'] }}</span></a>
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
    <div class="czw-page-embed czw-page-embed--domain czw-page-embed--{{ $variant !== '' ? $variant : 'default' }}">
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
    <div class="czw-page-embed czw-page-embed--plans">
        @if(($p['title'] ?? '') !== '' || $czEdit)<h2 class="section-title" @if($czEdit) data-cz-edit="title" contenteditable="true" spellcheck="false" @endif>{{ $p['title'] ?? '' }}</h2>@endif
        @if(($p['subtitle'] ?? '') !== '' || $czEdit)<p class="section-subtitle" @if($czEdit) data-cz-edit="subtitle" contenteditable="true" spellcheck="false" @endif>{{ $p['subtitle'] ?? '' }}</p>@endif
        <div class="czw-page-plans czw-page-plans--{{ $variant !== '' ? $variant : 'cards' }}">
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
    @if(($p['title'] ?? '') !== '' || $czEdit)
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
            <label for="cz-contact-name">Your name</label>
            <input id="cz-contact-name" type="text" name="name" value="{{ old('name', auth()->user()?->full_name) }}" maxlength="100" autocomplete="name" required>
            <label for="cz-contact-email">Email address</label>
            <input id="cz-contact-email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" maxlength="200" autocomplete="email" required>
            <label for="cz-contact-department">Department</label>
            <select id="cz-contact-department" name="department_id" required>
                <option value="">Select a department</option>
                @foreach($czContactDepartments as $department)
                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->localizedName() }}</option>
                @endforeach
            </select>
            <label for="cz-contact-subject">Subject</label>
            <input id="cz-contact-subject" type="text" name="subject" value="{{ old('subject') }}" maxlength="200" required>
            <label for="cz-contact-message">Message</label>
            <textarea id="cz-contact-message" name="message" rows="5" maxlength="5000" required>{{ old('message') }}</textarea>
            <div class="czw-form-honeypot" aria-hidden="true">
                <label for="cz-contact-website">Leave this field empty</label>
                <input id="cz-contact-website" type="text" name="website_url" tabindex="-1" autocomplete="off">
            </div>
            @unless($czEdit)
                @include('client.partials.recaptcha', ['form' => 'contact'])
            @endunless
            <button type="submit" class="czw-btn">{{ $p['button_label'] ?? 'Send message' }}</button>
        </form>
    </div>

@elseif($type === 'newsletter')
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
                <label for="cz-newsletter-email">Email address</label>
                <input id="cz-newsletter-email" type="email" name="email" placeholder="you@example.com" autocomplete="email" required>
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

@elseif($type === 'html')
    <div class="czw-page-html">{!! $p['html'] ?? '' !!}</div>
@endif
