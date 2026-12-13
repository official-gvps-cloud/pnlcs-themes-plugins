{{--
    Renders the published Cloudzy sections for the page the visitor is on.
    Included by the Cloudzy layout only when the addon is active; a page with
    no saved sections renders nothing at all.
--}}
@php
    $czRoute = request()->route()?->getName();
    $czEntry = \Modules\Addons\CloudzyStudio\Support\Pages::forRoute($czRoute);
    $czSetting = $czEntry ? \Modules\Addons\CloudzyStudio\Support\Settings::pageSetting($czEntry['key'], true) : null;
    $czSections = [];
    if ($czSetting && is_array($czSetting->sections)) {
        $czSections = array_values(array_filter($czSetting->sections, fn ($section) => is_array($section) && ! empty($section['enabled']) && ! empty($section['type'])));
    }
@endphp
@if($czEntry && $czSections !== [])
    <div class="cz-blocks" data-cloudzy-page="{{ $czEntry['key'] }}">
        @foreach($czSections as $czSection)
            @if(view()->exists('cloudzy::frontend.blocks.'.$czSection['type']))
                @include('cloudzy::frontend.blocks.'.$czSection['type'], [
                    'settings' => is_array($czSection['settings'] ?? null) ? $czSection['settings'] : [],
                    'block' => $czSection,
                ])
            @endif
        @endforeach
    </div>
@endif
