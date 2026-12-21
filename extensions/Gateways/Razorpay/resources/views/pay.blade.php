<div class="space-y-4">
    <div class="p-4 rounded-xl bg-background border border-neutral space-y-2">
        <div class="flex items-center justify-between text-sm">
            <span class="text-base/70">Order Reference</span>
            <span class="font-mono text-xs">{{ $orderId }}</span>
        </div>
        <div class="flex items-center justify-between text-sm">
            <span class="text-base/70">Amount Payable</span>
            <span class="font-semibold">{{ $formattedAmount }}</span>
        </div>
        @if ($description)
            <p class="text-xs text-base/60 pt-1">{{ $description }}</p>
        @endif
    </div>

    <div id="rzp-status" class="hidden p-3 rounded-lg text-sm"></div>

    <button
        id="rzp-pay-button"
        type="button"
        class="w-full py-3 px-5 rounded-xl bg-primary text-inverted font-semibold hover:opacity-90 transition flex items-center justify-center gap-2 cursor-pointer"
    >
        <span>Pay with Razorpay (UPI, Cards, Netbanking)</span>
    </button>

    <form id="rzp-verify-form" method="POST" action="{{ $verifyUrl }}" class="hidden">
        @csrf
        <input type="hidden" name="invoice_id" value="{{ $invoiceId }}">
        <input type="hidden" name="razorpay_order_id" id="rzp_order_id">
        <input type="hidden" name="razorpay_payment_id" id="rzp_payment_id">
        <input type="hidden" name="razorpay_signature" id="rzp_signature">
    </form>
</div>

<script>
(function () {
    function openRazorpay() {
        var btn = document.getElementById('rzp-pay-button');
        var statusEl = document.getElementById('rzp-status');

        if (typeof window.Razorpay === 'undefined') {
            statusEl.className = 'p-3 rounded-lg text-sm bg-red-500/15 text-red-400 border border-red-500/30';
            statusEl.textContent = 'Unable to load Razorpay Checkout. Please check your connection and try again.';
            statusEl.classList.remove('hidden');
            return;
        }

        var options = {
            key: @json($keyId),
            amount: @json($amountMinor),
            currency: @json($currency),
            name: @json($brandName),
            description: @json($invoiceDescription),
            order_id: @json($orderId),
            prefill: {
                name: @json($customerName),
                email: @json($customerEmail)
            },
            theme: {
                color: '#7C3AED'
            },
            handler: function (response) {
                btn.disabled = true;
                btn.textContent = 'Verifying payment...';
                document.getElementById('rzp_order_id').value = response.razorpay_order_id;
                document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
                document.getElementById('rzp_signature').value = response.razorpay_signature;
                document.getElementById('rzp-verify-form').submit();
            },
            modal: {
                ondismiss: function () {
                    statusEl.className = 'p-3 rounded-lg text-sm bg-yellow-500/15 text-yellow-300 border border-yellow-500/30';
                    statusEl.textContent = 'Checkout was cancelled. Click the button above to retry payment.';
                    statusEl.classList.remove('hidden');
                }
            }
        };

        var rzp = new window.Razorpay(options);
        rzp.on('payment.failed', function (resp) {
            statusEl.className = 'p-3 rounded-lg text-sm bg-red-500/15 text-red-400 border border-red-500/30';
            statusEl.textContent = (resp.error && resp.error.description) ? resp.error.description : 'Payment failed. Please try again.';
            statusEl.classList.remove('hidden');
        });
        rzp.open();
    }

    function ensureScriptAndBind() {
        var btn = document.getElementById('rzp-pay-button');
        if (!btn || btn.dataset.bound) return;
        btn.dataset.bound = '1';

        if (typeof window.Razorpay === 'undefined') {
            var script = document.createElement('script');
            script.src = 'https://checkout.razorpay.com/v1/checkout.js';
            script.async = true;
            script.onload = function () { openRazorpay(); };
            document.head.appendChild(script);
        } else {
            openRazorpay();
        }

        btn.addEventListener('click', openRazorpay);
    }

    ensureScriptAndBind();
})();
</script>
