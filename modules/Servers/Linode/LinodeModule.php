<?php

namespace Modules\Servers\Linode;

use App\Contracts\ModuleClientAreaInterface;
use App\Contracts\ModuleProductPanelInterface;
use App\Contracts\ModuleServerFormInterface;
use App\Models\Product;
use App\Models\Server;
use App\Models\Service;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Str;
use Modules\Servers\AbstractServerModule;

/**
 * Sell and provision Linode (Akamai) compute instances.
 *
 * The API token lives in the server record's encrypted access_hash column
 * (Setup → Servers). Plans, regions and images are ordinary product settings;
 * customer choices can also come from configurable options. The instance id
 * and its address are kept in services.module_data, so a retried job never
 * buys a second server.
 */
class LinodeModule extends AbstractServerModule implements ModuleClientAreaInterface, ModuleProductPanelInterface, ModuleServerFormInterface
{
    /** Product config keys understood by this module, most specific first. */
    private const REGION_KEYS = ['linode_region', 'region', 'location'];

    private const TYPE_KEYS = ['linode_type', 'type', 'plan'];

    private const IMAGE_KEYS = ['linode_image', 'image', 'os', 'template'];

    public function getModuleName(): string
    {
        return 'linode';
    }

    /**
     * Module-level defaults. Server credentials come from the server record.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getConfigFields(): array
    {
        return [
            ['name' => 'default_region', 'label' => 'Default region', 'type' => 'text', 'default' => 'us-east'],
            ['name' => 'default_type', 'label' => 'Default instance type', 'type' => 'text', 'default' => 'g6-nanode-1'],
            ['name' => 'default_image', 'label' => 'Default image', 'type' => 'text', 'default' => 'linode/ubuntu24-04'],
            ['name' => 'migration_type', 'label' => 'Resize migration (cold or warm)', 'type' => 'select', 'options' => ['cold' => 'Cold', 'warm' => 'Warm'], 'default' => 'cold'],
        ];
    }

    /**
     * The standard server form for a token-only API: one API token field.
     *
     * @return array<string, mixed>
     */
    public function serverFormProfile(): array
    {
        return [
            'username' => false,
            'access_hash' => true,
            'nameservers' => false,
            'hash_label' => 'Linode API Token',
            'hash_placeholder' => 'Paste a Linode Personal Access Token',
            'hint' => 'Create the token in Linode Cloud Manager → API Tokens with read/write access to Linodes and read access to Account.',
            'port' => null,
        ];
    }

    /**
     * The plans a Linode account offers, for the product form.
     *
     * @return array<int, array{id: string, name: string}>
     */
    public function listPackages(Server $server): array
    {
        $catalog = new LinodeCatalog($this->client($server, 15));

        return collect($catalog->types())
            ->map(fn ($type) => [
                'id' => $type['id'],
                'name' => sprintf('%s (%d vCPU, %s RAM, $%s/mo)', $type['label'], $type['vcpus'], $catalog->memoryLabel($type['memory']), number_format($type['monthly'], 2)),
            ])
            ->values()
            ->all();
    }

    public function testConnection(Server $server): bool
    {
        return $this->client($server)->get('account')['ok'];
    }

