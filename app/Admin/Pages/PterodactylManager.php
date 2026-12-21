<?php

namespace App\Admin\Pages;

use App\Helpers\ExtensionHelper;
use App\Jobs\Server\CreateJob;
use App\Jobs\Server\SuspendJob;
use App\Jobs\Server\TerminateJob;
use App\Jobs\Server\UnsuspendJob;
use App\Models\Server;
use App\Models\Service;
use Exception;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Paymenter\Extensions\Servers\Pterodactyl\Pterodactyl;

class PterodactylManager extends Page
{
    protected static string|\UnitEnum|null $navigationGroup = 'Extensions';

    protected static ?string $navigationLabel = 'Pterodactyl';

    protected static ?string $title = 'Pterodactyl Provisioning';

    protected static string|\BackedEnum|null $navigationIcon = 'ri-server-line';

    protected static string|\BackedEnum|null $activeNavigationIcon = 'ri-server-fill';

    protected static ?string $slug = 'pterodactyl';

    protected string $view = 'admin.pages.pterodactyl-manager';

    public ?int $selectedServerId = null;

    public string $activeTab = 'overview';

    public string $panelUrl = '';

    public string $apiKey = '';

    public string $serverName = 'Pterodactyl Panel';

    public ?string $connectionStatus = null;

    public ?string $connectionError = null;

    public array $locations = [];

    public array $nodes = [];

    public array $nests = [];

    public array $eggs = [];

    public ?int $selectedNestId = null;

    public ?int $selectedNodeId = null;

    public array $allocations = [];

    public static function canAccess(): bool
    {
        return Auth::user()?->hasPermission('admin.servers.viewAny') ?? false;
    }

    public function mount(): void
    {
        $server = Server::where('extension', 'Pterodactyl')->first();
        if ($server) {
            $this->selectedServerId = $server->id;
            $this->serverName = $server->name;
            $this->panelUrl = (string) ($server->settings->where('key', 'host')->first()?->value ?? '');
        }
    }

    public function saveCredentials(): void
    {
        $this->validate([
            'serverName' => 'required|string|max:255',
            'panelUrl' => 'required|url',
            'apiKey' => $this->selectedServerId ? 'nullable|string' : 'required|string',
        ]);

        $server = $this->selectedServerId
            ? Server::find($this->selectedServerId)
            : Server::create(['name' => $this->serverName, 'extension' => 'Pterodactyl', 'type' => 'server', 'enabled' => true]);

        if (!$server) {
            $server = Server::create(['name' => $this->serverName, 'extension' => 'Pterodactyl', 'type' => 'server', 'enabled' => true]);
        }

        $server->update(['name' => $this->serverName]);
        $server->settings()->updateOrCreate(['key' => 'host'], ['value' => rtrim($this->panelUrl, '/'), 'encrypted' => false]);

        if ($this->apiKey !== '') {
            $server->settings()->updateOrCreate(['key' => 'api_key'], ['value' => $this->apiKey, 'encrypted' => true]);
            $this->apiKey = '';
        }

        $this->selectedServerId = $server->id;

        Notification::make()
            ->title('Pterodactyl credentials saved')
            ->success()
            ->send();

        $this->testConnection();
    }

    private function getExtension(): ?Pterodactyl
    {
        if (!$this->selectedServerId) {
            return null;
        }
        $server = Server::with('settings')->find($this->selectedServerId);
        if (!$server) {
            return null;
        }

        $config = $server->settings->pluck('value', 'key')->toArray();

        return new Pterodactyl($config);
    }

    public function testConnection(): void
    {
        $this->connectionStatus = null;
        $this->connectionError = null;

        try {
            $ext = $this->getExtension();
            if (!$ext) {
                throw new Exception('No Pterodactyl server configuration found.');
            }
            $result = $ext->testConfig();
            if ($result === true) {
                $this->connectionStatus = 'connected';
                Notification::make()->title('Connected to Pterodactyl Panel')->success()->send();
            } else {
                $this->connectionStatus = 'failed';
                $this->connectionError = (string) $result;
                Notification::make()->title('Connection failed')->body((string) $result)->danger()->send();
            }
        } catch (Exception $e) {
            $this->connectionStatus = 'failed';
            $this->connectionError = $e->getMessage();
            Notification::make()->title('Connection failed')->body($e->getMessage())->danger()->send();
        }
    }

