<?php

namespace Modules\Addons\CloudzyStudio\Support;

/**
 * Full-page starter templates for the Website builder.
 *
 * Each template is a plain page document (the same shape Page::sanitize
 * accepts) assembled from section presets and widget defaults, so inserting
 * one is the exact same code path as editing by hand: sanitize on save.
 */
final class PageTemplates
{
    /**
     * @return array<string, array{label: string, description: string, accent: string, document: array<string, mixed>}>
     */
    public static function all(): array
    {
        return [
            'hosting' => [
                'label' => 'Hosting company',
                'description' => 'Hero, features, plans, steps, FAQ and a closing CTA.',
                'accent' => 'primary',
                'document' => self::document([
                    self::section('primary', 'xl', [
                        self::widget('hero', ['title' => 'Hosting that simply works', 'subtitle' => 'Fast, secure hosting with support that answers.', 'button_label' => 'View plans', 'button_url' => '/client/store', 'align' => 'center', 'variant' => 'centered']),
                        self::widget('domain-search', ['title' => '', 'subtitle' => '', 'variant' => 'compact']),
                    ]),
                    self::section('default', 'lg', [
                        self::widget('features', [
                            'title' => 'Everything you need to launch', 'subtitle' => 'A complete hosting stack, managed for you.', 'variant' => 'grid',
                            'items' => [
                                ['icon' => 'ri-flashlight-line', 'title' => 'Fast by default', 'desc' => 'NVMe storage and a tuned stack keep pages quick.'],
                                ['icon' => 'ri-shield-check-line', 'title' => 'Secure', 'desc' => 'Free SSL, firewalls and daily backups.'],
                                ['icon' => 'ri-customer-service-2-line', 'title' => 'Human support', 'desc' => 'Real people, around the clock.'],
                            ],
                        ]),
                    ]),
                    self::section('tinted', 'lg', [
                        self::widget('hosting-plans', ['title' => 'Pick your plan', 'subtitle' => 'Upgrade any time as you grow.', 'variant' => 'cards']),
                    ]),
                    self::section('default', 'lg', [
                        self::widget('steps', [
                            'title' => 'Online in minutes', 'variant' => 'default',
                            'items' => [
                                ['title' => 'Choose a plan', 'desc' => 'Pick what fits and check out.'],
                                ['title' => 'We set it up', 'desc' => 'Your account is provisioned automatically.'],
                                ['title' => 'Go live', 'desc' => 'Point your domain and publish.'],
                            ],
                        ]),
                    ]),
                    self::section('default', 'lg', [
                        self::widget('faq', [
                            'title' => 'Questions, answered', 'variant' => 'simple',
                            'items' => [
                                ['question' => 'Can I upgrade later?', 'answer' => 'Yes — plans can be changed at any time from your client area.'],
                                ['question' => 'Do you offer a money-back guarantee?', 'answer' => 'Contact support within the refund window and we will sort it out.'],
                            ],
                        ]),
                    ]),
                    self::section('primary', 'md', [
                        self::widget('cta', ['title' => 'Ready to get started?', 'subtitle' => 'Deploy your first site today.', 'button_label' => 'Create an account', 'button_url' => '/client/register', 'variant' => 'plain']),
                    ]),
                ]),
            ],
            'agency' => [
                'label' => 'Agency',
                'description' => 'Split hero, services, testimonials, stats and contact.',
                'accent' => 'accent',
                'document' => self::document([
                    self::section('default', 'xl', [
                        self::widget('hero', ['title' => 'We build brands that ship', 'subtitle' => 'Strategy, design and development under one roof.', 'button_label' => 'Start a project', 'button_url' => '/client/contact', 'align' => 'left', 'variant' => 'split']),
                    ]),
                    self::section('default', 'lg', [
                        self::widget('features', [
                            'title' => 'What we do', 'subtitle' => '', 'variant' => 'cards',
                            'items' => [
                                ['icon' => 'ri-palette-line', 'title' => 'Brand & identity', 'desc' => 'Positioning, naming and a visual system that scales.'],
                                ['icon' => 'ri-layout-4-line', 'title' => 'Product design', 'desc' => 'Interfaces people actually enjoy using.'],
                                ['icon' => 'ri-code-s-slash-line', 'title' => 'Engineering', 'desc' => 'Fast, accessible sites and apps.'],
                            ],
                        ]),
                    ]),
                    self::section('tinted', 'lg', [
                        self::widget('testimonials', [
                            'title' => 'Clients on working with us', 'variant' => 'cards',
                            'items' => [
                                ['quote' => 'They shipped faster than any team we have worked with.', 'name' => 'Sam Rivera', 'role' => 'Founder, Nimbus'],
                                ['quote' => 'The design system paid for itself in a quarter.', 'name' => 'Priya Nair', 'role' => 'Head of Product, Orbis'],
                            ],
                        ]),
                    ]),
                    self::section('default', 'md', [
                        self::widget('stats', [
                            'title' => '', 'variant' => 'row',
                            'items' => [
                                ['value' => '120+', 'label' => 'Projects shipped'],
                                ['value' => '9 yrs', 'label' => 'In business'],
                                ['value' => '4.9/5', 'label' => 'Client rating'],
                            ],
                        ]),
                    ]),
                    self::section('default', 'lg', [
                        self::widget('contact-form', ['title' => 'Tell us about your project', 'subtitle' => 'We get back within one business day.', 'button_label' => 'Send message']),
                    ]),
                ]),
            ],
            'developer' => [
                'label' => 'Developer / minimal',
                'description' => 'A clean personal page: intro, tabs, gallery, newsletter.',
                'accent' => 'neutral',
                'document' => self::document([
                    self::section('default', 'xl', [
                        self::widget('hero', ['title' => 'Hi, I build tools for the web', 'subtitle' => 'Open-source developer working on small, sharp software.', 'button_label' => 'Read the blog', 'button_url' => '/client/knowledgebase', 'align' => 'left', 'variant' => 'compact']),
                    ]),
                    self::section('default', 'lg', [
                        self::widget('tabs', [
                            'title' => 'Selected work',
                            'items' => [
                                ['title' => 'Deploykit', 'body' => 'A tiny zero-config deployment CLI used by 4k developers.'],
                                ['title' => 'Gridnote', 'body' => 'A local-first notes app with a plugin API.'],
                                ['title' => 'Shiplog', 'body' => 'Changelog generator that reads your git history.'],
                            ],
                        ]),
                    ]),
                    self::section('tinted', 'md', [
                        self::widget('newsletter', ['title' => 'Occasional updates', 'subtitle' => 'New posts and releases, no noise.', 'button_label' => 'Subscribe']),
                    ]),
                ]),
            ],
            'domains' => [
                'label' => 'Domain marketplace',
                'description' => 'Domain search front and centre, plan comparison, FAQ.',
                'accent' => 'primary',
                'document' => self::document([
                    self::section('primary', 'xl', [
                        self::widget('heading', ['text' => 'Find your next domain', 'level' => '1', 'align' => 'center']),
                        self::widget('domain-search', ['title' => '', 'subtitle' => 'Search across every extension we sell.', 'variant' => 'default']),
                    ]),
                    self::section('default', 'lg', [
                        self::widget('pricing-compare', [
                            'title' => 'Compare extensions', 'subtitle' => 'Transparent pricing, no surprises.',
                            'items' => [
                                ['plan' => '.com', 'price' => '$12 / yr', 'features' => 'Free WHOIS privacy|Free DNS|Instant setup'],
                                ['plan' => '.net', 'price' => '$14 / yr', 'features' => 'Free WHOIS privacy|Free DNS|Instant setup'],
                                ['plan' => '.io', 'price' => '$38 / yr', 'features' => 'Free WHOIS privacy|Free DNS|Premium support'],
                            ],
                        ]),
                    ]),
                    self::section('default', 'md', [
                        self::widget('faq', [
                            'title' => 'Domain questions', 'variant' => 'boxed',
                            'items' => [
                                ['question' => 'Can I transfer a domain?', 'answer' => 'Yes, transfers are free and keep the remaining registration time.'],
                                ['question' => 'Do you include DNS?', 'answer' => 'Every domain includes free DNS management.'],
                            ],
                        ]),
                    ]),
                ]),
            ],
            'startup' => [
                'label' => 'Startup launch',
                'description' => 'Punchy hero, logo strip, stats, video and testimonials.',
                'accent' => 'accent',
                'document' => self::document([
                    self::section('default', 'xl', [
                        self::widget('hero', ['title' => 'Launch your product this week', 'subtitle' => 'Everything you need to go from idea to paying customers.', 'button_label' => 'Get early access', 'button_url' => '/client/register', 'align' => 'center', 'variant' => 'centered']),
                    ]),
                    self::section('default', 'sm', [
                        self::widget('logos', ['title' => 'Backed by teams you know', 'items' => [['src' => '', 'alt' => ''], ['src' => '', 'alt' => ''], ['src' => '', 'alt' => '']]]),
                    ]),
                    self::section('tinted', 'md', [
                        self::widget('stats', [
                            'title' => '', 'variant' => 'cards',
                            'items' => [
                                ['value' => '10k', 'label' => 'Waitlist signups'],
                                ['value' => '99.9%', 'label' => 'Uptime'],
                                ['value' => '< 200ms', 'label' => 'Median response'],
                            ],
                        ]),
                    ]),
                    self::section('default', 'lg', [
                        self::widget('video', ['url' => '', 'title' => 'See it in action']),
                    ]),
                    self::section('default', 'lg', [
                        self::widget('testimonials', [
                            'title' => 'Early users say', 'variant' => 'quotes',
                            'items' => [
                                ['quote' => 'Saved us a month of setup.', 'name' => 'Jordan Lee', 'role' => 'CTO, Hatch'],
                                ['quote' => 'The onboarding is unreal.', 'name' => 'Maya Chen', 'role' => 'Founder, Depot'],
                            ],
                        ]),
                    ]),
                ]),
            ],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $sections
     * @return array<string, mixed>
     */
    private static function document(array $sections): array
    {
        foreach ($sections as $index => $section) {
            $sections[$index]['id'] = 'tpl-sec-'.$index;
            foreach ($sections[$index]['columns'] as $c => $column) {
                foreach ($column['widgets'] as $w => $widget) {
                    $sections[$index]['columns'][$c]['widgets'][$w]['id'] = 'tpl-w-'.$index.'-'.$c.'-'.$w;
                }
            }
        }

        return ['schema' => 1, 'sections' => $sections];
    }

    /**
     * @param  array<int, array<string, mixed>>  $widgets
     * @return array<string, mixed>
     */
    private static function section(string $background, string $padding, array $widgets): array
    {
        return [
            'id' => '', 'layout' => 'full', 'padding' => $padding, 'background' => $background,
            'anchor' => '', 'class' => '', 'style' => [], 'motion' => 'none', 'decor' => 'none',
            'overlap' => false, 'columns' => [['width' => 12, 'widgets' => $widgets]],
        ];
    }

    /**
     * @param  array<string, mixed>  $props
     * @return array<string, mixed>
     */
    private static function widget(string $type, array $props): array
    {
        return ['id' => '', 'type' => $type, 'props' => $props, 'style' => [], 'motion' => 'none'];
    }
}
