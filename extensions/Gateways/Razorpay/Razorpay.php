<?php

namespace Paymenter\Extensions\Gateways\Razorpay;

use App\Attributes\ExtensionMeta;
use App\Classes\Extension\Gateway;
use App\Exceptions\DisplayException;
use App\Helpers\ExtensionHelper;
use App\Models\Extension;
use App\Models\Invoice;
use App\Models\InvoiceTransaction;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Paymenter\Extensions\Gateways\Razorpay\Models\RazorpayOrder;
use Paymenter\Extensions\Gateways\Razorpay\Models\RazorpayWebhookEvent;

#[ExtensionMeta(
    name: 'Razorpay',
    description: 'Accept UPI, Credit/Debit Cards, Netbanking, and Wallets via Razorpay.',
    version: '1.0.0',
    author: 'OBSIDRA',
    url: 'https://razorpay.com/docs/',
    icon: 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2NCA2NCI+PHJlY3Qgd2lkdGg9IjY0IiBoZWlnaHQ9IjY0IiByeD0iMTQiIGZpbGw9IiMwNzI2NTQiLz48cGF0aCBkPSJNMzkuNyAxNEwyMi41IDQ5aDcuOGw2LjktMTQuNkw0NC41IDQ5SDUybC03LjQtMTUuNEw0OSAxNEgzOS43eiIgZmlsbD0iIzMzOTVGRiIvPjxwYXRoIGQ9Ik0yMS42IDI1LjJMMTIgNDloNy44bDkuNi0yMy44aC03Ljh6IiBmaWxsPSIjNTI4RkYwIi8+PC9zdmc+'
)]
class Razorpay extends Gateway
{
    private const API_BASE = 'https://api.razorpay.com/v1';

    private const ZERO_DECIMAL_CURRENCIES = [
        'BIF', 'CLP', 'DJF', 'GNF', 'ISK', 'JPY', 'KMF', 'KRW',
        'MGA', 'PYG', 'RWF', 'UGX', 'VND', 'VUV', 'XAF', 'XOF', 'XPF',
    ];

    private const THREE_DECIMAL_CURRENCIES = [
        'BHD', 'JOD', 'KWD', 'OMR', 'TND',
    ];

    private const SUPPORTED_CURRENCIES = [
        'INR', 'USD', 'EUR', 'GBP', 'SGD', 'AED', 'AUD', 'CAD', 'CHF',
        'CNY', 'HKD', 'JPY', 'MYR', 'NZD', 'QAR', 'SAR', 'SEK', 'THB',
        'ZAR', 'BHD', 'KWD', 'OMR',
    ];

    public function boot(): void
    {
        require __DIR__ . '/routes.php';
        View::addNamespace('gateways.razorpay', __DIR__ . '/resources/views');
    }

    public function getConfig($values = []): array
    {
        return [
            [
                'name' => 'key_id',
                'label' => 'Razorpay Key ID',
                'placeholder' => 'rzp_test_... or rzp_live_...',
                'type' => 'text',
                'description' => 'Your Razorpay Key ID from Dashboard → Settings → API Keys.',
                'required' => true,
            ],
            [
                'name' => 'key_secret',
                'label' => 'Razorpay Key Secret',
                'placeholder' => 'Enter Key Secret',
                'type' => 'text',
                'encrypted' => true,
                'description' => 'Encrypted at rest and never exposed to frontend JavaScript.',
                'required' => true,
            ],
            [
                'name' => 'webhook_secret',
                'label' => 'Razorpay Webhook Secret',
                'placeholder' => 'Enter Webhook Secret',
                'type' => 'text',
                'encrypted' => true,
                'description' => 'Configure webhook URL: ' . url('/extensions/razorpay/webhook'),
                'required' => false,
            ],
            [
                'name' => 'test_mode',
                'label' => 'Test Mode',
                'type' => 'checkbox',
                'default' => true,
                'description' => 'Enable for Razorpay Test Mode (rzp_test_*). Disable for Live Mode (rzp_live_*).',
                'required' => false,
            ],
            [
                'name' => 'display_name',
                'label' => 'Display Name',
                'type' => 'text',
                'default' => 'Razorpay (UPI, Cards, Netbanking)',
                'description' => 'Optional display name shown to customers.',
                'required' => false,
            ],
            [
                'name' => 'description',
                'label' => 'Description',
                'type' => 'text',
                'description' => 'Optional description shown during checkout.',
                'required' => false,
            ],
        ];
    }

