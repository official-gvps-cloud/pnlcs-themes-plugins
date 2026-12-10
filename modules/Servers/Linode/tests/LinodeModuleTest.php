<?php

namespace Modules\Servers\Linode\Tests;

use App\Models\Client;
use App\Models\Product;
use App\Models\Server;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;
use Modules\Servers\Linode\LinodeModule;

/**
 * Runs inside a PNLCS install:
 *
 *   cd modules/Servers/Linode
 *   ../../../../vendor/bin/phpunit -c phpunit.xml
 *
 * Every HTTP call is faked; no Linode API token is needed.
 */
class LinodeModuleTest extends BaseTestCase
{
    use RefreshDatabase;

    private LinodeModule $module;

    private Server $server;

    private Service $service;

    public function createApplication()
    {
        $app = require dirname(__DIR__, 4).'/bootstrap/app.php';
        $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

        return $app;
    }

    /**
     * Never refresh a real database: the suite is meant for a disposable
     * testing database only.
     */
    protected function beforeRefreshingDatabase()
    {
        if (! app()->environment('testing') && config('database.default') !== 'sqlite') {
            $this->markTestSkipped('Refusing to refresh a non-testing database. Run with APP_ENV=testing.');
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->module = new LinodeModule();

        $this->server = Server::factory()->create([
            'type' => 'linode',
            'hostname' => 'api.linode.com',
            'ip_address' => '203.0.113.10',
            'access_hash' => 'test-token',
            'active' => true,
            'disabled' => false,
        ]);

        $product = Product::factory()->create([
            'server_type' => 'linode',
            'config_options' => [
                'linode_region' => 'us-east',
                'linode_type' => 'g6-standard-2',
                'linode_image' => 'linode/ubuntu24-04',
            ],
        ]);

        $this->service = Service::factory()->create([
            'client_id' => Client::factory()->create()->id,
            'product_id' => $product->id,
            'server_id' => $this->server->id,
            'domain' => 'web01.example.com',
            'status' => 'pending',
        ]);
    }

    public function test_create_provisions_an_instance_and_records_it(): void
    {
        Http::fake([
            'api.linode.com/v4/linode/instances' => Http::response([
                'id' => 123,
                'label' => 'web01-example-com',
                'region' => 'us-east',
                'type' => 'g6-standard-2',
                'image' => 'linode/ubuntu24-04',
                'status' => 'provisioning',
                'ipv4' => ['203.0.113.42', '192.168.130.10'],
                'ipv6' => '2600:3c01::/128',
                'specs' => ['disk' => 81920, 'memory' => 4096, 'vcpus' => 2, 'transfer' => 4000],
            ], 200),
        ]);

        $result = $this->module->create($this->service);

        $this->assertTrue($result['success'], $result['message']);

        Http::assertSent(function ($request) {
            $body = $request->data();

            return $request->method() === 'POST'
                && str_ends_with($request->url(), '/linode/instances')
                && $request->hasHeader('Authorization', 'Bearer test-token')
                && ($body['region'] ?? '') === 'us-east'
                && ($body['type'] ?? '') === 'g6-standard-2'
                && ($body['image'] ?? '') === 'linode/ubuntu24-04'
                && ! empty($body['root_pass'])
                && ($body['tags'] ?? []) === ['pnlcs-service-'.$this->service->id];
        });

        $this->service->refresh();
        $this->assertSame('active', $this->service->status);
        $this->assertSame('root', $this->service->username);
        $this->assertNotEmpty($this->service->password);
        $this->assertSame(123, $this->service->module_data['linode_id']);
        $this->assertSame('203.0.113.42', $this->service->module_data['linode_ipv4']);
        $this->assertSame(81920, $this->service->disk_limit);
    }

    public function test_create_is_idempotent(): void
    {
        Http::fake();

        $this->service->forceFill(['module_data' => ['linode_id' => 123]])->save();

        $result = $this->module->create($this->service);

        $this->assertTrue($result['success']);
        Http::assertNothingSent();
    }

    public function test_create_surfaces_api_validation_errors(): void
    {
        Http::fake([
            'api.linode.com/v4/linode/instances' => Http::response([
                'errors' => [['field' => 'type', 'reason' => 'Invalid type.']],
            ], 400),
        ]);

        $result = $this->module->create($this->service);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('type: Invalid type.', $result['message']);

        $this->service->refresh();
        $this->assertSame('pending', $this->service->status);
    }

    public function test_create_fails_without_a_token(): void
    {
        $this->server->forceFill(['access_hash' => ''])->save();
        Http::fake();

        $result = $this->module->create($this->service);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('API token', $result['message']);
        Http::assertNothingSent();
    }

    public function test_suspend_shuts_the_instance_down(): void
    {
        $this->withInstance();
        Http::fake([
            'api.linode.com/v4/linode/instances/123/shutdown' => Http::response([], 200),
            'api.linode.com/v4/linode/instances/123' => Http::response(['id' => 123, 'status' => 'running'], 200),
        ]);

        $result = $this->module->suspend($this->service, 'Unpaid invoice');

        $this->assertTrue($result['success'], $result['message']);
        Http::assertSent(fn ($request) => $request->method() === 'POST' && str_ends_with($request->url(), '/instances/123/shutdown'));

        $this->service->refresh();
        $this->assertSame('suspended', $this->service->status);
        $this->assertSame('Unpaid invoice', $this->service->suspension_reason);
    }

    public function test_suspend_skips_shutdown_when_already_offline(): void
    {
        $this->withInstance();
        Http::fake([
            'api.linode.com/v4/linode/instances/123' => Http::response(['id' => 123, 'status' => 'offline'], 200),
        ]);

        $result = $this->module->suspend($this->service);

        $this->assertTrue($result['success']);
        Http::assertNotSent(fn ($request) => str_ends_with($request->url(), '/shutdown'));
        $this->assertSame('suspended', $this->service->refresh()->status);
    }

    public function test_unsuspend_boots_the_instance(): void
    {
        $this->withInstance();
        $this->service->forceFill(['status' => 'suspended'])->save();

        Http::fake([
            'api.linode.com/v4/linode/instances/123/boot' => Http::response([], 200),
            'api.linode.com/v4/linode/instances/123' => Http::response(['id' => 123, 'status' => 'offline'], 200),
        ]);

        $result = $this->module->unsuspend($this->service);

        $this->assertTrue($result['success'], $result['message']);
        Http::assertSent(fn ($request) => $request->method() === 'POST' && str_ends_with($request->url(), '/instances/123/boot'));
        $this->assertSame('active', $this->service->refresh()->status);
    }

    public function test_terminate_deletes_and_clears_module_data(): void
    {
        $this->withInstance();
        Http::fake([
            'api.linode.com/v4/linode/instances/123' => Http::response([], 200),
        ]);

        $result = $this->module->terminate($this->service);

        $this->assertTrue($result['success'], $result['message']);
        Http::assertSent(fn ($request) => $request->method() === 'DELETE' && str_ends_with($request->url(), '/linode/instances/123'));

        $this->service->refresh();
        $this->assertSame('terminated', $this->service->status);
        $this->assertEmpty($this->service->module_data);
    }

    public function test_terminate_treats_a_missing_instance_as_done(): void
    {
        $this->withInstance();
        Http::fake([
            'api.linode.com/v4/linode/instances/123' => Http::response(['errors' => [['reason' => 'Not found']]], 404),
        ]);

        $result = $this->module->terminate($this->service);

        $this->assertTrue($result['success']);
        $this->assertSame('terminated', $this->service->refresh()->status);
    }

    public function test_change_package_resizes(): void
    {
        $this->withInstance();
        Http::fake([
            'api.linode.com/v4/linode/instances/123/resize' => Http::response([], 200),
        ]);

        $result = $this->module->changePackage($this->service, [
            'config_options' => ['linode_type' => 'g6-standard-4'],
        ]);

        $this->assertTrue($result['success'], $result['message']);
        Http::assertSent(function ($request) {
            $body = $request->data();

            return $request->method() === 'POST'
                && str_ends_with($request->url(), '/instances/123/resize')
                && ($body['type'] ?? '') === 'g6-standard-4'
                && ($body['migration_type'] ?? '') === 'cold';
        });
        $this->assertSame('g6-standard-4', $this->service->refresh()->module_data['linode_type']);
    }

    public function test_usage_update_refreshes_specs_and_disk_limit(): void
    {
        $this->withInstance();

        Http::fake([
            'api.linode.com/v4/linode/instances*' => Http::response([
                'data' => [[
                    'id' => 123,
                    'label' => 'web01',
                    'status' => 'running',
                    'ipv4' => ['203.0.113.42'],
                    'specs' => ['disk' => 81920, 'memory' => 4096, 'vcpus' => 2, 'transfer' => 4000],
                ]],
                'page' => 1,
                'pages' => 1,
                'results' => 1,
            ], 200),
        ]);

        $result = $this->module->usageUpdate($this->server);

        $this->assertSame(1, $result['updated']);
        $this->assertSame(0, $result['errors']);

        $this->service->refresh();
        $this->assertSame(81920, $this->service->disk_limit);
        $this->assertSame('running', $this->service->module_data['linode_status']);
        $this->assertSame(4096, $this->service->module_data['linode_specs']['memory']);
    }

    public function test_usage_update_pages_through_every_instance(): void
    {
        $this->withInstance();

        Http::fake([
            'api.linode.com/v4/linode/instances*' => Http::sequence()
                ->push([
                    'data' => [['id' => 100, 'status' => 'running', 'ipv4' => ['203.0.113.1'], 'specs' => ['disk' => 1024]]],
                    'page' => 1,
                    'pages' => 2,
                    'results' => 2,
                ], 200)
                ->push([
                    'data' => [['id' => 123, 'status' => 'running', 'ipv4' => ['203.0.113.42'], 'specs' => ['disk' => 2048]]],
                    'page' => 2,
                    'pages' => 2,
                    'results' => 2,
                ], 200),
        ]);

        $result = $this->module->usageUpdate($this->server);

        $this->assertSame(1, $result['updated']);
        $this->assertSame(2048, $this->service->refresh()->disk_limit);
        Http::assertSentCount(2);
    }

    public function test_test_connection_reports_success_and_failure(): void
    {
        Http::fake(['api.linode.com/v4/account' => Http::response(['company' => 'GVPS'], 200)]);
        $this->assertTrue($this->module->testConnection($this->server));

        Http::fake(['api.linode.com/v4/account' => Http::response(['errors' => [['reason' => 'Invalid Token']]], 401)]);
        $this->assertFalse($this->module->testConnection($this->server));
    }

    public function test_invalid_token_message_is_clear(): void
    {
        Http::fake(['api.linode.com/v4/account' => Http::response(['errors' => []], 401)]);

        $result = (new \Modules\Servers\Linode\LinodeClient('bad-token'))->get('account');

        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('invalid or expired', $result['error']);
    }

    public function test_rate_limit_is_retried_once(): void
    {
        Http::fake([
            'api.linode.com/v4/account' => Http::sequence()
                ->push([], 429, ['Retry-After' => '0'])
                ->push(['company' => 'GVPS'], 200),
        ]);

        $result = (new \Modules\Servers\Linode\LinodeClient('test-token'))->get('account');

        $this->assertTrue($result['ok']);
        Http::assertSentCount(2);
    }

    private function withInstance(int $id = 123): void
    {
        $this->service->forceFill(['module_data' => ['linode_id' => $id]])->save();
        $this->service->refresh();
    }
}
