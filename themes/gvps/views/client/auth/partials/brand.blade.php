{{-- GVPS auth brand: custom logo / addon logo / shop name. --}}
<div class="gvps-auth-brand">
    @if(!empty($customLogo))
    <img src="{{ $customLogo }}" alt="{{ company_name() }}">
    @else
    <img class="gvps-logo-img" alt="{{ company_name() }}" hidden>
    <h1>{{ company_name() }}</h1>
    @endif
</div>
