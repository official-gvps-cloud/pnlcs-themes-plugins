<?php

namespace Modules\Addons\CloudzyStudio\Support;

use Illuminate\Support\Str;

/**
 * The pages Cloudzy Studio knows about, keyed by route name rather than URL.
 * A family entry (client.services) covers every sub-route, so the editor stays
 * short and a setting follows the visitor as they move inside a section.
 *
 * `blocks` is the safety boundary:
 *   full  - the structured section editor is available
 *   promo - only non-structural promo/help blocks on a transactional page
 *   none  - design and layout only; the page owns its forms and flow
 */
class Pages
{
    /**
     * @return array<string, array{key: string, label: string, area: string, match: array<int, string>, blocks: string, description: string, preview: ?string}>
     */
    public static function all(): array
    {
        $entries = [
            'public.home' => [
                'label' => 'Home page',
                'area' => 'public',
                'match' => ['home'],
                'blocks' => 'full',
                'description' => 'The public landing page. Its sections are also managed by PNLCS under Setup → Appearance → Homepage Builder.',
                'preview' => 'home',
            ],
            'public.about' => [
                'label' => 'About us',
                'area' => 'public',
                'match' => ['pages.about'],
                'blocks' => 'full',
                'description' => 'The public About page.',
                'preview' => 'pages.about',
            ],
            'public.legal' => [
                'label' => 'Legal documents',
                'area' => 'public',
                'match' => ['legal.index', 'legal.show'],
                'blocks' => 'none',
                'description' => 'Terms, privacy and the other legal documents. Content is controlled by PNLCS.',
                'preview' => 'legal.index',
            ],
            'public.knowledgebase' => [
                'label' => 'Knowledge base',
                'area' => 'public',
                'match' => ['client.kb.*'],
                'blocks' => 'full',
                'description' => 'Public help articles.',
                'preview' => 'client.kb.index',
            ],
            'public.announcements' => [
                'label' => 'Announcements',
                'area' => 'public',
                'match' => ['client.announcements.*'],
                'blocks' => 'full',
                'description' => 'Public announcements and their articles.',
                'preview' => 'client.announcements.index',
            ],
            'public.contact' => [
                'label' => 'Contact',
                'area' => 'public',
                'match' => ['client.contact'],
                'blocks' => 'full',
                'description' => 'The public contact page.',
                'preview' => 'client.contact',
            ],
            'public.domain-search' => [
                'label' => 'Domain search & pricing',
                'area' => 'public',
                'match' => ['client.domain.search', 'client.domain.pricing'],
                'blocks' => 'full',
                'description' => 'Domain lookup and the TLD price table.',
                'preview' => 'client.domain.search',
            ],
            'public.store' => [
                'label' => 'Store',
                'area' => 'public',
                'match' => ['client.store', 'client.store.configure'],
                'blocks' => 'full',
                'description' => 'The product catalogue and a product’s configuration page.',
                'preview' => 'client.store',
            ],
            'public.network-status' => [
                'label' => 'Network status',
                'area' => 'public',
                'match' => ['client.network-status'],
                'blocks' => 'full',
                'description' => 'The public status page.',
                'preview' => 'client.network-status',
            ],
            'public.cart' => [
                'label' => 'Cart',
                'area' => 'public',
                'match' => ['client.cart.index', 'client.cart.checkout'],
                'blocks' => 'none',
                'description' => 'Cart and checkout. Design only; the order flow is PNLCS’s.',
                'preview' => 'client.cart.index',
            ],
            'auth.login' => [
                'label' => 'Sign in',
                'area' => 'auth',
                'match' => ['client.login', 'client.login.submit'],
                'blocks' => 'none',
                'description' => 'The customer sign-in page.',
                'preview' => 'client.login',
            ],
            'auth.register' => [
                'label' => 'Create account',
                'area' => 'auth',
                'match' => ['client.register', 'client.register.submit'],
                'blocks' => 'none',
                'description' => 'The customer sign-up page.',
                'preview' => 'client.register',
            ],
            'auth.password' => [
                'label' => 'Password reset',
                'area' => 'auth',
                'match' => ['client.password.request', 'client.password.email', 'client.password.reset', 'client.password.update.reset'],
                'blocks' => 'none',
                'description' => 'Forgot-password and reset forms.',
                'preview' => 'client.password.request',
            ],
            'auth.two-factor' => [
                'label' => 'Two-factor challenge',
                'area' => 'auth',
                'match' => ['client.2fa.verify', 'client.2fa.verify.submit'],
                'blocks' => 'none',
                'description' => 'The one-time-code page.',
                'preview' => 'client.2fa.verify',
            ],
            'auth.invite' => [
                'label' => 'Account invite',
                'area' => 'auth',
                'match' => ['client.invite.show', 'client.invite.accept'],
                'blocks' => 'none',
                'description' => 'Accepting an invitation to a client account.',
                'preview' => 'client.invite.show',
            ],
            'client.dashboard' => [
                'label' => 'Dashboard',
                'area' => 'client',
                'match' => ['client.home'],
                'blocks' => 'promo',
                'description' => 'The customer’s home in the portal.',
                'preview' => 'client.home',
            ],
            'client.services' => [
                'label' => 'Services',
                'area' => 'client',
                'match' => ['client.services.*'],
                'blocks' => 'promo',
                'description' => 'Service list and every service management screen.',
                'preview' => 'client.services.index',
            ],
            'client.domains' => [
                'label' => 'Domains',
                'area' => 'client',
                'match' => ['client.domains.*'],
                'blocks' => 'promo',
                'description' => 'Domain list and domain management.',
                'preview' => 'client.domains.index',
            ],
            'client.billing' => [
                'label' => 'Billing',
                'area' => 'client',
                'match' => ['client.invoices.*', 'client.quotes.*', 'client.funds.*', 'client.payment-methods.*', 'client.emails.*'],
                'blocks' => 'promo',
                'description' => 'Invoices, quotes, credit, payment methods and email history.',
                'preview' => 'client.invoices.index',
            ],
            'client.support' => [
                'label' => 'Support',
                'area' => 'client',
                'match' => ['client.tickets.*', 'client.downloads.*'],
                'blocks' => 'promo',
                'description' => 'Tickets and downloads.',
                'preview' => 'client.tickets.index',
            ],
            'client.ssl' => [
                'label' => 'SSL certificates',
                'area' => 'client',
                'match' => ['client.ssl.*'],
                'blocks' => 'promo',
                'description' => 'Certificate list and certificate screens.',
                'preview' => 'client.ssl.index',
            ],
            'client.account' => [
                'label' => 'Account',
                'area' => 'client',
                'match' => ['client.account.*', 'client.affiliates.*'],
                'blocks' => 'promo',
                'description' => 'Profile, security, contacts, sub-users and affiliates.',
                'preview' => 'client.account.profile',
            ],
        ];

        // The SSL marketing page is a public page but has no preview route
        // without a certificate; design only.
        $entries['public.ssl'] = [
            'label' => 'SSL page',
            'area' => 'public',
            'match' => ['pages.ssl'],
            'blocks' => 'none',
            'description' => 'The public SSL information page.',
            'preview' => 'pages.ssl',
        ];

        $out = [];
        foreach ($entries as $key => $entry) {
            $out[$key] = ['key' => $key] + $entry;
        }

        return $out;
    }