    /**
     * Buy an instance for the service.
     *
     * Idempotent: a service that already has a Linode id is never bought twice,
     * which matters because PNLCS retries a failed creation job.
     */
    public function create(Service $service): array
    {
        $server = $this->getServer($service);
        if (! $server) {
            return $this->buildResult(false, 'No Linode server is configured for this product.');
        }

        $api = $this->client($server);
        if (! $api->configured()) {
            return $this->buildResult(false, 'The Linode server has no API token. Add one under Setup → Servers.');
        }

        $existing = $this->getModuleData($service);
        if (! empty($existing['linode_id'])) {
            return $this->buildResult(true, 'Linode instance already provisioned.', ['linode_id' => (int) $existing['linode_id']]);
        }

        $cfg = $this->productConfig($service);
        $opts = $this->serviceOptions($service);
        $catalog = new LinodeCatalog($api);

        $region = $this->pick([$opts, $cfg], self::REGION_KEYS, (string) $server->setting('default_region', 'us-east'));
        $type = $this->pick([$opts, $cfg], self::TYPE_KEYS, (string) $server->setting('default_type', 'g6-nanode-1'));
        $image = $this->pick([$opts, $cfg], self::IMAGE_KEYS, (string) $server->setting('default_image', 'linode/ubuntu24-04'));

        if ($region === '' || $type === '' || $image === '') {
            return $this->buildResult(false, 'The product needs a Linode region, instance type and image.');
        }

        $rootPassword = Str::password(24);
        $label = $this->safeLabel($service->domain ?: 'pnlcs-'.$service->id);

        $payload = [
            'region' => $region,
            'type' => $type,
            'image' => $image,
            'label' => $label,
            'root_pass' => $rootPassword,
            'tags' => ['pnlcs-service-'.$service->id],
            'booted' => true,
        ];

        $sshKeys = $this->sshKeys($cfg);
        if ($sshKeys !== []) {
            $payload['authorized_keys'] = $sshKeys;
        }

        $authorizedUsers = $this->authorizedUsers($cfg);
        if ($authorizedUsers !== []) {
            $payload['authorized_users'] = $authorizedUsers;
        }

        if (! empty($cfg['linode_backups'])) {
            $payload['backups_enabled'] = true;
        }
        if (! empty($cfg['linode_private_ip'])) {
            $payload['private_ip'] = true;
        }
        if (! empty($cfg['linode_user_data'])) {
            $payload['metadata'] = ['user_data' => base64_encode((string) $cfg['linode_user_data'])];
        }
        if (isset($cfg['linode_firewall_id']) && (string) $cfg['linode_firewall_id'] !== '') {
            $payload['firewall_id'] = (int) $cfg['linode_firewall_id'];
        }
        if (isset($cfg['linode_swap_size']) && (int) $cfg['linode_swap_size'] > 0) {
            $payload['swap_size'] = (int) $cfg['linode_swap_size'];
        }

        $result = $api->post('linode/instances', $payload);
        if (! $result['ok']) {
            return $this->buildResult(false, 'Linode instance creation failed: '.$result['error']);
        }

        $instance = is_array($result['data']) ? $result['data'] : [];
        $id = (int) ($instance['id'] ?? 0);
        if ($id <= 0) {
            return $this->buildResult(false, 'Linode accepted the request but returned no instance id.');
        }

        $specs = (array) ($instance['specs'] ?? []);
        $this->setModuleData($service, [
            'linode_id' => $id,
            'linode_label' => (string) ($instance['label'] ?? $label),
            'linode_ipv4' => $this->primaryIpv4($instance),
            'linode_ipv6' => (string) ($instance['ipv6'] ?? ''),
            'linode_region' => (string) ($instance['region'] ?? $region),
            'linode_type' => (string) ($instance['type'] ?? $type),
            'linode_image' => (string) ($instance['image'] ?? $image),
            'linode_status' => (string) ($instance['status'] ?? 'provisioning'),
            'linode_specs' => $specs,
            'linode_created_at' => now()->toIso8601String(),
        ]);

        $attributes = [
            'status' => 'active',
            'username' => 'root',
            'password' => $rootPassword,
        ];
        if (! empty($specs['disk'])) {
            $attributes['disk_limit'] = (int) $specs['disk'];
        }
        $service->update($attributes);

        $out = $this->buildResult(true, 'Linode instance created.', [
            'linode_id' => $id,
            'ipv4' => $this->primaryIpv4($instance),
            'region' => $region,
            'type' => $type,
        ]);
        $this->logAction($service, 'create', $out);

        return $out;
    }