    private function loadGatewayConfig(): array
    {
        $gateway = \App\Models\Gateway::with('settings')
            ->where('extension', 'Razorpay')
            ->first();

        if (!$gateway) {
            throw new Exception('Razorpay gateway is not configured.');
        }

        return $gateway->settings->pluck('value', 'key')->toArray();
    }

    private function apiRequest(string $method, string $path, array $data = [], ?array $overrideConfig = null): array
    {
        $keyId = $overrideConfig['key_id'] ?? $this->config('key_id');
        $keySecret = $overrideConfig['key_secret'] ?? $this->config('key_secret');

        if (empty($keyId) || empty($keySecret)) {
            throw new Exception('Razorpay Key ID and Key Secret are required.');
        }

        $response = Http::withBasicAuth($keyId, $keySecret)
            ->acceptJson()
            ->connectTimeout(10)
            ->timeout(25)
            ->{strtolower($method)}(self::API_BASE . $path, $data);

        if (!$response->successful()) {
            $err = $response->json('error.description') ?? $response->body() ?? ('HTTP ' . $response->status());
            Log::error('Razorpay API request failed', [
                'path' => $path,
                'status' => $response->status(),
                'error' => $err,
            ]);
            throw new Exception('Razorpay API error: ' . $err);
        }

        return $response->json() ?? [];
    }

