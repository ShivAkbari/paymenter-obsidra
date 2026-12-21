<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <x-filament::tabs>
            <x-filament::tabs.item :active="$activeTab === 'transactions'" wire:click="$set('activeTab', 'transactions')">
                Transactions ({{ $this->orders->count() }})
            </x-filament::tabs.item>
            <x-filament::tabs.item :active="$activeTab === 'webhooks'" wire:click="$set('activeTab', 'webhooks')">
                Webhook Events ({{ $this->webhookEvents->count() }})
            </x-filament::tabs.item>
        </x-filament::tabs>

        @if ($activeTab === 'transactions')
            <x-filament::section>
                <x-slot name="heading">Razorpay Transactions</x-slot>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; font-size: 0.875rem; text-align: left; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); opacity: 0.7;">
                                <th style="padding: 0.625rem 0.75rem;">Payment ID</th>
                                <th style="padding: 0.625rem 0.75rem;">Razorpay Order ID</th>
                                <th style="padding: 0.625rem 0.75rem;">Customer</th>
                                <th style="padding: 0.625rem 0.75rem;">Invoice</th>
                                <th style="padding: 0.625rem 0.75rem;">Amount</th>
                                <th style="padding: 0.625rem 0.75rem;">Method</th>
                                <th style="padding: 0.625rem 0.75rem;">Status</th>
                                <th style="padding: 0.625rem 0.75rem;">Refund</th>
                                <th style="padding: 0.625rem 0.75rem;">Date</th>
                                <th style="padding: 0.625rem 0.75rem;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->orders as $ord)
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                                    <td style="padding: 0.75rem; font-family: monospace; font-size: 0.75rem;">{{ $ord->razorpay_payment_id ?: '—' }}</td>
                                    <td style="padding: 0.75rem; font-family: monospace; font-size: 0.75rem;">{{ $ord->razorpay_order_id }}</td>
                                    <td style="padding: 0.75rem;">{{ $ord->user?->email }}</td>
                                    <td style="padding: 0.75rem;">
                                        @if ($ord->invoice)
                                            <a href="{{ \App\Admin\Resources\InvoiceResource::getUrl('edit', ['record' => $ord->invoice]) }}" style="color: #818cf8; text-decoration: underline;">#{{ $ord->invoice->number ?: $ord->invoice->id }}</a>
                                        @endif
                                    </td>
                                    <td style="padding: 0.75rem; font-variant-numeric: tabular-nums;">{{ number_format($ord->amount / 100, 2) }} {{ $ord->currency }}</td>
                                    <td style="padding: 0.75rem; text-transform: uppercase; font-size: 0.75rem;">{{ $ord->method ?: '—' }}</td>
                                    <td style="padding: 0.75rem;">
                                        <x-filament::badge :color="$ord->status === 'paid' ? 'success' : ($ord->status === 'failed' ? 'danger' : 'gray')">
                                            {{ ucfirst(str_replace('_', ' ', $ord->status)) }}
                                        </x-filament::badge>
                                    </td>
                                    <td style="padding: 0.75rem; font-size: 0.75rem;">{{ $ord->refund_status ?: 'None' }}</td>
                                    <td style="padding: 0.75rem; font-size: 0.75rem; opacity: 0.7;">{{ ($ord->paid_at ?? $ord->created_at)->format('Y-m-d H:i') }}</td>
                                    <td style="padding: 0.75rem;">
                                        @if ($ord->status === 'paid' && $ord->razorpay_payment_id)
                                            <x-filament::button size="xs" color="danger" wire:click="refundOrder({{ $ord->id }})" wire:confirm="Initiate full Razorpay refund for {{ $ord->razorpay_payment_id }}?">
                                                Refund
                                            </x-filament::button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="10" style="padding: 1rem; opacity: 0.6;">No Razorpay transactions yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @else
            <x-filament::section>
                <x-slot name="heading">Webhook Events</x-slot>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; font-size: 0.875rem; text-align: left; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); opacity: 0.7;">
                                <th style="padding: 0.625rem 0.75rem;">Event ID</th>
                                <th style="padding: 0.625rem 0.75rem;">Event Type</th>
                                <th style="padding: 0.625rem 0.75rem;">Order ID</th>
                                <th style="padding: 0.625rem 0.75rem;">Payment ID</th>
                                <th style="padding: 0.625rem 0.75rem;">Status</th>
                                <th style="padding: 0.625rem 0.75rem;">Processed At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->webhookEvents as $ev)
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                                    <td style="padding: 0.625rem 0.75rem; font-family: monospace; font-size: 0.75rem;">{{ Str::limit($ev->event_id, 24) }}</td>
                                    <td style="padding: 0.625rem 0.75rem; font-family: monospace; font-size: 0.75rem;">{{ $ev->event_type }}</td>
                                    <td style="padding: 0.625rem 0.75rem; font-family: monospace; font-size: 0.75rem;">{{ $ev->razorpay_order_id ?: '—' }}</td>
                                    <td style="padding: 0.625rem 0.75rem; font-family: monospace; font-size: 0.75rem;">{{ $ev->razorpay_payment_id ?: '—' }}</td>
                                    <td style="padding: 0.625rem 0.75rem; font-size: 0.75rem;">{{ $ev->status }}</td>
                                    <td style="padding: 0.625rem 0.75rem; font-size: 0.75rem; opacity: 0.7;">{{ $ev->processed_at?->format('Y-m-d H:i:s') ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" style="padding: 1rem; opacity: 0.6;">No webhook events recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