    /**
     * Shut the instance down. Linode keeps billing a powered-off instance,
     * so suspension only protects the service; terminating frees it.
     */
    public function suspend(Service $service, string $reason = ''): array
    {
        $server = $this->getServer($service);
        if (! $server) {
            return $this->buildResult(false, 'No Linode server is configured.');
        }

        $id = $this->instanceId($service);
        if ($id === null) {
            return $this->buildResult(false, 'This service has no Linode instance id.');
        }

        $api = $this->client($server);
        $status = $this->instanceStatus($api, $id);

        if ($status !== null && in_array($status, ['offline', 'stopped', 'shutting_down', 'billing_suspension'], true)) {
            $service->update(['status' => 'suspended', 'suspension_date' => now(), 'suspension_reason' => $reason]);

            return $this->buildResult(true, 'Linode instance is already stopped (suspended).');
        }

        $result = $api->post("linode/instances/{$id}/shutdown");
        if (! $result['ok']) {
            return $this->buildResult(false, 'Linode shutdown failed: '.$result['error']);
        }

        $service->update(['status' => 'suspended', 'suspension_date' => now(), 'suspension_reason' => $reason]);
        $this->setModuleData($service, ['linode_status' => 'shutting_down']);

        $out = $this->buildResult(true, 'Linode instance shut down (suspended).');
        $this->logAction($service, 'suspend', $out);

        return $out;
    }

    public function unsuspend(Service $service): array
    {
        $server = $this->getServer($service);
        if (! $server) {
            return $this->buildResult(false, 'No Linode server is configured.');
        }

        $id = $this->instanceId($service);
        if ($id === null) {
            return $this->buildResult(false, 'This service has no Linode instance id.');
        }

        $api = $this->client($server);
        $status = $this->instanceStatus($api, $id);

        if ($status !== null && in_array($status, ['running', 'booting', 'provisioning', 'rebooting'], true)) {
            $service->update(['status' => 'active', 'suspension_date' => null, 'suspension_reason' => null]);

            return $this->buildResult(true, 'Linode instance is already running (unsuspended).');
        }

        $result = $api->post("linode/instances/{$id}/boot");
        if (! $result['ok']) {
            return $this->buildResult(false, 'Linode boot failed: '.$result['error']);
        }

        $service->update(['status' => 'active', 'suspension_date' => null, 'suspension_reason' => null]);
        $this->setModuleData($service, ['linode_status' => 'booting']);

        $out = $this->buildResult(true, 'Linode instance booted (unsuspended).');
        $this->logAction($service, 'unsuspend', $out);

        return $out;
    }

    public function terminate(Service $service): array
    {
        $server = $this->getServer($service);
        if (! $server) {
            return $this->buildResult(false, 'No Linode server is configured.');
        }

        $id = $this->instanceId($service);
        if ($id === null) {
            $service->forceFill(['status' => 'terminated', 'termination_date' => now()])->save();

            return $this->buildResult(true, 'No Linode instance to delete; service marked terminated.');
        }

        $result = $this->client($server)->delete("linode/instances/{$id}");

        // A 404 means the instance is already gone: the wanted end state.
        if (! $result['ok'] && $result['status'] !== 404) {
            return $this->buildResult(false, 'Linode deletion failed: '.$result['error']);
        }

        $service->forceFill([
            'status' => 'terminated',
            'termination_date' => now(),
            'module_data' => [],
        ])->save();

        $out = $this->buildResult(true, $result['status'] === 404 ? 'Linode instance was already deleted.' : 'Linode instance deleted.');
        $this->logAction($service, 'terminate', $out);

        return $out;
    }

    /**
     * Reset the root password through Linode's password endpoint.
     *
     * A rebuild would also change the password but wipes the disk, so it is
     * deliberately not done automatically: the message points the operator at
     * it instead.
     */
    public function changePassword(Service $service, string $newPassword): array
    {
        $server = $this->getServer($service);
        if (! $server) {
            return $this->buildResult(false, 'No Linode server is configured.');
        }

        $id = $this->instanceId($service);
        if ($id === null) {
            return $this->buildResult(false, 'This service has no Linode instance id.');
        }

        if (mb_strlen($newPassword) < 7) {
            return $this->buildResult(false, 'The Linode root password must be at least 7 characters.');
        }

        $result = $this->client($server)->post("linode/instances/{$id}/password", ['root_pass' => $newPassword]);
        if (! $result['ok']) {
            return $this->buildResult(false, 'Linode password reset failed: '.$result['error'].' (a rebuild from the image is the only other way, and it wipes the disk)');
        }

        $service->update(['password' => $newPassword]);
        $out = $this->buildResult(true, 'Linode root password changed.');
        $this->logAction($service, 'changePassword', $out);

        return $out;
    }