    public function testConfig(): bool|string
    {
        try {
            $keyId = (string) $this->config('key_id');
            $testMode = filter_var($this->config('test_mode'), FILTER_VALIDATE_BOOLEAN);

            if ($testMode && !str_starts_with($keyId, 'rzp_test_')) {
                return 'Test Mode is enabled, so Key ID must start with rzp_test_.';
            }
            if (!$testMode && !str_starts_with($keyId, 'rzp_live_')) {
                return 'Live Mode is enabled, so Key ID must start with rzp_live_.';
            }

            $this->apiRequest('get', '/orders', ['count' => 1]);

            return true;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function getCurrencyDecimals(string $currency): int
    {
        $code = strtoupper($currency);
        if (in_array($code, self::ZERO_DECIMAL_CURRENCIES, true)) {
            return 0;
        }
        if (in_array($code, self::THREE_DECIMAL_CURRENCIES, true)) {
            return 3;
        }

        return 2;
    }

    public function toMinorUnits(float $amount, string $currency): int
    {
        $code = strtoupper($currency);
        if (!in_array($code, self::SUPPORTED_CURRENCIES, true)) {
            throw new DisplayException("Currency {$code} is not supported by Razorpay.");
        }

        $decimals = $this->getCurrencyDecimals($code);

        return (int) round($amount * (10 ** $decimals));
    }

    public function fromMinorUnits(int $minorAmount, string $currency): float
    {
        $decimals = $this->getCurrencyDecimals($currency);

        return round($minorAmount / (10 ** $decimals), $decimals);
    }

    public function pay(Invoice $invoice, $total)
    {
        if ($invoice->status === Invoice::STATUS_PAID) {
            throw new DisplayException('This invoice has already been paid.');
        }

        $amount = (float) $total;
        if ($amount <= 0) {
            throw new DisplayException('Invoice payable amount must be greater than zero.');
        }

        $currency = strtoupper((string) $invoice->currency_code);
        $amountMinor = $this->toMinorUnits($amount, $currency);

        $order = $this->apiRequest('post', '/orders', [
            'amount' => $amountMinor,
            'currency' => $currency,
            'receipt' => 'inv_' . $invoice->id . '_' . time(),
            'notes' => [
                'invoice_id' => (string) $invoice->id,
                'user_id' => (string) $invoice->user_id,
            ],
        ]);

        if (empty($order['id'])) {
            throw new DisplayException('Failed to create Razorpay order.');
        }

        RazorpayOrder::create([
            'invoice_id' => $invoice->id,
            'user_id' => $invoice->user_id,
            'razorpay_order_id' => $order['id'],
            'amount' => $amountMinor,
            'currency' => $currency,
            'status' => 'created',
            'metadata' => ['receipt' => $order['receipt'] ?? null],
        ]);

        return View::make('gateways.razorpay::pay', [
            'keyId' => $this->config('key_id'),
            'orderId' => $order['id'],
            'amountMinor' => $amountMinor,
            'currency' => $currency,
            'formattedAmount' => (string) $invoice->formattedRemaining,
            'invoiceId' => $invoice->id,
            'brandName' => $this->config('display_name') ?: config('app.name', 'OBSIDRA'),
            'description' => $this->config('description') ?: '',
            'invoiceDescription' => 'Invoice #' . ($invoice->number ?: $invoice->id),
            'customerName' => $invoice->user?->name ?? '',
            'customerEmail' => $invoice->user?->email ?? '',
            'verifyUrl' => route('extensions.gateways.razorpay.verify'),
        ]);
    }

    public function verifyPayment(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|integer',
            'razorpay_order_id' => 'required|string|max:100',
            'razorpay_payment_id' => 'required|string|max:100',
            'razorpay_signature' => 'required|string|max:256',
        ]);

        $invoice = Invoice::findOrFail($validated['invoice_id']);
        if ((int) $invoice->user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized invoice access.');
        }

        $rzpOrder = RazorpayOrder::where('invoice_id', $invoice->id)
            ->where('razorpay_order_id', $validated['razorpay_order_id'])
            ->first();

        if (!$rzpOrder) {
            return redirect()->route('invoices.show', $invoice)->with('error', 'Razorpay order mismatch.');
        }

        if ($invoice->status === Invoice::STATUS_PAID || $rzpOrder->status === 'paid') {
            return redirect()->route('invoices.show', $invoice);
        }

        $cfg = $this->loadGatewayConfig();
        $expectedSignature = hash_hmac(
            'sha256',
            $validated['razorpay_order_id'] . '|' . $validated['razorpay_payment_id'],
            (string) ($cfg['key_secret'] ?? '')
        );

        if (!hash_equals($expectedSignature, $validated['razorpay_signature'])) {
            Log::warning('Razorpay signature verification failed', [
                'invoice_id' => $invoice->id,
                'order_id' => $validated['razorpay_order_id'],
                'payment_id' => $validated['razorpay_payment_id'],
            ]);

            return redirect()->route('invoices.show', $invoice)->with('error', 'Invalid Razorpay payment signature.');
        }

        // Server-side verification against Razorpay Payments API
        $payment = $this->apiRequest('get', '/payments/' . $validated['razorpay_payment_id'], [], $cfg);

        if (($payment['order_id'] ?? null) !== $rzpOrder->razorpay_order_id) {
            return redirect()->route('invoices.show', $invoice)->with('error', 'Payment order ID mismatch.');
        }

        if (strtoupper((string) ($payment['currency'] ?? '')) !== strtoupper($rzpOrder->currency)) {
            return redirect()->route('invoices.show', $invoice)->with('error', 'Payment currency mismatch.');
        }

        if ((int) ($payment['amount'] ?? 0) !== (int) $rzpOrder->amount) {
            return redirect()->route('invoices.show', $invoice)->with('error', 'Payment amount mismatch.');
        }

        if (($payment['status'] ?? '') === 'authorized') {
            $payment = $this->apiRequest('post', '/payments/' . $validated['razorpay_payment_id'] . '/capture', [
                'amount' => $rzpOrder->amount,
                'currency' => $rzpOrder->currency,
            ], $cfg);
        }

        if (($payment['status'] ?? '') !== 'captured') {
            ExtensionHelper::addFailedPayment(
                $invoice,
                'Razorpay',
                $this->fromMinorUnits((int) $rzpOrder->amount, $rzpOrder->currency),
                null,
                $validated['razorpay_payment_id']
            );
            $rzpOrder->update([
                'razorpay_payment_id' => $validated['razorpay_payment_id'],
                'status' => 'failed',
                'failure_reason' => $payment['error_description'] ?? 'Payment not captured.',
            ]);

            return redirect()->route('invoices.show', $invoice)->with('error', 'Payment was not captured.');
        }

        $this->recordSuccessfulPayment($invoice, $rzpOrder, $payment);

        return redirect()->route('invoices.show', $invoice);
    }

