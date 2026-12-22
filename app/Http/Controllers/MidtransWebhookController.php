<?php

namespace App\Http\Controllers;

use App\Models\Payments;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransService $midtrans)
    {
        $payload = $request->all();

        if (!$midtrans->verifySignature($payload)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $orderId = $payload['order_id'] ?? null;
        $payment = Payments::with('payable')
            ->where('midtrans_order_id', $orderId)
            ->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $midtrans->applyMidtransPayload($payment, $payload);

        return response()->json(['message' => 'OK']);
    }
}
