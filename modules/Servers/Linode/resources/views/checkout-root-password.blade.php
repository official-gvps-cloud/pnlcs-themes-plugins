{{-- Mask the root-password custom field on its own, independently of the
     checkout wizard: the wizard returns early on themes or forms it does not
     recognise, and without JavaScript the field must still not be shown in
     clear text. The hook already removed the repopulated value. --}}
@if($rootPasswordIds !== [])
<style>
@foreach($rootPasswordIds as $id)
#custom_field_{{ $id }}{-webkit-text-security:disc}
@endforeach
</style>
<script>
(function () {
    var ids = @json($rootPasswordIds);
    // The inputs start as text (the core partial has no password type) and
    // are masked here, once. The wizard's own enhancement may run before or
    // after this and offers a Show button that flips type back to text, so
    // nothing may re-mask afterwards: the observer stops as soon as every
    // field has been seen masked, and a field the customer revealed stays
    // revealed. Without JavaScript the CSS disc rule above still hides the
    // value.
    var pending = {};
    ids.forEach(function (id) { pending[id] = true; });

    function mask() {
        Object.keys(pending).forEach(function (id) {
            var input = document.getElementById('custom_field_' + id);
            if (input && input.tagName === 'INPUT' && input.type !== 'password') {
                input.type = 'password';
                input.autocomplete = 'new-password';
                // The stylesheet disc rule above is the no-JS fallback; the
                // same mask is also set inline so the checkout wizard's Show
                // toggle has exactly one property to flip: flipping type
                // alone is not enough while -webkit-text-security applies.
                input.style.webkitTextSecurity = 'disc';
            }
            if (input && input.tagName === 'INPUT') {
                delete pending[id];
            }
        });
        return Object.keys(pending).length === 0;
    }

    function watch() {
        if (!window.MutationObserver || !document.documentElement) {
            return;
        }
        var observer = new MutationObserver(function () {
            if (mask()) {
                observer.disconnect();
            }
        });
        observer.observe(document.documentElement, {childList: true, subtree: true});
        // The fields are normally already in the form: one settle pass, then
        // stop watching entirely so a Show click is never undone.
        document.addEventListener('DOMContentLoaded', function () {
            if (mask()) {
                observer.disconnect();
            }
        });
    }

    if (!mask()) {
        watch();
    }
})();
</script>
@endif
