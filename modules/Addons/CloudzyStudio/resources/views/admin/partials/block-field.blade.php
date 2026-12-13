@php
    $type = $field['type'] ?? 'text';
    $id = 'czf-'.$index.'-'.$name;
    $inputName = 'sections['.$index.'][settings]['.$name.']';
    $value = old('sections.'.$index.'.settings.'.$name, $value);
    $wide = in_array($type, ['textarea', 'lines'], true);
@endphp
<div class="cza-field {{ $wide ? 'cza-field--wide' : '' }}">
    <label for="{{ $id }}">{{ $field['label'] ?? $name }}</label>

    @if($type === 'textarea' || $type === 'lines')
        <textarea id="{{ $id }}" name="{{ $inputName }}" rows="{{ $type === 'lines' ? 4 : 3 }}">{{ $value }}</textarea>
        @if($type === 'lines')
            <div class="cza-hint">One item per line. Use the format in the label (for example <code>Title | Description</code>).</div>
        @endif
    @elseif($type === 'select')
        <select id="{{ $id }}" name="{{ $inputName }}">
            @foreach($field['options'] ?? [] as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @elseif($type === 'toggle')
        <input type="hidden" name="{{ $inputName }}" value="0">
        <label class="cza-row" style="font-weight:500;">
            <input type="checkbox" id="{{ $id }}" name="{{ $inputName }}" value="1" @checked((bool) $value)>
            On
        </label>
    @elseif($type === 'number')
        <input id="{{ $id }}" type="number" name="{{ $inputName }}" value="{{ $value }}" min="{{ $field['min'] ?? 0 }}" max="{{ $field['max'] ?? 1000 }}">
    @elseif($type === 'image')
        <input id="{{ $id }}" type="text" name="{{ $inputName }}" value="{{ $value }}" placeholder="/themes/cloudzy/assets/... or https://...">
        <div class="cza-hint">A site-relative path or a full https URL. PNG, JPEG or WebP.</div>
    @else
        <input id="{{ $id }}" type="text" name="{{ $inputName }}" value="{{ $value }}" @if($type === 'url') placeholder="/client/store or https://..." @endif>
    @endif
</div>
