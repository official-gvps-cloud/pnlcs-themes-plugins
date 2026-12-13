<?php

namespace Modules\Addons\CloudzyStudio\Tests;

use Modules\Addons\CloudzyStudio\Support\Pages;
use PHPUnit\Framework\TestCase;

class PagesTest extends TestCase
{
    public function test_every_entry_is_complete(): void
    {
        foreach (Pages::all() as $key => $entry) {
            $this->assertSame($key, $entry['key']);
            $this->assertNotSame('', $entry['label'], $key);
            $this->assertContains($entry['area'], ['public', 'auth', 'client'], $key);
            $this->assertContains($entry['blocks'], ['full', 'promo', 'none'], $key);
            $this->assertNotEmpty($entry['match'], $key);
        }
    }

    public function test_route_families_resolve_to_the_expected_page(): void
    {
        $this->assertSame('client.services', Pages::forRoute('client.services.show')['key']);
        $this->assertSame('client.billing', Pages::forRoute('client.invoices.index')['key']);
        $this->assertSame('public.knowledgebase', Pages::forRoute('client.kb.show')['key']);
        $this->assertSame('public.store', Pages::forRoute('client.store')['key']);
        $this->assertSame('auth.login', Pages::forRoute('client.login')['key']);
        $this->assertNull(Pages::forRoute('admin.dashboard'));
        $this->assertNull(Pages::forRoute(null));
    }

    public function test_auth_pages_are_design_only(): void
    {
        foreach (Pages::grouped()['auth'] as $entry) {
            $this->assertSame('none', $entry['blocks'], $entry['key']);
        }
    }

    public function test_client_transaction_pages_never_get_structural_blocks(): void
    {
        foreach (Pages::grouped()['client'] as $entry) {
            $this->assertNotSame('full', $entry['blocks'], $entry['key']);
        }
    }
}
