{{-- The page body, shared by the sidebar and the topbar layouts: flash
     messages, the verification and withdrawal banners, the page itself, and
     the footer. The caller provides the wrapping containers. --}}
<main class="pn-main" id="main-content">
    @if(session("success"))
        <div class="pn-alert pn-alert-success">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session("success") }}
        </div>
    @endif
    @if(session("error"))
        <div class="pn-alert pn-alert-error">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session("error") }}
        </div>
    @endif
    {{-- Validation errors. Only the flash keys were drawn here once, so every
         refused form bounced back with no explanation at all. --}}
    @if($errors->any())
        <div class="pn-alert pn-alert-error">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div>
                @foreach($errors->all() as $validationError)
                    <div>{{ $validationError }}</div>
                @endforeach
            </div>
        </div>
    @endif
    @if(session("info"))
        <div class="pn-alert pn-alert-info">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session("info") }}
        </div>
    @endif
    @if(session("warning"))
        <div class="pn-alert pn-alert-warning">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            {{ session("warning") }}
        </div>
    @endif

    {{-- Standing reminder for an address that was never proved. Not on the
         verification pages themselves, where it would only repeat what the
         page already says. --}}
    @if(auth()->check()
        && \App\Http\Controllers\Client\EmailVerificationController::required()
        && ! auth()->user()->hasVerifiedEmail()
        && ! request()->routeIs('client.verification.*'))
        <div class="pn-alert pn-alert-warning">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>
                {{ __('client.email_verify.banner', ['email' => auth()->user()->email]) }}
                <a href="{{ route('client.verification.notice') }}" style="text-decoration:underline;font-weight:600;">{{ __('client.email_verify.banner_link') }}</a>
            </span>
        </div>
    @endif

    {{-- A private customer's online withdrawal, always in view for 14 days
         from each order while OnlineWithdrawal is on (WithdrawalController). --}}
    @auth
        @foreach(app(\App\Http\Controllers\Client\WithdrawalController::class)->openOrders() as $withdrawable)
            <div class="pn-alert pn-alert-info">
                <span>
                    {{ __('client.withdrawal.banner', ['order' => $withdrawable->order_num, 'date' => $withdrawable->created_at->format(date_fmt()), 'until' => $withdrawable->created_at->copy()->addDays(\App\Http\Controllers\Client\WithdrawalController::DAYS)->format(date_fmt())]) }}
                    <a href="{{ route('client.withdrawal.show', $withdrawable) }}" style="text-decoration:underline;font-weight:600;">{{ __('client.withdrawal.link') }}</a>
                </span>
            </div>
        @endforeach
    @endauth

    @yield("content")
    @if(request()->routeIs('client.store') && isset($groups))
        {{-- PNLCS 1.38 prints just the name. Reuse the groups already loaded
             by the controller, preserving the core cards and checkout links. --}}
        <template id="cz-store-headings">
            @foreach($groups as $group)
                <div data-group-name="{{ $group->name }}">
                    @if(filled($group->headline))
                        <p style="font-size:15px;font-weight:600;color:var(--cz-heading);margin:0 0 6px;overflow-wrap:anywhere">{{ $group->headline }}</p>
                    @endif
                    @if(filled($group->tagline))
                        <p style="font-size:14px;color:var(--cz-muted);margin:0 0 6px;overflow-wrap:anywhere">{{ $group->tagline }}</p>
                    @endif
                </div>
            @endforeach
        </template>
        <script>
        (() => {
            const template = document.getElementById('cz-store-headings');
            const headings = template.content.children;
            template.parentElement.querySelectorAll(':scope > .mb-24 > h2').forEach((title, index) => {
                const copy = headings[index];
                if (!copy?.childElementCount || title.textContent.trim() !== copy.dataset.groupName.trim()) return;
                const block = copy.cloneNode(true);
                block.style.marginBottom = '16px';
                title.after(block);
            });
        })();
        </script>
    @endif
</main>

<footer class="pn-footer">
    <span>&copy; {{ date("Y") }} {{ company_name() }}. {{ __('client.footer.all_rights_reserved') }}</span>
    <span class="pn-footer__sep">&nbsp;&middot;&nbsp;</span>
    <a href="{{ route("client.contact") }}">{{ __('client.nav.contact') }}</a>
    <span class="pn-footer__sep">&nbsp;&middot;&nbsp;</span>
    <a href="{{ route("client.announcements.index") }}">{{ __('client.nav.announcements') }}</a>
    @if(kb_enabled())
    <span class="pn-footer__sep">&nbsp;&middot;&nbsp;</span>
    <a href="{{ route("client.kb.index") }}">{{ __('client.nav.knowledge_base') }}</a>
    @endif
</footer>
