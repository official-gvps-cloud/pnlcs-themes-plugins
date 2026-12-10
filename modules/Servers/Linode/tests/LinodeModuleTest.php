<?php

namespace Modules\Servers\Linode\Tests;

use App\Models\Client;
use App\Models\ModuleLog;
use App\Models\Product;
use App\Models\Server;
use App\Models\Service;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Blade;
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
            'settings' => [
                'default_region' => 'us-east',
                'default_type' => 'g6-nanode-1',
                'default_image' => 'linode/ubuntu24.04',
            ],
        ]);

        $product = Product::factory()->create([
            'server_type' => 'linode',
            'config_options' => [
                'package_name' => 'g6-standard-2',
                'linode_region' => 'us-east',
                'linode_image' => 'linode/ubuntu24.04',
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

    // ─────────────────────────── platform contracts ───────────────────────────

    public function test_the_module_loads_against_the_platform_contracts(): void
    {
        // ServerModuleInterface still requires getConfigFields(): a module
        // that leaves it out cannot be loaded at all.
        $this->assertInstanceOf(\App\Contracts\ServerModuleInterface::class, $this->module);
        $this->assertSame([], $this->module->getConfigFields());
    }

    public function test_the_manifest_declares_the_server_form_and_usage(): void
    {
        $manifest = $this->module->manifest();

        // PNLCS defaults the port to 8443; the Linode API is on 443, so the
        // module must declare its own port rather than leave it unset.
        $this->assertSame(443, $manifest->serverForm?->port);
        $this->assertFalse((bool) $manifest->serverForm?->username);
        $this->assertSame('Linode API Token', $manifest->serverForm?->hashLabel);
        $this->assertSame($this->module, $manifest->usage);
    }

    public function test_usage_metrics_feed_the_legacy_billing_columns(): void
    {
        $metrics = collect($this->module->metrics());

        $this->assertSame(['disk', 'bandwidth'], $metrics->pluck('key')->all());
        $this->assertSame('disk_limit', $metrics->firstWhere('key', 'disk')['legacy_limit']);
        $this->assertSame('bw_usage', $metrics->firstWhere('key', 'bandwidth')['legacy_used']);
    }

    public function test_the_token_is_declared_as_a_required_credential(): void
    {
        $credential = \App\Support\Module\ModuleCredential::normalize($this->module->credentialRequirement());

        $this->assertSame('token', $credential['kind']);
        $this->assertTrue($credential['required']);
        $this->assertSame(['access_hash'], \App\Support\Module\ModuleCredential::columns($credential));
    }

    public function test_server_defaults_carry_a_valid_image_id(): void
    {
        $schema = collect($this->module->configSchema('server'));

        $image = $schema->firstWhere('name', 'default_image');
        $this->assertSame('linode/ubuntu24.04', $image['default']);

        // Product scope declares nothing: the product card owns those inputs.
        $this->assertSame([], $this->module->configSchema('product'));
    }

    public function test_an_invalid_image_id_is_refused_by_shape(): void
    {
        $errors = $this->module->validateConfig('server', ['default_image' => 'ubuntu2404']);

        $this->assertArrayHasKey('default_image', $errors);
        $this->assertSame([], $this->module->validateConfig('server', ['default_image' => 'linode/ubuntu24.04']));
    }

    // ─────────────────────────── provisioning ───────────────────────────

    public function test_create_provisions_an_instance_and_records_it(): void
    {
        Http::fake([
            'api.linode.com/v4/linode/instances' => Http::response([
                'id' => 123,
                'label' => 'web01-example-com',
                'region' => 'us-east',
                'type' => 'g6-standard-2',
                'image' => 'linode/ubuntu24.04',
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
                // The Package field decides the plan.
                && ($body['type'] ?? '') === 'g6-standard-2'
                && ($body['image'] ?? '') === 'linode/ubuntu24.04'
                && ! empty($body['root_pass'])
                && ($body['tags'] ?? []) === ['pnlcs-service-'.$this->service->id];
        });

        $this->service->refresh();
        $this->assertSame('active', $this->service->status);
        $this->assertSame('root', $this->service->username);
        $this->assertNotEmpty($this->service->password);
        $this->assertSame(81920, $this->service->disk_limit);

        $data = $this->service->module_data;
        $this->assertSame(123, $data['linode_id']);
        // primaryIp() on the staff and client lists reads this core key.
        $this->assertSame('203.0.113.42', $data['vultr_main_ip']);
        $this->assertSame('203.0.113.42', $this->service->primaryIp());

        $this->assertTrue($this->module->isProvisioned($this->service));
        $this->assertSame(1, ModuleLog::where('module', 'linode')->where('action', 'create')->count());
    }

    public function test_create_falls_back_to_the_server_defaults(): void
    {
        $this->service->product->update(['config_options' => []]);

        Http::fake([
            'api.linode.com/v4/linode/instances' => Http::response([
                'id' => 9, 'status' => 'provisioning', 'ipv4' => ['203.0.113.50'],
                'specs' => ['disk' => 25600],
            ], 200),
        ]);

        $result = $this->module->create($this->service);

        $this->assertTrue($result['success'], $result['message']);

        Http::assertSent(function ($request) {
            $body = $request->data();

            return ($body['type'] ?? '') === 'g6-nanode-1'
                && ($body['image'] ?? '') === 'linode/ubuntu24.04'
                && ($body['region'] ?? '') === 'us-east';
        });
    }

    public function test_a_label_that_cannot_start_with_a_digit_is_prefixed(): void
    {
        $this->service->update(['domain' => '123web.example.com']);

        Http::fake([
            'api.linode.com/v4/linode/instances' => Http::response([
                'id' => 7, 'status' => 'provisioning', 'ipv4' => ['203.0.113.51'],
            ], 200),
        ]);

        $result = $this->module->create($this->service);

        $this->assertTrue($result['success'], $result['message']);

        Http::assertSent(function ($request) {
            $label = (string) $request->data()['label'];

            // Linode requires labels to begin with a letter.
            return preg_match('/^[A-Za-z]/', $label) === 1
                && strlen($label) >= 3
                && strlen($label) <= 64;
        });
    }

    public function test_an_order_without_a_hostname_lets_linode_name_the_instance(): void
    {
        // The order form asks for no hostname.
        $this->service->update(['domain' => '']);

        Http::fake([
            'api.linode.com/v4/linode/instances' => Http::response([
                'id' => 321, 'label' => 'linode321', 'status' => 'provisioning', 'ipv4' => ['203.0.113.60'],
            ], 200),
        ]);

        $result = $this->module->create($this->service);

        $this->assertTrue($result['success'], $result['message']);

        // No label is sent: the API generates one, as it does in Cloud Manager.
        Http::assertSent(function ($request) {
            return ! array_key_exists('label', $request->data());
        });

        $this->service->refresh();

        // The service takes the name Linode gave, so the lists and the
        // service page have one to show.
        $this->assertSame('linode321', $this->service->domain);
        $this->assertSame('linode321', $this->service->module_data['linode_label']);
    }

    public function test_a_given_hostname_names_the_instance_and_is_kept(): void
    {
        Http::fake([
            'api.linode.com/v4/linode/instances' => Http::response([
                'id' => 322, 'label' => 'web01.example.com', 'status' => 'provisioning', 'ipv4' => ['203.0.113.61'],
            ], 200),
        ]);

        $this->assertTrue($this->module->create($this->service)['success']);

        Http::assertSent(function ($request) {
            return ($request->data()['label'] ?? '') === 'web01.example.com';
        });
        $this->assertSame('web01.example.com', $this->service->refresh()->domain);
    }

    public function test_a_failure_carries_what_the_retry_queue_reads(): void
    {
        // No instance is recorded yet, so there is nothing to change.
        $result = $this->module->changePassword($this->service, 'a-secure-password');

        $this->assertFalse($result['success']);
        $this->assertFalse($result['retryable']);
        $this->assertSame('NO_INSTANCE', $result['error_code']);
        $this->assertSame([], $result['data']);
        $this->assertStringContainsString('no Linode instance', $result['message']);
    }

    public function test_create_is_never_run_twice(): void
    {
        $this->withInstance();

        $result = $this->module->create($this->service);

        $this->assertTrue($result['success']);
        $this->assertSame(123, $result['data']['linode_id']);
        Http::assertNothingSent();
    }

    public function test_a_bad_image_fails_once_and_is_not_retried(): void
    {
        $this->service->product->update(['config_options' => [
            'package_name' => 'g6-nanode-1',
            'linode_region' => 'us-east',
            'linode_image' => 'linode/ubuntu24-04',
        ]]);

        Http::fake([
            'api.linode.com/v4/linode/instances' => Http::response([
                'errors' => [['field' => 'image', 'reason' => 'image is not valid']],
            ], 400),
        ]);

        $result = $this->module->create($this->service);

        $this->assertFalse($result['success']);
        $this->assertFalse($result['retryable']);
        $this->assertSame('INVALID_IMAGE', $result['error_code']);
        $this->assertStringContainsString('image is not valid', $result['message']);

        // The service stays pending with no instance recorded.
        $this->assertSame('pending', $this->service->refresh()->status);
        $this->assertArrayNotHasKey('linode_id', (array) $this->service->module_data);
    }

    public function test_a_server_error_is_marked_retryable(): void
    {
        Http::fake([
            'api.linode.com/v4/linode/instances' => Http::response([], 500),
        ]);

        $result = $this->module->create($this->service);

        $this->assertFalse($result['success']);
        $this->assertTrue($result['retryable']);
        $this->assertSame('HTTP_500', $result['error_code']);
    }

    // ─────────────────────────── lifecycle ───────────────────────────

    public function test_suspend_shuts_the_instance_down(): void
    {
        $this->withInstance(status: 'running');

        Http::fake([
            'api.linode.com/v4/linode/instances/123' => Http::response(['status' => 'running'], 200),
            'api.linode.com/v4/linode/instances/123/shutdown' => Http::response([], 200),
        ]);

        $result = $this->module->suspend($this->service, 'non payment');

        $this->assertTrue($result['success'], $result['message']);
        $this->assertSame('suspended', $this->service->refresh()->status);
        $this->assertSame('non payment', $this->service->suspension_reason);
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/shutdown'));
    }

    public function test_unsuspend_boots_the_instance(): void
    {
        $this->withInstance(status: 'offline');

        Http::fake([
            'api.linode.com/v4/linode/instances/123' => Http::response(['status' => 'offline'], 200),
            'api.linode.com/v4/linode/instances/123/boot' => Http::response([], 200),
        ]);

        $result = $this->module->unsuspend($this->service);

        $this->assertTrue($result['success'], $result['message']);
        $this->assertSame('active', $this->service->refresh()->status);
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/boot'));
    }

    public function test_terminate_deletes_and_404_means_already_gone(): void
    {
        $this->withInstance();

        Http::fake(['api.linode.com/v4/linode/instances/123' => Http::response([], 404)]);

        $result = $this->module->terminate($this->service);

        $this->assertTrue($result['success']);
        $this->assertStringContainsString('already deleted', $result['message']);
        $this->assertSame('terminated', $this->service->refresh()->status);
        $this->assertSame([], $this->service->module_data);
    }

    public function test_change_password_is_relayed_to_linode(): void
    {
        $this->withInstance(status: 'offline');

        Http::fake(['api.linode.com/v4/linode/instances/123/password' => Http::response([], 200)]);

        $result = $this->module->changePassword($this->service, 'a-secure-password');

        $this->assertTrue($result['success'], $result['message']);
        $this->assertSame('a-secure-password', $this->service->refresh()->password);
    }

    public function test_change_package_resizes_to_the_new_package(): void
    {
        $this->withInstance();

        Http::fake([
            'api.linode.com/v4/linode/instances/123/resize' => Http::response([], 200),
        ]);

        $result = $this->module->changePackage($this->service, [
            'config_options' => ['package_name' => 'g6-standard-4'],
        ]);

        $this->assertTrue($result['success'], $result['message']);
        Http::assertSent(function ($request) {
            $body = $request->data();

            return $request->method() === 'POST'
                && str_ends_with($request->url(), '/instances/123/resize')
                && ($body['type'] ?? '') === 'g6-standard-4'
                && ($body['migration_type'] ?? '') === 'cold'
                && ($body['allow_auto_disk_resize'] ?? false) === true;
        });
        $this->assertSame('g6-standard-4', $this->service->refresh()->module_data['linode_type']);
    }

    // ─────────────────────────── usage ───────────────────────────

    public function test_usage_update_refreshes_specs_and_transfer(): void
    {
        $this->withInstance(status: 'running');

        Http::fake(function ($request) {
            if (str_contains($request->url(), '/transfer')) {
                // Linode: quota in GB, usage in bytes.
                return Http::response(['used' => 2147483648, 'quota' => 2000, 'billable' => 0], 200);
            }

            return Http::response([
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
            ], 200);
        });

        $result = $this->module->usageUpdate($this->server);

        $this->assertSame(1, $result['updated']);
        $this->assertSame(0, $result['errors']);

        $this->service->refresh();
        $this->assertSame(81920, $this->service->disk_limit);
        // 2 GiB used, 2000 GB quota, recorded in MB.
        $this->assertSame(2048, $this->service->bw_usage);
        $this->assertSame(2048000, $this->service->bw_limit);
        $this->assertSame('running', $this->service->module_data['linode_status']);
        $this->assertSame('203.0.113.42', $this->service->primaryIp());
    }

    public function test_usage_update_pages_through_every_instance(): void
    {
        $this->withInstance();

        $page = 0;
        Http::fake(function ($request) use (&$page) {
            if (str_contains($request->url(), '/transfer')) {
                return Http::response(['used' => 0, 'quota' => 1000, 'billable' => 0], 200);
            }

            $page++;

            return 1 === $page
                ? Http::response([
                    'data' => [['id' => 100, 'status' => 'running', 'ipv4' => ['203.0.113.1'], 'specs' => ['disk' => 1024]]],
                    'page' => 1, 'pages' => 2, 'results' => 2,
                ], 200)
                : Http::response([
                    'data' => [['id' => 123, 'status' => 'running', 'ipv4' => ['203.0.113.42'], 'specs' => ['disk' => 2048]]],
                    'page' => 2, 'pages' => 2, 'results' => 2,
                ], 200);
        });

        $result = $this->module->usageUpdate($this->server);

        $this->assertSame(1, $result['updated']);
        $this->assertSame(2048, $this->service->refresh()->disk_limit);
        $this->assertSame(2, $page);
    }

    public function test_usage_snapshot_reports_bytes(): void
    {
        $this->withInstance();

        Http::fake(function ($request) {
            if (str_contains($request->url(), '/transfer')) {
                return Http::response(['used' => 2147483648, 'quota' => 2000, 'billable' => 0], 200);
            }

            return Http::response([
                'id' => 123,
                'status' => 'running',
                'specs' => ['disk' => 81920, 'memory' => 4096, 'vcpus' => 2],
            ], 200);
        });

        $snapshot = $this->module->snapshot($this->service);

        $this->assertSame(81920 * 1048576, $snapshot['disk']['limit']);
        $this->assertNull($snapshot['disk']['used']);
        $this->assertSame(2147483648.0, $snapshot['bandwidth']['used']);
        $this->assertSame(2000 * 1073741824, $snapshot['bandwidth']['limit']);
    }

    // ─────────────────────────── power and snapshots ───────────────────────────

    public function test_the_buttons_follow_the_recorded_status(): void
    {
        $this->withInstance(status: 'running');
        $this->assertSame(
            ['linodeRefresh', 'linodeReboot', 'linodeShutdown', 'linodeSnapshot', 'linodeRestore', 'linodeRescue', 'linodeRebuild', 'linodeRename'],
            array_keys($this->module->clientFunctions($this->service)),
        );
        $this->assertSame(
            ['linodeShutdown', 'linodeReboot', 'linodeSnapshot', 'linodeRefresh', 'linodeRescue'],
            array_keys($this->module->adminActions($this->service)),
        );

        $this->setInstanceStatus('offline');
        $this->assertSame(
            ['linodeRefresh', 'linodeBoot', 'linodeSnapshot', 'linodeRestore', 'linodeRescue', 'linodeRebuild', 'linodeRename', 'linodePassword'],
            array_keys($this->module->clientFunctions($this->service)),
        );

        // A busy (or not yet known) status no longer leaves the card with
        // nothing: refreshing is exactly what a stale "provisioning" needs.
        $this->setInstanceStatus('provisioning');
        $this->assertSame(['linodeRefresh', 'linodeRename'], array_keys($this->module->clientFunctions($this->service)));
    }

    public function test_a_customer_can_boot_a_stopped_instance(): void
    {
        $this->withInstance(status: 'offline');

        Http::fake([
            'api.linode.com/v4/linode/instances/123' => Http::response(['status' => 'offline'], 200),
            'api.linode.com/v4/linode/instances/123/boot' => Http::response([], 200),
        ]);

        $result = $this->module->linodeBoot($this->service);

        $this->assertTrue($result['success'], $result['message']);
        $this->assertSame('booting', $this->service->refresh()->module_data['linode_status']);
    }

    public function test_booting_a_running_instance_is_a_no_op(): void
    {
        $this->withInstance(status: 'running');

        Http::fake(['api.linode.com/v4/*' => Http::response(['status' => 'running'], 200)]);

        $result = $this->module->linodeBoot($this->service);

        $this->assertTrue($result['success']);
        $this->assertStringContainsString('already running', $result['message']);
    }

    public function test_a_snapshot_is_taken_with_a_label(): void
    {
        $this->withInstance(status: 'running');

        Http::fake([
            'api.linode.com/v4/linode/instances/123/backups' => Http::response([], 200),
        ]);

        $result = $this->module->linodeSnapshot($this->service);

        $this->assertTrue($result['success'], $result['message']);
        Http::assertSent(function ($request) {
            $body = $request->data();

            return $request->method() === 'POST'
                && str_ends_with($request->url(), '/backups')
                && str_starts_with((string) ($body['label'] ?? ''), 'pnlcs-');
        });
        $this->assertSame(1, ModuleLog::where('module', 'linode')->where('action', 'linodeSnapshot')->count());
    }

    // ─────────────────────────── client and staff panels ───────────────────────────

    public function test_the_panels_render_only_for_a_provisioned_service(): void
    {
        $this->assertNull($this->module->clientAreaPanel($this->service));
        $this->assertNull($this->module->adminAreaPanel($this->service));

        $this->withInstance(status: 'running');

        $this->assertNotNull($this->module->clientAreaPanel($this->service));
        $this->assertNotNull($this->module->adminAreaPanel($this->service));
    }

    public function test_the_panels_print_as_markup_on_the_service_pages(): void
    {
        $this->withInstance(status: 'running');

        foreach ([$this->module->clientAreaPanel($this->service), $this->module->adminAreaPanel($this->service)] as $panel) {
            // PNLCS hands the panel to its page as view data and prints it
            // with {{ }}.
            $page = Blade::render('{{ $modulePanel }}', ['modulePanel' => $panel]);

            // A View there is rendered to a string and escaped: the customer
            // read the markup.
            $this->assertNotInstanceOf(Renderable::class, $panel);
            $this->assertStringContainsString('<div', $page);
            $this->assertStringNotContainsString('&lt;div', $page);
        }
    }

    // ─────────────────────────── connection ───────────────────────────

    public function test_test_connection_reports_success_and_failure(): void
    {
        Http::fake(['api.linode.com/v4/account' => Http::sequence()
            ->push(['company' => 'GVPS'], 200)
            ->push(['errors' => [['reason' => 'Invalid Token']]], 401),
        ]);

        $this->assertTrue($this->module->testConnection($this->server));
        $this->assertFalse($this->module->testConnection($this->server));
    }

    public function test_invalid_token_message_is_clear(): void
    {
        Http::fake(['api.linode.com/v4/account' => Http::response(['errors' => []], 401)]);

        $result = (new \Modules\Servers\Linode\LinodeClient('bad-token'))->get('account');

        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('invalid or expired', $result['error']);
    }

    public function test_rate_limit_is_retried_once_and_reports_the_wait(): void
    {
        Http::fake([
            'api.linode.com/v4/account' => Http::sequence()
                ->push([], 429, ['Retry-After' => '7'])
                ->push([], 429, ['Retry-After' => '7']),
        ]);

        $result = (new \Modules\Servers\Linode\LinodeClient('test-token'))->get('account');

        $this->assertFalse($result['ok']);
        $this->assertSame(429, $result['status']);
        $this->assertSame(7, $result['retry_after']);
        Http::assertSentCount(2);
    }

    // ─────────────────────────── customer management ───────────────────────────

    public function test_the_customer_page_never_links_to_the_operators_cloud_manager(): void
    {
        $this->withInstance(status: 'running', data: ['linode_label' => 'web01', 'linode_ipv4' => '203.0.113.42']);
        $this->service->update(['status' => 'active']);

        $html = (string) $this->module->clientAreaPanel($this->service);

        // The Linode account is the operator's, not the customer's.
        $this->assertStringNotContainsString('cloud.linode.com', $html);
        $this->assertStringNotContainsString('Open in Linode', $html);

        // The customer's own details, not the API endpoint.
        $this->assertStringContainsString('web01', $html);
        $this->assertStringContainsString('203.0.113.42', $html);
        $this->assertStringNotContainsString('api.linode.com', $html);
    }

    public function test_server_information_is_hidden_on_the_customer_page(): void
    {
        // The core panel prints the server record's hostname (the API
        // endpoint) as the customer's hostname; the module card replaces it.
        $this->assertSame(['server_details'], $this->module->servicePageHides());
    }

    public function test_refreshing_resyncs_a_stale_status(): void
    {
        $this->withInstance(status: 'provisioning');

        Http::fake(['https://api.linode.com/v4/linode/instances/123' => Http::response([
            'id' => 123,
            'label' => 'web01',
            'status' => 'running',
            'region' => 'us-east',
            'type' => 'g6-nanode-1',
            'image' => 'linode/ubuntu24.04',
            'ipv4' => ['203.0.113.42'],
            'ipv6' => '2600:3c04::1/128',
            'specs' => ['disk' => 25600, 'memory' => 1024, 'vcpus' => 1],
            'created' => '2026-01-02T03:04:05',
        ], 200)]);

        $result = $this->module->linodeRefresh($this->service);

        $this->assertTrue($result['success'], $result['message']);

        $data = $this->service->refresh()->module_data;
        $this->assertSame('running', $data['linode_status']);
        $this->assertSame('web01', $data['linode_label']);
        $this->assertSame('203.0.113.42', $data['vultr_main_ip']);
        $this->assertSame('2026-01-02T03:04:05', $data['linode_created_at']);
        $this->assertSame(25600, $this->service->disk_limit);
    }

    public function test_renaming_the_instance_follows_an_auto_derived_service_name(): void
    {
        $this->withInstance(status: 'running', data: ['linode_label' => 'web01-example-com']);
        $this->service->update(['domain' => 'web01-example-com']);

        $this->app['request']->merge(['new_hostname' => 'renamed.example.com']);

        Http::fake(['https://api.linode.com/v4/linode/instances/123' => Http::response(['label' => 'renamed.example.com'], 200)]);

        $result = $this->module->linodeRename($this->service);

        $this->assertTrue($result['success'], $result['message']);
        Http::assertSent(fn ($request) => $request->method() === 'PUT'
            && ($request->data()['label'] ?? '') === 'renamed.example.com');

        $this->assertSame('renamed.example.com', $this->service->refresh()->module_data['linode_label']);
        // It was the Linode name, so it follows the rename.
        $this->assertSame('renamed.example.com', $this->service->domain);
    }

    public function test_renaming_leaves_a_customer_chosen_domain_alone(): void
    {
        $this->withInstance(status: 'running', data: ['linode_label' => 'linode123']);
        $this->service->update(['domain' => 'myapp.example.net']);

        $this->app['request']->merge(['new_hostname' => 'new-label']);

        Http::fake(['https://api.linode.com/v4/linode/instances/123' => Http::response(['label' => 'new-label'], 200)]);

        $this->assertTrue($this->module->linodeRename($this->service)['success']);

        $this->assertSame('new-label', $this->service->refresh()->module_data['linode_label']);
        $this->assertSame('myapp.example.net', $this->service->domain);
    }

    public function test_a_password_reset_needs_the_instance_powered_off(): void
    {
        $this->withInstance(status: 'running');
        $this->app['request']->merge(['new_password' => 'Sup3rSecret!', 'new_password_confirmation' => 'Sup3rSecret!']);

        Http::fake(['https://api.linode.com/v4/linode/instances/123' => Http::response(['status' => 'running'], 200)]);

        $result = $this->module->linodePassword($this->service);

        $this->assertFalse($result['success']);
        $this->assertSame('INSTANCE_RUNNING', $result['error_code']);
        $this->assertStringContainsString('Shut the instance down', $result['message']);
        Http::assertNotSent(fn ($request) => str_ends_with($request->url(), '/password'));
    }

    public function test_a_password_reset_is_relayed_when_offline(): void
    {
        $this->withInstance(status: 'offline');
        $this->app['request']->merge(['new_password' => 'Sup3rSecret!', 'new_password_confirmation' => 'Sup3rSecret!']);

        Http::fake(function ($request) {
            return str_ends_with($request->url(), '/password')
                ? Http::response([], 200)
                : Http::response(['status' => 'offline'], 200);
        });

        $result = $this->module->linodePassword($this->service);

        $this->assertTrue($result['success'], $result['message']);
        $this->assertSame('Sup3rSecret!', $this->service->refresh()->password);
    }

    public function test_a_snapshot_says_backups_are_off_instead_of_a_raw_error(): void
    {
        $this->withInstance(status: 'running');

        Http::fake(['https://api.linode.com/v4/linode/instances/123' => Http::response([
            'status' => 'running',
            'backups' => ['enabled' => false],
        ], 200)]);

        $result = $this->module->linodeSnapshot($this->service);

        $this->assertFalse($result['success']);
        $this->assertSame('BACKUPS_DISABLED', $result['error_code']);
        $this->assertStringContainsString('Backups are not enabled', $result['message']);
    }

    public function test_restoring_uses_the_latest_snapshot(): void
    {
        $this->withInstance(status: 'running');
        $this->service->update(['domain' => 'web01.example.com']);
        $this->app['request']->merge(['confirm' => 'web01.example.com']);

        Http::fake(function ($request) {
            if (str_ends_with($request->url(), '/backups/55/restore')) {
                return Http::response([], 200);
            }

            if (str_ends_with($request->url(), '/backups')) {
                return Http::response(['snapshot' => ['current' => ['id' => 55, 'created' => '2026-12-01T00:00:00']]], 200);
            }

            return Http::response([], 200);
        });

        $result = $this->module->linodeRestore($this->service);

        $this->assertTrue($result['success'], $result['message']);
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/backups/55/restore')
            && ($request->data()['linode_id'] ?? 0) === 123
            && ($request->data()['overwrite'] ?? false) === true);
    }

    public function test_a_restore_needs_the_typed_confirmation(): void
    {
        $this->withInstance(status: 'running');
        $this->service->update(['domain' => 'web01.example.com']);
        $this->app['request']->merge(['confirm' => 'wrong']);

        $result = $this->module->linodeRestore($this->service);

        $this->assertFalse($result['success']);
        $this->assertSame('CONFIRM_MISMATCH', $result['error_code']);
    }

    public function test_a_reinstall_needs_the_typed_confirmation_and_mails_the_new_password(): void
    {
        $this->withInstance(status: 'running', data: ['linode_image' => 'linode/ubuntu24.04']);
        $this->service->update(['domain' => 'web01.example.com']);

        // Wrong word: nothing is sent.
        $this->app['request']->merge(['confirm' => 'nope']);
        $result = $this->module->linodeRebuild($this->service);
        $this->assertFalse($result['success']);
        $this->assertSame('CONFIRM_MISMATCH', $result['error_code']);

        $this->app['request']->merge(['confirm' => 'web01.example.com']);
        Http::fake(['https://api.linode.com/v4/linode/instances/123/rebuild' => Http::response([], 200)]);

        $result = $this->module->linodeRebuild($this->service);

        $this->assertTrue($result['success'], $result['message']);
        $this->assertNotEmpty($this->service->refresh()->password);
        $this->assertSame('rebuilding', $this->service->module_data['linode_status']);

        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/rebuild')
            && ($request->data()['image'] ?? '') === 'linode/ubuntu24.04'
            && ! empty($request->data()['root_pass']));
    }

    public function test_rescue_mode_posts_to_the_rescue_endpoint(): void
    {
        $this->withInstance(status: 'running');

        Http::fake(['https://api.linode.com/v4/linode/instances/123/rescue' => Http::response([], 200)]);

        $result = $this->module->linodeRescue($this->service);

        $this->assertTrue($result['success'], $result['message']);
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/rescue'));
        $this->assertSame('rebooting', $this->service->refresh()->module_data['linode_status']);
    }

    // ─────────────────────────── helpers ───────────────────────────

    private function withInstance(int $id = 123, ?string $status = null, array $data = []): void
    {
        $data = array_merge(['linode_id' => $id], $data);
        if ($status !== null) {
            $data['linode_status'] = $status;
        }

        // An instance exists only for a live service; the usage poll and the
        // customer card both key off that.
        $this->service->forceFill(['status' => 'active', 'module_data' => $data])->save();
        $this->service->refresh();
    }

    private function setInstanceStatus(string $status): void
    {
        $data = $this->service->module_data;
        $data['linode_status'] = $status;
        $this->service->forceFill(['module_data' => $data])->save();
        $this->service->refresh();
    }
}