    /**
     * @return array<string, array{key: string, label: string, area: string, match: array<int, string>, blocks: string, description: string, preview: ?string}>|null
     */
    public static function find(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    /**
     * @return array{key: string, label: string, area: string, match: array<int, string>, blocks: string, description: string, preview: ?string}|null
     */
    public static function forRoute(?string $routeName): ?array
    {
        if (! $routeName) {
            return null;
        }

        foreach (self::all() as $entry) {
            foreach ($entry['match'] as $pattern) {
                if (Str::is($pattern, $routeName)) {
                    return $entry;
                }
            }
        }

        return null;
    }

    /**
     * @return array<string, array<int, array{key: string, label: string, area: string, match: array<int, string>, blocks: string, description: string, preview: ?string}>>
     */
    public static function grouped(): array
    {
        $groups = ['public' => [], 'auth' => [], 'client' => []];
        foreach (self::all() as $entry) {
            $groups[$entry['area']][] = $entry;
        }

        return $groups;
    }

    /**
     * @return array<int, string>
     */
    public static function keys(): array
    {
        return array_keys(self::all());
    }

    public static function areaLabel(string $area): string
    {
        return match ($area) {
            'public' => 'Public site',
            'auth' => 'Sign-in & account access',
            'client' => 'Customer portal',
            default => ucfirst($area),
        };
    }
}