    public function changePackage(Service $service, array $newPackage): array
    {
        $server = $this->getServer($service);
        if (! $server) {
            return $this->buildResult(false, 'No Linode server is configured.');
        }

        $id = $this->instanceId($service);
        if ($id === null) {
            return $this->buildResult(false, 'This service has no Linode instance id.');
        }

        $cfg = $newPackage;
        if (is_string($newPackage['config_options'] ?? null)) {
            $decoded = json_decode((string) $newPackage['config_options'], true);
            $cfg = is_array($decoded) ? array_merge($newPackage, $decoded) : $newPackage;
        } elseif (is_array($newPackage['config_options'] ?? null)) {
            $cfg = array_merge($newPackage, $newPackage['config_options']);
        }

        $type = $this->pick([$cfg], self::TYPE_KEYS, '');
        if ($type === '') {
            return $this->buildResult(false, 'The new package has no Linode instance type.');
        }

        $migration = (string) $server->setting('migration_type', 'cold');

        $result = $this->client($server)->post("linode/instances/{$id}/resize", [
            'type' => $type,
            'migration_type' => $migration === 'warm' ? 'warm' : 'cold',
            'allow_auto_disk_resize' => true,
        ]);
        if (! $result['ok']) {
            return $this->buildResult(false, 'Linode resize failed: '.$result['error']);
        }

        $this->setModuleData($service, ['linode_type' => $type]);
        $out = $this->buildResult(true, 'Linode instance resize started.');
        $this->logAction($service, 'changePackage', $out);

        return $out;
    }

    /**
     * Refresh the recorded specs, address and status of each service on this
     * server from Linode's own view of the instances.
     */
    public function usageUpdate(Server $server): array
    {
        $api = $this->client($server);
        if (! $api->configured()) {
            return ['updated' => 0, 'errors' => 1];
        }

        $listing = $api->all('linode/instances');
        if (! $listing['ok']) {
            return ['updated' => 0, 'errors' => 1];
        }

        $instances = [];
        foreach ($listing['data'] as $instance) {
            $id = $instance['id'] ?? null;
            if ($id !== null) {
                $instances[(string) $id] = $instance;
            }
        }

        $services = Service::where('server_id', $server->id)
            ->whereIn('status', ['active', 'suspended'])
            ->get();

        $updated = 0;
        $errors = 0;

        foreach ($services as $service) {
            $id = (string) ($this->getModuleData($service)['linode_id'] ?? '');
            $instance = $id !== '' ? ($instances[$id] ?? null) : null;

            if (! $instance) {
                $errors++;

                continue;
            }

            $specs = (array) ($instance['specs'] ?? []);

            if (! empty($specs['disk'])) {
                $service->update(['disk_limit' => (int) $specs['disk']]);
            }

            $this->setModuleData($service, [
                'linode_status' => (string) ($instance['status'] ?? ''),
                'linode_ipv4' => $this->primaryIpv4($instance),
                'linode_specs' => $specs,
                'linode_label' => (string) ($instance['label'] ?? ''),
            ]);

            $updated++;
        }

        return ['updated' => $updated, 'errors' => $errors];
    }

    /**
     * The instance outlives the billing period; a paid renewal needs no call.
     */
    public function renew(Service $service): array
    {
        return $this->buildResult(true, 'Linode instance continues into the new billing period.');
    }

    // ─────────────────────────── product panel ───────────────────────────

    public function productPanelAppliesTo(string $serverType): bool
    {
        return strtolower(trim($serverType)) === 'linode';
    }

