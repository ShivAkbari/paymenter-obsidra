<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        {{-- Tabs --}}
        <x-filament::tabs>
            @foreach (['overview' => 'API & Credentials', 'infrastructure' => 'Nodes, Nests & Allocations', 'services' => 'Provisioned Services', 'logs' => 'Logs & Failed Jobs'] as $tab => $label)
                <x-filament::tabs.item
                    :active="$activeTab === $tab"
                    wire:click="$set('activeTab', '{{ $tab }}')"
                >
                    {{ $label }}
                </x-filament::tabs.item>
            @endforeach
        </x-filament::tabs>

        {{-- Tab 1: API & Credentials --}}
        @if ($activeTab === 'overview')
            <x-filament::section>
                <x-slot name="heading">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                        <span>Pterodactyl Panel Connection</span>
                        @if ($connectionStatus === 'connected')
                            <x-filament::badge color="success">Connected</x-filament::badge>
                        @elseif ($connectionStatus === 'failed')
                            <x-filament::badge color="danger">Disconnected</x-filament::badge>
                        @endif
                    </div>
                </x-slot>
                <x-slot name="description">
                    Application API credentials are stored encrypted and never exposed to customers.
                </x-slot>

                @if ($connectionError)
                    <div style="margin-bottom: 1rem; padding: 0.75rem 1rem; border-radius: 0.5rem; background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.35); color: #fca5a5; font-size: 0.875rem;">
                        {{ $connectionError }}
                    </div>
                @endif

                <form wire:submit="saveCredentials" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.25rem;">
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">Server Integration Name</label>
                        <x-filament::input.wrapper>
                            <x-filament::input type="text" wire:model="serverName" required />
                        </x-filament::input.wrapper>
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">Pterodactyl Panel URL</label>
                        <x-filament::input.wrapper>
                            <x-filament::input type="url" wire:model="panelUrl" placeholder="https://panel.example.com" required />
                        </x-filament::input.wrapper>
                    </div>

                    <div style="grid-column: 1 / -1;">
                        <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">
                            Application API Key {{ $selectedServerId ? '(leave blank to keep existing key)' : '' }}
                        </label>
                        <x-filament::input.wrapper>
                            <x-filament::input type="password" wire:model="apiKey" placeholder="ptla_..." />
                        </x-filament::input.wrapper>
                    </div>

                    <div style="grid-column: 1 / -1; display: flex; flex-wrap: wrap; gap: 0.75rem; padding-top: 0.25rem;">
                        <x-filament::button type="submit">Save &amp; Test Connection</x-filament::button>
                        <x-filament::button type="button" color="gray" wire:click="testConnection">Test Connection</x-filament::button>
                        <x-filament::button type="button" color="info" wire:click="$set('activeTab', 'infrastructure'); loadInfrastructure()">Explore Panel Resources</x-filament::button>
                    </div>
                </form>
            </x-filament::section>
        @endif

        {{-- Tab 2: Infrastructure Explorer --}}
        @if ($activeTab === 'infrastructure')
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="font-size: 1.125rem; font-weight: 600;">Live Pterodactyl Infrastructure</h3>
                    <x-filament::button type="button" wire:click="loadInfrastructure">Refresh from Panel</x-filament::button>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                    <x-filament::section>
                        <x-slot name="heading">Locations ({{ count($locations) }})</x-slot>
                        <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.875rem;">
                            @forelse ($locations as $loc)
                                <div style="display: flex; justify-content: space-between; padding: 0.625rem 0.75rem; border-radius: 0.5rem; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
                                    <span><strong>#{{ $loc['attributes']['id'] }}</strong> {{ $loc['attributes']['short'] }}</span>
                                    <span style="opacity: 0.7;">{{ $loc['attributes']['long'] }}</span>
                                </div>
                            @empty
                                <p style="opacity: 0.6;">Click "Refresh from Panel" to load locations.</p>
                            @endforelse
                        </div>
                    </x-filament::section>

                    <x-filament::section>
                        <x-slot name="heading">Nodes ({{ count($nodes) }})</x-slot>
                        <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.875rem;">
                            @forelse ($nodes as $node)
                                @php $na = $node['attributes']; @endphp
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.625rem 0.75rem; border-radius: 0.5rem; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
                                    <div>
                                        <strong>#{{ $na['id'] }} {{ $na['name'] }}</strong>
                                        <div style="font-size: 0.75rem; opacity: 0.7;">
                                            RAM: {{ $na['allocated_resources']['memory'] ?? 0 }}/{{ $na['memory'] }} MiB · Disk: {{ $na['allocated_resources']['disk'] ?? 0 }}/{{ $na['disk'] }} MiB
                                        </div>
                                    </div>
                                    <x-filament::button size="xs" color="gray" wire:click="loadAllocations({{ $na['id'] }})">Allocations</x-filament::button>
                                </div>
                            @empty
                                <p style="opacity: 0.6;">Click "Refresh from Panel" to load nodes.</p>
                            @endforelse
                        </div>
                    </x-filament::section>
                </div>

                <x-filament::section>
                    <x-slot name="heading">Nests &amp; Eggs</x-slot>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;">
                        @foreach ($nests as $nest)
                            <x-filament::button
                                size="xs"
                                :color="$selectedNestId === $nest['attributes']['id'] ? 'primary' : 'gray'"
                                wire:click="loadEggs({{ $nest['attributes']['id'] }})"
                            >
                                #{{ $nest['attributes']['id'] }} {{ $nest['attributes']['name'] }}
                            </x-filament::button>
                        @endforeach
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 0.75rem; font-size: 0.875rem;">
                        @foreach ($eggs as $egg)
                            @php
                                $ea = $egg['attributes'];
                                $vars = $ea['relationships']['variables']['data'] ?? [];
                            @endphp
                            <div style="padding: 0.75rem; border-radius: 0.5rem; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
                                <div style="font-weight: 600;">#{{ $ea['id'] }} — {{ $ea['name'] }}</div>
                                <div style="font-size: 0.75rem; opacity: 0.65; word-break: break-all;">{{ $ea['docker_image'] }}</div>
                                @if (count($vars) > 0)
                                    <div style="font-size: 0.75rem; opacity: 0.75; margin-top: 0.35rem;">
                                        Vars: {{ implode(', ', array_map(fn($v) => $v['attributes']['env_variable'], $vars)) }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </x-filament::section>

                @if (count($allocations) > 0)
                    <x-filament::section>
                        <x-slot name="heading">Node #{{ $selectedNodeId }} Allocations ({{ count($allocations) }})</x-slot>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 0.5rem; font-size: 0.75rem;">
                            @foreach (array_slice($allocations, 0, 60) as $alloc)
                                @php $aa = $alloc['attributes']; @endphp
                                <div style="padding: 0.5rem 0.625rem; border-radius: 0.5rem; border: 1px solid {{ $aa['assigned'] ? 'rgba(239,68,68,0.4)' : 'rgba(34,197,94,0.4)' }}; background: {{ $aa['assigned'] ? 'rgba(239,68,68,0.1)' : 'rgba(34,197,94,0.1)' }};">
                                    <div style="font-family: monospace;">{{ $aa['alias'] ?: $aa['ip'] }}:{{ $aa['port'] }}</div>
                                    <div style="color: {{ $aa['assigned'] ? '#f87171' : '#4ade80' }};">{{ $aa['assigned'] ? 'Assigned' : 'Available' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </x-filament::section>
                @endif
            </div>
        @endif

        {{-- Tab 3: Provisioned Services --}}
        @if ($activeTab === 'services')
            <x-filament::section>
                <x-slot name="heading">Provisioned Services</x-slot>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; font-size: 0.875rem; text-align: left; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); opacity: 0.7;">
                                <th style="padding: 0.625rem 0.75rem;">Service</th>
                                <th style="padding: 0.625rem 0.75rem;">Customer</th>
                                <th style="padding: 0.625rem 0.75rem;">Product</th>
                                <th style="padding: 0.625rem 0.75rem;">Status</th>
                                <th style="padding: 0.625rem 0.75rem;">Pterodactyl ID</th>
                                <th style="padding: 0.625rem 0.75rem;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->pterodactylServices as $svc)
                                @php
                                    $pteroId = $svc->properties->where('key', 'pterodactyl_server_id')->first()?->value;
                                    $pteroIdent = $svc->properties->where('key', 'pterodactyl_server_identifier')->first()?->value;
                                @endphp
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                                    <td style="padding: 0.75rem; font-weight: 600;">#{{ $svc->id }}</td>
                                    <td style="padding: 0.75rem;">{{ $svc->user?->email }}</td>
                                    <td style="padding: 0.75rem;">{{ $svc->product?->name }}</td>
                                    <td style="padding: 0.75rem;">{{ ucfirst($svc->status) }}</td>
                                    <td style="padding: 0.75rem; font-family: monospace; font-size: 0.75rem;">{{ $pteroId ? "#{$pteroId} ({$pteroIdent})" : 'Not provisioned' }}</td>
                                    <td style="padding: 0.75rem; display: flex; flex-wrap: wrap; gap: 0.4rem;">
                                        <x-filament::button size="xs" wire:click="provisionService({{ $svc->id }})">Provision / Retry</x-filament::button>
                                        <x-filament::button size="xs" color="warning" wire:click="suspendService({{ $svc->id }})">Suspend</x-filament::button>
                                        <x-filament::button size="xs" color="success" wire:click="unsuspendService({{ $svc->id }})">Unsuspend</x-filament::button>
                                        <x-filament::button size="xs" color="danger" wire:click="terminateService({{ $svc->id }})" wire:confirm="Terminate this Pterodactyl server?">Terminate</x-filament::button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" style="padding: 1rem; opacity: 0.6;">No Pterodactyl services found yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @endif

        {{-- Tab 4: Logs & Failed Jobs --}}
        @if ($activeTab === 'logs')
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <x-filament::section>
                    <x-slot name="heading">Failed Provisioning Jobs ({{ $this->failedJobs->count() }})</x-slot>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.75rem;">
                        @forelse ($this->failedJobs as $job)
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 0.75rem; border-radius: 0.5rem; background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3);">
                                <div style="min-width: 0;">
                                    <div style="font-family: monospace; font-weight: 600;">{{ $job->uuid }} · {{ $job->failed_at }}</div>
                                    <div style="color: #fca5a5; word-break: break-word;">{{ Str::limit($job->exception, 180) }}</div>
                                </div>
                                <x-filament::button size="xs" wire:click="retryFailedJob('{{ $job->uuid }}')">Retry</x-filament::button>
                            </div>
                        @empty
                            <p style="opacity: 0.6;">No failed jobs.</p>
                        @endforelse
                    </div>
                </x-filament::section>

                <x-filament::section>
                    <x-slot name="heading">Recent Pterodactyl Logs</x-slot>
                    <pre style="font-size: 0.75rem; font-family: monospace; background: #090a0f; color: #e5e7eb; padding: 1rem; border-radius: 0.5rem; overflow-x: auto; max-height: 20rem;">{{ implode("\n", $this->recentLogs) ?: 'No Pterodactyl log entries yet.' }}</pre>
                </x-filament::section>
            </div>
        @endif
    </div>
</x-filament-panels::page>
