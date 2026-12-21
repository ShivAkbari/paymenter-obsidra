<x-filament-panels::page>
    <div class="space-y-6">
        <div class="flex flex-wrap gap-2 border-b border-gray-200 dark:border-gray-700 pb-3">
            <button type="button" wire:click="$set('activeTab', 'transactions')" class="px-4 py-2 rounded-lg text-sm font-medium {{ $activeTab === 'transactions' ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300' }}">
                Transactions ({{ $this->orders->count() }})
            </button>
            <button type="button" wire:click="$set('activeTab', 'webhooks')" class="px-4 py-2 rounded-lg text-sm font-medium {{ $activeTab === 'webhooks' ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300' }}">
                Webhook Events ({{ $this->webhookEvents->count() }})
            </button>
        </div>

        @if ($activeTab === 'transactions')
            <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-800 text-gray-500">
                            <th class="py-2 pr-4">Payment ID</th>
                            <th class="py-2 pr-4">Razorpay Order ID</th>
                            <th class="py-2 pr-4">Customer</th>
                            <th class="py-2 pr-4">Invoice</th>
                            <th class="py-2 pr-4">Amount</th>
                            <th class="py-2 pr-4">Method</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2 pr-4">Refund</th>
                            <th class="py-2 pr-4">Date</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse ($this->orders as $ord)
                            <tr>
                                <td class="py-3 pr-4 font-mono text-xs">{{ $ord->razorpay_payment_id ?: '—' }}</td>
                                <td class="py-3 pr-4 font-mono text-xs">{{ $ord->razorpay_order_id }}</td>
                                <td class="py-3 pr-4">{{ $ord->user?->email }}</td>
                                <td class="py-3 pr-4">
                                    @if ($ord->invoice)
                                        <a href="{{ \App\Admin\Resources\InvoiceResource::getUrl('edit', ['record' => $ord->invoice]) }}" class="text-primary-600 hover:underline">#{{ $ord->invoice->number ?: $ord->invoice->id }}</a>
                                    @endif
                                </td>
                                <td class="py-3 pr-4 tabular-nums">{{ number_format($ord->amount / 100, 2) }} {{ $ord->currency }}</td>
                                <td class="py-3 pr-4 uppercase text-xs">{{ $ord->method ?: '—' }}</td>
                                <td class="py-3 pr-4">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $ord->status === 'paid' ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300' : ($ord->status === 'failed' ? 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300') }}">
                                        {{ ucfirst(str_replace('_', ' ', $ord->status)) }}
                                    </span>
                                </td>
                                <td class="py-3 pr-4 text-xs">{{ $ord->refund_status ?: 'None' }}</td>
                                <td class="py-3 pr-4 text-xs text-gray-500">{{ ($ord->paid_at ?? $ord->created_at)->format('Y-m-d H:i') }}</td>
                                <td class="py-3">
                                    @if ($ord->status === 'paid' && $ord->razorpay_payment_id)
                                        <button type="button" wire:click="refundOrder({{ $ord->id }})" wire:confirm="Initiate full Razorpay refund for {{ $ord->razorpay_payment_id }}?" class="px-2.5 py-1 rounded bg-red-600 text-white text-xs">
                                            Refund
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="py-4 text-gray-500">No Razorpay transactions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-800 text-gray-500">
                            <th class="py-2 pr-4">Event ID</th>
                            <th class="py-2 pr-4">Event Type</th>
                            <th class="py-2 pr-4">Order ID</th>
                            <th class="py-2 pr-4">Payment ID</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2">Processed At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse ($this->webhookEvents as $ev)
                            <tr>
                                <td class="py-2 pr-4 font-mono text-xs">{{ Str::limit($ev->event_id, 24) }}</td>
                                <td class="py-2 pr-4 font-mono text-xs">{{ $ev->event_type }}</td>
                                <td class="py-2 pr-4 font-mono text-xs">{{ $ev->razorpay_order_id ?: '—' }}</td>
                                <td class="py-2 pr-4 font-mono text-xs">{{ $ev->razorpay_payment_id ?: '—' }}</td>
                                <td class="py-2 pr-4 text-xs">{{ $ev->status }}</td>
                                <td class="py-2 text-xs text-gray-500">{{ $ev->processed_at?->format('Y-m-d H:i:s') ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-4 text-gray-500">No webhook events recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-filament-panels::page>
