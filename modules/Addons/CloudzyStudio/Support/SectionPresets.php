<?php

namespace Modules\Addons\CloudzyStudio\Support;

/**
 * Ready-made sections for the Website builder's Sections tab.
 *
 * Each preset is a complete section in the same shape Page::sanitize()
 * accepts. The builder clones one, re-issues every id and inserts it at the
 * selected position; the document is then saved through the normal path.
 */
final class SectionPresets
{
    /**
     * @return array<string, array{label: string, description: string, icon: string, section: array<string, mixed>}>
     */
    public static function all(): array
    {
        return [
            'hero-domain' => [
                'label' => 'Hero + domain search',
                'description' => 'Headline, supporting line and a live domain search.',
                'icon' => 'ri-rocket-line',
                'section' => self::section('primary', 'xl', [
                    self::widget('hero', [
                        'title' => 'Hosting that simply works',
                        'subtitle' => 'Fast, secure hosting with support that answers.',
                        'button_label' => 'View plans',
                        'button_url' => '/client/store',
                        'align' => 'center',
                        'variant' => 'centered',
                    ]),
                    self::widget('domain-search', ['title' => '', 'subtitle' => '', 'variant' => 'compact']),
                ]),
            ],
            'features-grid' => [
                'label' => 'Feature grid',
                'description' => 'Three benefits with icons, titles and short copy.',
                'icon' => 'ri-layout-grid-line',
                'section' => self::section('default', 'lg', [
                    self::widget('features', [
                        'title' => 'Everything you need to launch',
                        'subtitle' => 'A complete hosting stack, managed for you.',
                        'variant' => 'grid',
                        'items' => [
                            ['icon' => 'ri-flashlight-line', 'title' => 'Fast by default', 'desc' => 'NVMe storage and a tuned stack keep pages quick.'],
                            ['icon' => 'ri-shield-check-line', 'title' => 'Secure', 'desc' => 'Free SSL, firewalls and daily backups.'],
                            ['icon' => 'ri-customer-service-2-line', 'title' => 'Human support', 'desc' => 'Real people, around the clock.'],
                        ],
                    ]),
                ]),
            ],
            'plans' => [
                'label' => 'Hosting plans',
                'description' => 'Your live product catalogue as plan cards.',
                'icon' => 'ri-price-tag-3-line',
                'section' => self::section('tinted', 'lg', [
                    self::widget('hosting-plans', ['title' => 'Pick your plan', 'subtitle' => 'Upgrade any time as you grow.', 'variant' => 'cards']),
                ]),
            ],
            'steps' => [
                'label' => 'Three steps',
                'description' => 'How it works, as numbered steps.',
                'icon' => 'ri-list-ordered',
                'section' => self::section('default', 'lg', [
                    self::widget('steps', [
                        'title' => 'Online in minutes',
                        'variant' => 'default',
                        'items' => [
                            ['title' => 'Choose a plan', 'desc' => 'Pick what fits and check out.'],
                            ['title' => 'We set it up', 'desc' => 'Your account is provisioned automatically.'],
                            ['title' => 'Go live', 'desc' => 'Point your domain and publish.'],
                        ],
                    ]),
                ]),
            ],
            'faq' => [
                'label' => 'FAQ',
                'description' => 'Common questions in an accordion.',
                'icon' => 'ri-question-line',
                'section' => self::section('default', 'lg', [
                    self::widget('faq', [
                        'title' => 'Questions, answered',
                        'variant' => 'simple',
                        'items' => [
                            ['question' => 'Can I upgrade later?', 'answer' => 'Yes — plans can be changed at any time from your client area.'],
                            ['question' => 'Do you offer a money-back guarantee?', 'answer' => 'Contact support within the refund window and we will sort it out.'],
                            ['question' => 'Is SSL included?', 'answer' => 'Free SSL is included with every hosting plan.'],
                        ],
                    ]),
                ]),
            ],
            'cta' => [
                'label' => 'Call to action',
                'description' => 'A closing banner with one button.',
                'icon' => 'ri-megaphone-line',
                'section' => self::section('primary', 'md', [
                    self::widget('cta', [
                        'title' => 'Ready to get started?',
                        'subtitle' => 'Deploy your first site today.',
                        'button_label' => 'Create an account',
                        'button_url' => '/client/register',
                        'variant' => 'plain',
                    ]),
                ]),
            ],
            'testimonials' => [
                'label' => 'Testimonial wall',
                'description' => 'Social proof in cards.',
                'icon' => 'ri-double-quotes-l',
                'section' => self::section('tinted', 'lg', [
                    self::widget('testimonials', [
                        'title' => 'Loved by growing teams',
                        'variant' => 'cards',
                        'items' => [
                            ['quote' => 'Fast hosting and faster support. Migration took minutes.', 'name' => 'Ana Kowalski', 'role' => 'CTO, Brightlane'],
                            ['quote' => 'We moved three sites and cut our bill in half.', 'name' => 'Dev Patel', 'role' => 'Owner, Studio Nine'],
                            ['quote' => 'Uptime has been flawless for two years.', 'name' => 'Mary Okafor', 'role' => 'Lead Dev, Keel'],
                        ],
                    ]),
                ]),
            ],
            'stats' => [
                'label' => 'Stats band',
                'description' => 'Big numbers to build trust.',
                'icon' => 'ri-bar-chart-line',
                'section' => self::section('dark', 'md', [
                    self::widget('stats', [
                        'title' => '',
                        'variant' => 'row',
                        'items' => [
                            ['value' => '99.98%', 'label' => 'Uptime'],
                            ['value' => '12k+', 'label' => 'Sites hosted'],
                            ['value' => '4.9/5', 'label' => 'Support rating'],
                        ],
                    ]),
                ]),
            ],
            'media-text' => [
                'label' => 'Two-column media + text',
                'description' => 'Image on one side, copy and a button on the other.',
                'icon' => 'ri-layout-row-line',
                'section' => [
                    'id' => 'preset-section',
                    'layout' => 'half',
                    'padding' => 'lg',
                    'background' => 'default',
                    'anchor' => '',
                    'class' => '',
                    'style' => [],
                    'columns' => [
                        ['width' => 6, 'widgets' => [
                            self::widget('heading', ['text' => 'Built for speed', 'level' => '2', 'align' => 'left']),
                            self::widget('text', ['text' => 'Every plan runs on NVMe storage with a tuned web stack, so your pages load fast out of the box.', 'align' => 'left']),
                            self::widget('button', ['label' => 'See what is included', 'url' => '/client/store', 'style' => 'ghost', 'align' => 'left']),
                        ]],
                        ['width' => 6, 'widgets' => [
                            self::widget('image', ['src' => '', 'alt' => 'Dashboard preview']),
                        ]],
                    ],
                ],
            ],
            'logo-strip' => [
                'label' => 'Logo strip',
                'description' => 'Add partner or customer logos in a single row.',
                'icon' => 'ri-building-2-line',
                'section' => self::section('default', 'md', [
                    self::widget('logos', [
                        'title' => 'Customers and partners',
                        'items' => [],
                    ]),
                ]),
            ],
            'gallery' => [
                'label' => 'Image gallery',
                'description' => 'A responsive gallery with images you choose.',
                'icon' => 'ri-gallery-line',
                'section' => self::section('default', 'lg', [
                    self::widget('gallery', [
                        'title' => 'Gallery',
                        'cols' => '3',
                        'items' => [],
                    ]),
                ]),
            ],
            'video-feature' => [
                'label' => 'Video feature',
                'description' => 'Copy and a YouTube or Vimeo video side by side.',
                'icon' => 'ri-play-circle-line',
                'section' => [
                    'id' => 'preset-section',
                    'layout' => 'half',
                    'padding' => 'lg',
                    'background' => 'default',
                    'anchor' => '',
                    'class' => '',
                    'style' => [],
                    'columns' => [
                        ['width' => 6, 'widgets' => [
                            self::widget('heading', ['text' => 'See how it works', 'level' => '2', 'align' => 'left']),
                            self::widget('text', ['text' => 'Add a short introduction to your video.', 'align' => 'left']),
                        ]],
                        ['width' => 6, 'widgets' => [
                            self::widget('video', ['url' => '', 'title' => '']),
                        ]],
                    ],
                ],
            ],
            'contact-info' => [
                'label' => 'Contact and information',
                'description' => 'Introductory copy beside the PNLCS contact form.',
                'icon' => 'ri-customer-service-2-line',
                'section' => [
                    'id' => 'preset-section',
                    'layout' => 'half',
                    'padding' => 'lg',
                    'background' => 'tinted',
                    'anchor' => '',
                    'class' => '',
                    'style' => [],
                    'columns' => [
                        ['width' => 6, 'widgets' => [
                            self::widget('heading', ['text' => 'Talk to our team', 'level' => '2', 'align' => 'left']),
                            self::widget('text', ['text' => 'Have a question about a plan? Send a message using the form.', 'align' => 'left']),
                        ]],
                        ['width' => 6, 'widgets' => [
                            self::widget('contact-form', [
                                'title' => 'Contact us',
                                'subtitle' => '',
                                'button_label' => 'Send message',
                            ]),
                        ]],
                    ],
                ],
            ],
            'pricing-compare' => [
                'label' => 'Pricing comparison',
                'description' => 'Plans side by side with feature lists.',
                'icon' => 'ri-table-line',
                'section' => self::section('default', 'lg', [
                    self::widget('pricing-compare', [
                        'title' => 'Compare plans',
                        'subtitle' => 'Everything you get at each tier.',
                        'items' => [
                            ['plan' => 'Starter', 'price' => '$4 / mo', 'features' => '10 GB SSD|1 website|Free SSL'],
                            ['plan' => 'Business', 'price' => '$12 / mo', 'features' => '100 GB SSD|10 websites|Free SSL|Daily backups'],
                            ['plan' => 'Scale', 'price' => '$29 / mo', 'features' => 'Unlimited sites|Priority support|Staging'],
                        ],
                    ]),
                ]),
            ],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $widgets
     * @return array<string, mixed>
     */
    private static function section(string $background, string $padding, array $widgets): array
    {
        return [
            'id' => 'preset-section',
            'layout' => 'full',
            'padding' => $padding,
            'background' => $background,
            'anchor' => '',
            'class' => '',
            'style' => [],
            'columns' => [['width' => 12, 'widgets' => $widgets]],
        ];
    }

    /**
     * @param  array<string, mixed>  $props
     * @return array<string, mixed>
     */
    private static function widget(string $type, array $props): array
    {
        return ['id' => 'preset-'.$type, 'type' => $type, 'props' => $props, 'style' => []];
    }
}
