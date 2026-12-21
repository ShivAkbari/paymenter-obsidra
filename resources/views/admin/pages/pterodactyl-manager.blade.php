<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Tabs --}}
        <div class="flex flex-wrap gap-2 border-b border-gray-200 dark:border-gray-700 pb-3">
            @foreach (['overview' => 'API & Credentials', 'infrastructure' => 'Nodes, Nests & Allocations', 'services' => 'Provisioned Services', 'logs' => 'Logs & Failed Jobs'] as $tab => $label)
                <button
                    type="button"
                    wire:click="$set('activeTab', '{{ $tab }}')"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition {{ $activeTab === $tab ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- Tab 1: API & Credentials --}}
        @if ($activeTab === 'overview')
            <div class="p-6 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">Pterodactyl Panel Connection</h3>
                        <p class="text-sm text-gray-500">Application API credentials are stored encrypted and never exposed to customers.</p>
                    </div>
                    @if ($connectionStatus === 'connected')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300">Connected</span>
                    @elseif ($connectionStatus === 'failed')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300">Disconnected</span>
                    @endif
                </div>

                @if ($connectionError)
                    <div class="p-3 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-sm text-red-700 dark:text-red-300">
                        {{ $connectionError }}
                    </div>
                @endif

                <form wire:submit="saveCredentials" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Server Integration Name</label>
                        <input type="text" wire:model="serverName" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Pterodactyl Panel URL</label>
                        <input type="url" wire:model="panelUrl" placeholder="https://panel.example.com" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" required>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">Application API Key {{ $selectedServerId ? '(leave blank to keep existing key)' : '' }}</label>
                        <input type="password" wire:model="apiKey" placeholder="ptla_..." class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    </div>
                    <div class="md:col-span-2 flex gap-3">
                        <x-filament::button type="submit">Save &amp; Test Connection</x-filament::button>
                        <x-filament::button type="button" color="gray" wire:click="testConnection">Test Connection</x-filament::button>
                        <x-filament::button type="button" color="info" wire:click="$set('activeTab', 'infrastructure'); loadInfrastructure()">Explore Panel Resources</x-filament::button>
                    </div>
                </form>
            </div>
        @endif

        {{-- Tab 2: Infrastructure Explorer --}}
        @if ($activeTab === 'infrastructure')
            <div class="space-y-6">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold">Live Pterodactyl Infrastructure</h3>
                    <x-filament::button type="button" wire:click="loadInfrastructure">Refresh from Panel</x-filament::button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Locations --}}
                    <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                        <h4 class="font-semibold mb-3">Locations ({{ count($locations) }})</h4>
                        <div class="space-y-2 text-sm">
                            @forelse ($locations as $loc)
                                <div class="flex justify-between p-2 rounded bg-gray-50 dark:bg-gray-800">
                                    <span><strong>#{{ $loc['attributes']['id'] }}</strong> {{ $loc['attributes']['short'] }}</span>
                                    <span class="text-gray-500">{{ $loc['attributes']['long'] }}</span>
                                </div>
                            @empty
                                <p class="text-gray-500">Click "Refresh from Panel" to load locations.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Nodes --}}
                    <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                        <h4 class="font-semibold mb-3">Nodes ({{ count($nodes) }})</h4>
                        <div class="space-y-2 text-sm">
                            @forelse ($nodes as $node)
                                @php $na = $node['attributes']; @endphp
                                <div class="flex items-center justify-between p-2 rounded bg-gray-50 dark:bg-gray-800">
                                    <div>
                                        <strong>#{{ $na['id'] }} {{ $na['name'] }}</strong>
                                        <div class="text-xs text-gray-500">RAM: {{ $na['allocated_resources']['memory'] ?? 0 }}/{{ $na['memory'] }} MiB · Disk: {{ $na['allocated_resources']['disk'] ?? 0 }}/{{ $na['disk'] }} MiB</div>
                                    </div>
                                    <button type="button" wire:click="loadAllocations({{ $na['id'] }})" class="text-xs text-primary-600 hover:underline">View Allocations</button>
                                </div>
                            @empty
                                <p class="text-gray-500">Click "Refresh from Panel" to load nodes.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Nests & Eggs --}}
                <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <h4 class="font-semibold mr-2">Nests &amp; Eggs:</h4>
                        @foreach ($nests as $nest)
                            <button type="button" wire:click="loadEggs({{ $nest['attributes']['id'] }})" class="px-3 py-1 rounded-full text-xs {{ $selectedNestId === $nest['attributes']['id'] ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-800' }}">
                                #{{ $nest['attributes']['id'] }} {{ $nest['attributes']['name'] }}
                            </button>
                        @endforeach
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                        @foreach ($eggs as $egg)
                            @php
                                $ea = $egg['attributes'];
                                $vars = $ea['relationships']['variables']['data'] ?? [];
                            @endphp
                            <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-800 space-y-1">
                                <div class="font-semibold">#{{ $ea['id'] }} — {{ $ea['name'] }}</div>
                                <div class="text-xs text-gray-500 truncate">Image: {{ $ea['docker_image'] }}</div>
                                @if (count($vars) > 0)
                                    <div class="text-xs text-gray-400">
                                        Vars: {{ implode(', ', array_map(fn($v) => $v['attributes']['env_variable'], $vars)) }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Node Allocations --}}
                @if (count($allocations) > 0)
                    <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                        <h4 class="font-semibold mb-3">Node #{{ $selectedNodeId }} Allocations ({{ count($allocations) }})</h4>
                        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-2 text-xs">
                            @foreach (array_slice($allocations, 0, 60) as $alloc)
                                @php $aa = $alloc['attributes']; @endphp
                                <div class="p-2 rounded border {{ $aa['assigned'] ? 'border-red-400/40 bg-red-50/40 dark:bg-red-900/20' : 'border-green-400/40 bg-green-50/40 dark:bg-green-900/20' }}">
                                    <div class="font-mono">{{ $aa['alias'] ?: $aa['ip'] }}:{{ $aa['port'] }}</div>
                                    <div class="text-[11px] {{ $aa['assigned'] ? 'text-red-500' : 'text-green-500' }}">{{ $aa['assigned'] ? 'Assigned' : 'Available' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Tab 3: Provisioned Services --}}
        @if ($activeTab === 'services')
            <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-800 text-gray-500">
                            <th class="py-2 pr-4">Service</th>
                            <th class="py-2 pr-4">Customer</th>
                            <th class="py-2 pr-4">Product</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2 pr-4">Pterodactyl ID</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse ($this->pterodactylServices as $svc)
                            @php
                                $pteroId = $svc->properties->where('key', 'pterodactyl_server_id')->first()?->value;
                                $pteroIdent = $svc->properties->where('key', 'pterodactyl_server_identifier')->first()?->value;
                            @endphp
                            <tr>
                                <td class="py-3 pr-4 font-medium">#{{ $svc->id }}</td>
                                <td class="py-3 pr-4">{{ $svc->user?->email }}</td>
                                <td class="py-3 pr-4">{{ $svc->product?->name }}</td>
                                <td class="py-3 pr-4">{{ ucfirst($svc->status) }}</td>
                                <td class="py-3 pr-4 font-mono text-xs">{{ $pteroId ? "#{$pteroId} ({$pteroIdent})" : 'Not provisioned' }}</td>
                                <td class="py-3 flex flex-wrap gap-2">
                                    <button type="button" wire:click="provisionService({{ $svc->id }})" class="px-2.5 py-1 rounded bg-primary-600 text-white text-xs">Provision / Retry</button>
                                    <button type="button" wire:click="suspendService({{ $svc->id }})" class="px-2.5 py-1 rounded bg-amber-600 text-white text-xs">Suspend</button>
                                    <button type="button" wire:click="unsuspendService({{ $svc->id }})" class="px-2.5 py-1 rounded bg-green-600 text-white text-xs">Unsuspend</button>
                                    <button type="button" wire:click="terminateService({{ $svc->id }})" wire:confirm="Terminate this Pterodactyl server?" class="px-2.5 py-1 rounded bg-red-600 text-white text-xs">Terminate</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-4 text-gray-500">No Pterodactyl services found yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Tab 4: Logs & Failed Jobs --}}
        @if ($activeTab === 'logs')
            <div class="space-y-6">
                <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                    <h4 class="font-semibold mb-3">Failed Provisioning Jobs ({{ $this->failedJobs->count() }})</h4>
                    <div class="space-y-2 text-xs">
                        @forelse ($this->failedJobs as $job)
                            <div class="flex items-center justify-between p-3 rounded bg-red-50/40 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                                <div class="min-w-0 pr-4">
                                    <div class="font-mono font-semibold">{{ $job->uuid }} · {{ $job->failed_at }}</div>
                                    <div class="text-red-600 dark:text-red-300 truncate">{{ Str::limit($job->exception, 180) }}</div>
                                </div>
                                <button type="button" wire:click="retryFailedJob('{{ $job->uuid }}')" class="px-3 py-1.5 rounded bg-primary-600 text-white shrink-0">Retry</button>
                            </div>
                        @empty
                            <p class="text-gray-500">No failed jobs.</p>
                        @endforelse
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                    <h4 class="font-semibold mb-3">Recent Pterodactyl Logs</h4>
                    <pre class="text-xs font-mono bg-gray-950 text-gray-200 p-4 rounded-lg overflow-x-auto max-h-80">{{ implode("\n", $this->recentLogs) ?: 'No Pterodactyl log entries yet.' }}</pre>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
