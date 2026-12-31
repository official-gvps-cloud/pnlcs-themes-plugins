{{-- Cloudzy theme override for PNLCS's custom-body email frame
     (`emails.custom`, rendered by ApplyEmailTemplate for templates whose
     body the operator changed). PNLCS passes only `$body` (ALREADY MERGED
     with the customer's data) and `$companyName`; the brand frame comes
     from Cloudzy Studio's resolved light tokens and Studio logo when the
     addon is active, with PNLCS's own logo/text fallbacks when it is not.

     The merged body is NEVER parsed as EmailBlocks markup: a customer value
     such as a ticket message containing `[Verify](https://evil.example)`
     would become a real link. Instead EmailRenderContext captured the
     operator's UNMERGED template at MessageSending; its render() checks the
     body PNLCS passed is exactly the merge of that template and, only then,
     parses the operator's markdown first and substitutes the values after
     inside the already-parsed blocks (parse-then-substitute). It returns null
     when the addon is not active, nothing was captured, or the body does not
     match; the fallback below then keeps core's exact operations (escape,
     then nl2br, blank-line paragraphs), so no template or merge value can
     become raw HTML or injected markup in a recipient's inbox. Inline styles
     only: email clients do not support CSS variables or external stylesheets.
     --}}
@php
    $czCompany = trim((string) ($companyName ?? ''));
    if ($czCompany === '') {
        $czCompany = function_exists('company_name') ? (string) company_name() : 'PNLCS';
    }

    $czTokens = [];
    $czLogo = '';
    if (class_exists(\Modules\Addons\CloudzyStudio\Support\Theme::class)) {
        try {
            $czViewModel = \Modules\Addons\CloudzyStudio\Support\Theme::viewModel(null);
            if (is_array($czViewModel)) {
                $czTokens = is_array($czViewModel['tokens']['light'] ?? null) ? $czViewModel['tokens']['light'] : [];
                $czLogo = trim((string) ($czViewModel['branding']['logo_url'] ?? ''));
            }
        } catch (\Throwable) {
            $czTokens = [];
        }
    }

    $czColor = static function (string $key, string $fallback) use ($czTokens): string {
        $value = $czTokens[$key] ?? '';
        if (is_string($value) && $value !== '') {
            if (class_exists(\Modules\Addons\CloudzyStudio\Support\Palette::class)) {
                $hex = \Modules\Addons\CloudzyStudio\Support\Palette::normalize($value);
                if ($hex !== null) {
                    return $hex;
                }
            }
            if (preg_match('/^#[0-9a-fA-F]{3,6}$/', $value) === 1) {
                return $value;
            }
        }

        return $fallback;
    };

    $czPrimary = $czColor('primary', '#2062c4');
    $czHeading = $czColor('heading_color', '#111822');
    $czText = $czColor('text_color', '#171f2b');
    $czMuted = $czColor('muted_color', '#5a687c');
    $czLine = $czColor('border_color', '#e0e4eb');
    $czCard = $czColor('card_bg', '#ffffff');
    $czSurface = $czColor('body_bg', '#f5f7f9');

    $czFont = trim((string) ($czTokens['font_family'] ?? ''));
    if ($czFont === '' || strlen($czFont) > 200
        || preg_match('/^[A-Za-z0-9 ,\'"_-]+$/', $czFont) !== 1
        || substr_count($czFont, "'") % 2 !== 0
        || substr_count($czFont, '"') % 2 !== 0) {
        $czFont = 'Arial, sans-serif';
    }

    if ($czLogo === '') {
        try {
            $czCoreLogo = trim((string) \App\Models\Setting::get('custom_logo_path', ''));
            if (str_starts_with($czCoreLogo, '/branding/') && ! str_contains($czCoreLogo, '..')) {
                $czLogo = function_exists('asset') ? asset(ltrim($czCoreLogo, '/')) : url(ltrim($czCoreLogo, '/'));
            }
        } catch (\Throwable) {
            $czCoreLogo = '';
        }
    }

    $czBody = (string) ($body ?? '');
    $czBlockStyle = ['primary' => $czPrimary, 'heading' => $czHeading, 'text' => $czText, 'line' => $czLine, 'font' => $czFont];
    $czBodyHtml = null;
    if (class_exists(\Modules\Addons\CloudzyStudio\Support\EmailRenderContext::class)) {
        try {
            $czBodyHtml = \Modules\Addons\CloudzyStudio\Support\EmailRenderContext::render($czBody, $czBlockStyle);
        } catch (\Throwable) {
            $czBodyHtml = null;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $czCompany }}</title>
</head>
<body style="margin:0;padding:28px 14px 40px;background:{{ $czSurface }};color:{{ $czText }};font-family:{{ $czFont }};font-size:15px;line-height:1.6;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;background:{{ $czSurface }};">
<tr>
<td align="center" style="padding:0;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse;">
<tr>
<td style="padding:0 4px 16px;text-align:left;">
@if($czLogo !== '')
<img src="{{ $czLogo }}" alt="" style="max-height:30px;max-width:180px;vertical-align:middle;margin-right:10px;border:0;display:inline-block;">
@endif
<span style="font-family:{{ $czFont }};font-size:16px;font-weight:700;color:{{ $czHeading }};vertical-align:middle;">{{ $czCompany }}</span>
</td>
</tr>
<tr>
<td style="background:{{ $czCard }};border:1px solid {{ $czLine }};border-radius:10px;overflow:hidden;">
<div style="height:4px;line-height:4px;font-size:0;background:{{ $czPrimary }};">&nbsp;</div>
<div style="padding:24px 26px 28px;font-family:{{ $czFont }};font-size:15px;line-height:1.6;color:{{ $czText }};">
<h2 style="color:{{ $czPrimary }};font-family:{{ $czFont }};font-size:18px;line-height:1.35;font-weight:700;margin:0 0 16px;">{{ $czCompany }}</h2>
@if($czBodyHtml !== null)
{!! $czBodyHtml !!}
@else
@foreach(preg_split('/\n{2,}/', trim($czBody)) ?: [] as $czParagraph)
<p style="line-height:1.6;margin:0 0 14px;font-family:{{ $czFont }};font-size:15px;color:{{ $czText }};">{!! nl2br(e($czParagraph), false) !!}</p>
@endforeach
@endif
</div>
</td>
</tr>
<tr>
<td style="padding:14px 4px 0;text-align:center;font-family:{{ $czFont }};font-size:12px;line-height:1.5;color:{{ $czMuted }};">
{{ $czCompany }}
</td>
</tr>
</table>
</td>
</tr>
</table>
</body>
</html>