    public function loadInfrastructure(): void
    {
        try {
            $ext = $this->getExtension();
            if (!$ext) {
                throw new Exception('Configure Pterodactyl credentials first.');
            }
            $this->locations = $ext->request('/api/application/locations')['data'] ?? [];
            $this->nodes = $ext->request('/api/application/nodes')['data'] ?? [];
            $this->nests = $ext->request('/api/application/nests')['data'] ?? [];

            if (!$this->selectedNestId && count($this->nests) > 0) {
                $this->selectedNestId = $this->nests[0]['attributes']['id'];
            }
            if ($this->selectedNestId) {
                $this->loadEggs($this->selectedNestId);
            }
            if (!$this->selectedNodeId && count($this->nodes) > 0) {
                $this->selectedNodeId = $this->nodes[0]['attributes']['id'];
            }
            if ($this->selectedNodeId) {
                $this->loadAllocations($this->selectedNodeId);
            }

            $this->connectionStatus = 'connected';
        } catch (Exception $e) {
            $this->connectionStatus = 'failed';
            $this->connectionError = $e->getMessage();
            Notification::make()->title('Failed to load infrastructure')->body($e->getMessage())->danger()->send();
        }
    }

    public function loadEggs(int $nestId): void
    {
        $this->selectedNestId = $nestId;
        try {
            $ext = $this->getExtension();
            if ($ext) {
                $this->eggs = $ext->request('/api/application/nests/' . $nestId . '/eggs', 'get', ['include' => 'variables'])['data'] ?? [];
            }
        } catch (Exception $e) {
            Notification::make()->title('Failed to load eggs')->body($e->getMessage())->danger()->send();
        }
    }

    public function loadAllocations(int $nodeId): void
    {
        $this->selectedNodeId = $nodeId;
        try {
            $ext = $this->getExtension();
            if ($ext) {
                $this->allocations = $ext->request('/api/application/nodes/' . $nodeId . '/allocations')['data'] ?? [];
            }
        } catch (Exception $e) {
            Notification::make()->title('Failed to load allocations')->body($e->getMessage())->danger()->send();
        }
    }

    public function provisionService(int $serviceId): void
    {
        try {
            $service = Service::findOrFail($serviceId);
            CreateJob::dispatchSync($service, false);
            Notification::make()->title("Service #{$serviceId} provisioned")->success()->send();
        } catch (Exception $e) {
            Notification::make()->title("Provisioning failed for #{$serviceId}")->body($e->getMessage())->danger()->send();
        }
    }

    public function suspendService(int $serviceId): void
    {
        try {
            $service = Service::findOrFail($serviceId);
            SuspendJob::dispatchSync($service, false);
            $service->update(['status' => Service::STATUS_SUSPENDED]);
            Notification::make()->title("Service #{$serviceId} suspended")->success()->send();
        } catch (Exception $e) {
            Notification::make()->title("Suspend failed for #{$serviceId}")->body($e->getMessage())->danger()->send();
        }
    }

    public function unsuspendService(int $serviceId): void
    {
        try {
            $service = Service::findOrFail($serviceId);
            UnsuspendJob::dispatchSync($service, false);
            $service->update(['status' => Service::STATUS_ACTIVE]);
            Notification::make()->title("Service #{$serviceId} unsuspended")->success()->send();
        } catch (Exception $e) {
            Notification::make()->title("Unsuspend failed for #{$serviceId}")->body($e->getMessage())->danger()->send();
        }
    }

    public function terminateService(int $serviceId): void
    {
        try {
            $service = Service::findOrFail($serviceId);
            TerminateJob::dispatchSync($service, false);
            $service->update(['status' => Service::STATUS_CANCELLED]);
            Notification::make()->title("Service #{$serviceId} terminated")->success()->send();
        } catch (Exception $e) {
            Notification::make()->title("Terminate failed for #{$serviceId}")->body($e->getMessage())->danger()->send();
        }
    }

    public function retryFailedJob(string $uuid): void
    {
        try {
            Artisan::call('queue:retry', ['id' => [$uuid]]);
            Notification::make()->title('Job queued for retry')->success()->send();
        } catch (Exception $e) {
            Notification::make()->title('Retry failed')->body($e->getMessage())->danger()->send();
        }
    }

    public function getPterodactylServicesProperty()
    {
        return Service::with(['user', 'product.server', 'properties'])
            ->whereHas('product.server', fn ($q) => $q->where('extension', 'Pterodactyl'))
            ->latest('id')
            ->limit(50)
            ->get();
    }

    public function getFailedJobsProperty()
    {
        return DB::table('failed_jobs')->orderByDesc('failed_at')->limit(20)->get();
    }

    public function getRecentLogsProperty(): array
    {
        $files = glob(storage_path('logs/laravel*.log'));
        if (!$files) {
            return [];
        }
        rsort($files);
        $content = File::get($files[0]);
        $lines = array_filter(explode("\n", $content), fn ($line) => str_contains(strtolower($line), 'pterodactyl'));

        return array_slice(array_reverse($lines), 0, 40);
    }
}
