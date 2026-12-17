<div class="cz-auth__identity">
    @if(!empty($customLogo))
        <img class="cz-auth__logo" src="{{ $customLogo }}" alt="{{ company_name() }}">
    @else
        <span class="cz-auth__wordmark">{{ company_name() }}</span>
    @endif
</div>