    public function productPanel(Product $product): ?Htmlable
    {
        $cfg = $this->productConfigValues($product);

        $regions = $types = $images = [];
        $catalogError = '';

        $server = Server::query()->where('type', 'linode')->where('active', true)->where('disabled', false)->first();
        if ($server !== null) {
            // The product form renders often; a live catalog on every render
            // would make saving a product wait on Linode. Five minutes is
            // short enough that a new type or image shows up quickly.
            $catalogData = \Illuminate\Support\Facades\Cache::remember(
                'linode_catalog_'.$server->id,
                now()->addMinutes(5),
                function () use ($server) {
                    $catalog = new LinodeCatalog($this->client($server, 10));

                    return [
                        'regions' => $catalog->regionOptions(),
                        'types' => $catalog->typeOptions(),
                        'images' => $catalog->imageOptions(),
                    ];
                }
            );
            $regions = $catalogData['regions'] ?? [];
            $types = $catalogData['types'] ?? [];
            $images = $catalogData['images'] ?? [];
            if ($regions === [] && $types === [] && $images === []) {
                $catalogError = 'Could not read the Linode catalog. Check the API token on the server record.';
            }
        } else {
            $catalogError = 'No active Linode server yet: save one under Setup → Servers to get live drop-downs. You can still type ids by hand.';
        }

        return view()->file(__DIR__.'/resources/views/product-panel.blade.php', [
            'product' => $product,
            'cfg' => $cfg,
            'regions' => $regions,
            'types' => $types,
            'images' => $images,
            'catalogError' => $catalogError,
        ]);
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, string>
     */
    public function validateProductPanel(array $input, ?Product $product = null): array
    {
        if (! isset($input['linode_section'])) {
            return [];
        }

        $errors = [];

        $region = trim((string) ($input['linode_region'] ?? ''));
        if ($region !== '' && ! preg_match('/^[a-z0-9][a-z0-9-]{1,31}$/', $region)) {
            $errors['linode_region'] = 'The region id looks invalid (example: us-east).';
        }

        $type = trim((string) ($input['linode_type'] ?? ''));
        if ($type !== '' && ! preg_match('/^[a-z0-9][a-z0-9.-]{1,63}$/', $type)) {
            $errors['linode_type'] = 'The instance type id looks invalid (example: g6-standard-2).';
        }

        $image = trim((string) ($input['linode_image'] ?? ''));
        if ($image !== '' && ! preg_match('#^[a-z0-9][a-z0-9._/-]{1,100}$#i', $image)) {
            $errors['linode_image'] = 'The image id looks invalid (example: linode/ubuntu24-04).';
        }

        foreach (preg_split('/[\r\n]+/', (string) ($input['linode_ssh_keys'] ?? '')) ?: [] as $line) {
            $line = trim($line);
            if ($line !== '' && ! preg_match('/^(ssh|ecdsa|sk)-/', $line)) {
                $errors['linode_ssh_keys'] = 'Every SSH key line must start with ssh-, ecdsa- or sk-.';
                break;
            }
        }

        return $errors;
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function saveProductPanel(Product $product, array $input): void
    {
        if (! isset($input['linode_section'])) {
            return;
        }

        $config = $this->productConfigValues($product);

        foreach (['linode_region', 'linode_type', 'linode_image', 'linode_firewall_id', 'linode_swap_size'] as $key) {
            $value = trim((string) ($input[$key] ?? ''));
            if ($value !== '') {
                $config[$key] = $value;
            } else {
                unset($config[$key]);
            }
        }

        $config['linode_backups'] = filter_var($input['linode_backups'] ?? false, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
        $config['linode_private_ip'] = filter_var($input['linode_private_ip'] ?? false, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;

        $sshKeys = trim((string) ($input['linode_ssh_keys'] ?? ''));
        if ($sshKeys !== '') {
            $config['linode_ssh_keys'] = $sshKeys;
        } else {
            unset($config['linode_ssh_keys']);
        }

        $userData = trim((string) ($input['linode_user_data'] ?? ''));
        if ($userData !== '') {
            $config['linode_user_data'] = $userData;
        } else {
            unset($config['linode_user_data']);
        }

        $product->config_options = $config;
        $product->save();
    }

    // ─────────────────────────── client panel ───────────────────────────

    public function clientAreaPanel(Service $service): ?Htmlable
    {
        $data = $this->getModuleData($service);
        if (empty($data['linode_id'])) {
            return null;
        }

        return view()->file(__DIR__.'/resources/views/client-panel.blade.php', [
            'service' => $service,
            'data' => $data,
        ]);
    }

    // ─────────────────────────── helpers ───────────────────────────

    private function client(Server $server, int $timeout = 60): LinodeClient
    {
        return new LinodeClient((string) ($server->access_hash ?? ''), LinodeClient::BASE_URL, $timeout);
    }

    private function instanceId(Service $service): ?int
    {
        $id = $this->getModuleData($service)['linode_id'] ?? null;

        return is_numeric($id) && (int) $id > 0 ? (int) $id : null;
    }

    private function instanceStatus(LinodeClient $api, int $id): ?string
    {
        $result = $api->get("linode/instances/{$id}");

        return $result['ok'] ? (string) ($result['data']['status'] ?? '') : null;
    }

    /**
     * @return array<string, mixed>
     */
    private function productConfig(Service $service): array
    {
        $raw = $service->product?->config_options;
        $cfg = is_string($raw) ? json_decode($raw, true) : $raw;

        return is_array($cfg) ? $cfg : [];
    }

    /**
     * @return array<string, mixed>
     */
    private function productConfigValues(Product $product): array
    {
        $raw = $product->config_options;
        $cfg = is_string($raw) ? json_decode($raw, true) : $raw;

        return is_array($cfg) ? $cfg : [];
    }

    /**
     * The customer's answers in the order form, keyed by option key.
     *
     * @return array<string, mixed>
     */
    private function serviceOptions(Service $service): array
    {
        $chosen = [];

        foreach ($service->configOptions()->with('option', 'sub')->get() as $row) {
            $key = strtolower(trim(explode('|', (string) $row->option?->option_name, 2)[0]));
            if ($key === '') {
                continue;
            }

            if ($row->option?->isQuantity()) {
                $chosen[$key] = (int) $row->qty;
            } else {
                $chosen[$key] = trim(explode('|', (string) $row->sub?->option_name, 2)[0]);
            }
        }

        return $chosen;
    }

    /**
     * The first non-empty value among the sources, for each key in order.
     *
     * @param  array<int, array<string, mixed>>  $sources
     * @param  array<int, string>  $keys
     */
    private function pick(array $sources, array $keys, string $default): string
    {
        foreach ($sources as $source) {
            foreach ($keys as $key) {
                $value = trim((string) ($source[$key] ?? ''));
                if ($value !== '') {
                    return $value;
                }
            }
        }

        return $default;
    }

    /**
     * @return array<int, string>
     */
    private function sshKeys(array $cfg): array
    {
        $raw = (string) ($cfg['linode_ssh_keys'] ?? '');
        if ($raw === '') {
            return [];
        }

        return collect(preg_split('/[\r\n]+/', $raw) ?: [])
            ->map(fn ($line) => trim($line))
            ->filter(fn ($line) => (bool) preg_match('/^(ssh|ecdsa|sk)-/', $line))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    private function authorizedUsers(array $cfg): array
    {
        $raw = (string) ($cfg['linode_authorized_users'] ?? '');
        if ($raw === '') {
            return [];
        }

        return collect(preg_split('/[\r\n,]+/', $raw) ?: [])
            ->map(fn ($user) => trim($user))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function primaryIpv4(array $instance): string
    {
        $addresses = array_values(array_filter((array) ($instance['ipv4'] ?? []), 'is_string'));

        foreach ($addresses as $address) {
            if (filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) && ! $this->isPrivateIp($address)) {
                return $address;
            }
        }

        return (string) ($addresses[0] ?? '');
    }

    private function isPrivateIp(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
    }

    /**
     * A Linode label: 3-64 chars, letters, numbers, dashes and underscores,
     * starting and ending alphanumeric.
     */
    private function safeLabel(string $raw): string
    {
        $label = preg_replace('/[^A-Za-z0-9_-]+/', '-', $raw) ?? '';
        $label = trim($label, '-_');

        if (mb_strlen($label) < 3) {
            $label = 'pnlcs-'.$label;
        }

        return mb_substr($label, 0, 64);
    }
}