    private function recordSuccessfulPayment(Invoice $invoice, RazorpayOrder $rzpOrder, array $payment): void
    {
        $paymentId = $payment['id'];
        $amountDecimal = $this->fromMinorUnits((int) $payment['amount'], $rzpOrder->currency);
        $feeDecimal = isset($payment['fee']) ? $this->fromMinorUnits((int) $payment['fee'], $rzpOrder->currency) : null;

        DB::transaction(function () use ($invoice, $rzpOrder, $payment, $paymentId, $amountDecimal, $feeDecimal) {
            $lockedOrder = RazorpayOrder::whereKey($rzpOrder->id)->lockForUpdate()->first();
            if ($lockedOrder && $lockedOrder->status === 'paid') {
                return;
            }

            ExtensionHelper::addPayment(
                $invoice,
                'Razorpay',
                $amountDecimal,
                $feeDecimal,
                $paymentId
            );

            $lockedOrder?->update([
                'razorpay_payment_id' => $paymentId,
                'method' => $payment['method'] ?? null,
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        });
    }

    public function webhook(Request $request)
    {
        $cfg = $this->loadGatewayConfig();
        $webhookSecret = (string) ($cfg['webhook_secret'] ?? '');
        $signature = (string) $request->header('X-Razorpay-Signature', '');
        $rawBody = $request->getContent();

        if ($webhookSecret === '' || $signature === '') {
            return response()->json(['error' => 'Missing webhook signature or secret'], 401);
        }

        $expected = hash_hmac('sha256', $rawBody, $webhookSecret);
        if (!hash_equals($expected, $signature)) {
            Log::warning('Razorpay webhook signature mismatch');

            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $payload = json_decode($rawBody, true) ?? [];
        $eventType = (string) ($payload['event'] ?? 'unknown');
        $eventId = (string) ($request->header('X-Razorpay-Event-Id') ?: hash('sha256', $rawBody));

        // Duplicate / replay protection
        $existing = RazorpayWebhookEvent::where('event_id', $eventId)->first();
        if ($existing) {
            return response()->json(['status' => 'duplicate_ignored'], 200);
        }

        $paymentEntity = $payload['payload']['payment']['entity'] ?? null;
        $orderEntity = $payload['payload']['order']['entity'] ?? null;
        $refundEntity = $payload['payload']['refund']['entity'] ?? null;

        $orderId = $paymentEntity['order_id'] ?? $orderEntity['id'] ?? null;
        $paymentId = $paymentEntity['id'] ?? $refundEntity['payment_id'] ?? null;

        $eventRecord = RazorpayWebhookEvent::create([
            'event_id' => $eventId,
            'event_type' => $eventType,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'status' => 'processing',
            'payload' => $payload,
        ]);

        try {
            $this->processWebhookEvent($eventType, $paymentEntity, $orderEntity, $refundEntity, $cfg);
            $eventRecord->update(['status' => 'processed', 'processed_at' => now()]);
        } catch (Exception $e) {
            $eventRecord->update(['status' => 'failed', 'error_message' => $e->getMessage()]);
            Log::error('Razorpay webhook processing failed', ['event' => $eventType, 'error' => $e->getMessage()]);

            return response()->json(['error' => 'Webhook processing error'], 500);
        }

        return response()->json(['status' => 'ok'], 200);
    }

    private function processWebhookEvent(string $eventType, ?array $paymentEntity, ?array $orderEntity, ?array $refundEntity, array $cfg): void
    {
        if (in_array($eventType, ['payment.captured', 'order.paid'], true)) {
            $orderId = $paymentEntity['order_id'] ?? $orderEntity['id'] ?? null;
            if (!$orderId) {
                return;
            }
            $rzpOrder = RazorpayOrder::where('razorpay_order_id', $orderId)->first();
            if (!$rzpOrder || !$rzpOrder->invoice) {
                return;
            }
            if (!$paymentEntity && $orderEntity) {
                $payments = $this->apiRequest('get', '/orders/' . $orderId . '/payments', [], $cfg);
                $paymentEntity = collect($payments['items'] ?? [])->firstWhere('status', 'captured');
            }
            if (!$paymentEntity || ($paymentEntity['status'] ?? '') !== 'captured') {
                return;
            }
            if ((int) $paymentEntity['amount'] !== (int) $rzpOrder->amount || strtoupper($paymentEntity['currency']) !== strtoupper($rzpOrder->currency)) {
                throw new Exception('Webhook payment amount/currency mismatch');
            }
            $this->recordSuccessfulPayment($rzpOrder->invoice, $rzpOrder, $paymentEntity);
        } elseif ($eventType === 'payment.authorized' && $paymentEntity) {
            $rzpOrder = RazorpayOrder::where('razorpay_order_id', $paymentEntity['order_id'] ?? '')->first();
            if ($rzpOrder && $rzpOrder->status !== 'paid') {
                $captured = $this->apiRequest('post', '/payments/' . $paymentEntity['id'] . '/capture', [
                    'amount' => $rzpOrder->amount,
                    'currency' => $rzpOrder->currency,
                ], $cfg);
                if (($captured['status'] ?? '') === 'captured') {
                    $this->recordSuccessfulPayment($rzpOrder->invoice, $rzpOrder, $captured);
                }
            }
        } elseif ($eventType === 'payment.failed' && $paymentEntity) {
            $rzpOrder = RazorpayOrder::where('razorpay_order_id', $paymentEntity['order_id'] ?? '')->first();
            if ($rzpOrder && $rzpOrder->invoice && $rzpOrder->status !== 'paid') {
                ExtensionHelper::addFailedPayment(
                    $rzpOrder->invoice,
                    'Razorpay',
                    $this->fromMinorUnits((int) $rzpOrder->amount, $rzpOrder->currency),
                    null,
                    $paymentEntity['id']
                );
                $rzpOrder->update([
                    'razorpay_payment_id' => $paymentEntity['id'],
                    'method' => $paymentEntity['method'] ?? null,
                    'status' => 'failed',
                    'failure_reason' => $paymentEntity['error_description'] ?? 'Payment failed',
                ]);
            }
        } elseif (in_array($eventType, ['refund.created', 'refund.processed', 'refund.failed'], true) && $refundEntity) {
            $rzpOrder = RazorpayOrder::where('razorpay_payment_id', $refundEntity['payment_id'] ?? '')->first();
            if ($rzpOrder) {
                $rzpOrder->update(['refund_status' => $refundEntity['status'] ?? $eventType]);
                if ($eventType === 'refund.processed') {
                    $tx = InvoiceTransaction::where('transaction_id', $refundEntity['payment_id'])->first();
                    if ($tx && $tx->refundable_amount > 0) {
                        $refundDecimal = $this->fromMinorUnits((int) $refundEntity['amount'], $rzpOrder->currency);
                        if ($refundDecimal <= $tx->refundable_amount) {
                            ExtensionHelper::refundLocally($tx, $refundDecimal);
                        }
                    }
                }
            }
        }
    }

    public function supportsRefunds(): bool
    {
        return true;
    }

    public function refund(InvoiceTransaction $transaction, $amount): bool
    {
        $cfg = $this->loadGatewayConfig();
        $currency = strtoupper((string) $transaction->invoice->currency_code);
        $amountMinor = $this->toMinorUnits((float) $amount, $currency);

        $refund = $this->apiRequest('post', '/payments/' . $transaction->transaction_id . '/refund', [
            'amount' => $amountMinor,
        ], $cfg);

        $rzpOrder = RazorpayOrder::where('razorpay_payment_id', $transaction->transaction_id)->first();
        if ($rzpOrder) {
            $rzpOrder->update([
                'refund_status' => $refund['status'] ?? 'processed',
                'status' => ((float) $amount >= (float) $transaction->refundable_amount) ? 'refunded' : 'partial_refund',
            ]);
        }

        Log::info('Razorpay refund processed', [
            'transaction_id' => $transaction->transaction_id,
            'refund_id' => $refund['id'] ?? null,
            'amount' => $amount,
        ]);

        return true;
    }
}
