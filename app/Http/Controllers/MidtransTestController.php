<?php

namespace App\Http\Controllers;

use Midtrans\Config;
use Midtrans\Snap;

class MidtransTestController extends Controller
{
    public function index()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        $params = [
            'transaction_details' => [
                'order_id'     => 'SEWA-TEST-' . time(),
                'gross_amount' => 104000, // Contoh total sewa tenda + biaya layanan
            ],
            'customer_details' => [
                'first_name' => 'Tes Penyewa',
                'email'      => 'penyewa@example.com',
                'phone'      => '081234567890',
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return view('tes-midtrans', compact('snapToken'));
    }
}
