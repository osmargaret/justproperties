<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Models\Promotion;
use App\Services\Payments\CompletesPayment;
use App\Services\Payments\VerifiesGatewayPayment;
use Illuminate\Console\Command;

class VerifyPendingPaymentsCommand extends Command
{
    protected $signature = 'payments:verify-pending {--minutes=15 : Only check payments pending at least this many minutes}';

    protected $description = 'Verify pending payments with the payment gateway and complete successful ones';

    public function handle(VerifiesGatewayPayment $verifier, CompletesPayment $completesPayment): int
    {
        $minutes = max(1, (int) $this->option('minutes'));
        $cutoff = now()->subMinutes($minutes);

        $payments = Payment::query()
            ->where('status', 'pending')
            ->where('created_at', '<=', $cutoff)
            ->where('paymentable_type', Promotion::class)
            ->orderBy('id')
            ->limit(50)
            ->get();

        $completed = 0;
        $failed = 0;

        foreach ($payments as $payment) {
            if ($payment->isCompleted()) {
                continue;
            }

            $verification = $verifier->verify($payment);

            if (! $verification || ! ($verification['status'] ?? false) || ($verification['trx_status'] ?? '') !== 'success') {
                $failed++;

                continue;
            }

            $completesPayment->complete(
                $payment,
                (string) ($verification['method'] ?? $payment->method),
                $verification,
            );

            $completed++;
        }

        $this->info("Verified pending payments: {$completed} completed, {$failed} still pending or failed.");

        return self::SUCCESS;
    }
}