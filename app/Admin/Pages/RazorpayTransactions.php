<?php

namespace App\Admin\Pages;

use App\Helpers\ExtensionHelper;
use App\Models\InvoiceTransaction;
use Exception;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Paymenter\Extensions\Gateways\Razorpay\Models\RazorpayOrder;
use Paymenter\Extensions\Gateways\Razorpay\Models\RazorpayWebhookEvent;

class RazorpayTransactions extends Page
{
    protected static string|\UnitEnum|null $navigationGroup = 'Extensions';

    protected static ?string $navigationLabel = 'Razorpay Transactions';

    protected static ?string $title = 'Razorpay Transactions & Webhooks';

    protected static string|\BackedEnum|null $navigationIcon = 'ri-bank-card-line';

    protected static string|\BackedEnum|null $activeNavigationIcon = 'ri-bank-card-fill';

    protected static ?string $slug = 'razorpay-transactions';

    protected string $view = 'admin.pages.razorpay-transactions';

    public string $activeTab = 'transactions';

    public static function canAccess(): bool
    {
        return Auth::user()?->hasPermission('admin.gateways.viewAny') ?? false;
    }

    public function refundOrder(int $orderId): void
    {
        if (!Auth::user()?->hasPermission('admin.invoice_transactions.refund') && !Auth::user()?->hasPermission('*')) {
            Notification::make()->title('Permission denied')->danger()->send();

            return;
        }

        try {
            $rzpOrder = RazorpayOrder::findOrFail($orderId);
            if (!$rzpOrder->razorpay_payment_id) {
                throw new Exception('No captured Razorpay payment ID found for this order.');
            }

            $tx = InvoiceTransaction::where('transaction_id', $rzpOrder->razorpay_payment_id)->first();
            if (!$tx) {
                throw new Exception('Matching invoice transaction not found.');
            }

            if ($tx->refundable_amount <= 0) {
                throw new Exception('No refundable balance remaining.');
            }

            ExtensionHelper::refund($tx, (float) $tx->refundable_amount);

            Notification::make()->title('Razorpay refund processed')->success()->send();
        } catch (Exception $e) {
            Notification::make()->title('Refund failed')->body($e->getMessage())->danger()->send();
        }
    }

    public function getOrdersProperty()
    {
        return RazorpayOrder::with(['user', 'invoice'])->latest('id')->limit(100)->get();
    }

    public function getWebhookEventsProperty()
    {
        return RazorpayWebhookEvent::latest('id')->limit(50)->get();
    }
}
