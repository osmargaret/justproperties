<?php

namespace App\Services\Payments;

use App\Http\Traits\PaymentTrait;
use App\Models\Payment;

class VerifiesGatewayPayment
{
    use PaymentTrait;

    /**
     * @return array{status: bool, trx_status: string, amount: float, method: string}|null
     */
    public function verify(Payment $payment): ?array
    {
        return $this->verifyPayment($payment);
    }
}