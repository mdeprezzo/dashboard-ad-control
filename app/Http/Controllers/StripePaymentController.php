<?php

namespace App\Http\Controllers;

use Exception;
use Stripe\PaymentIntent;
use Illuminate\Http\Request;

class StripePaymentController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        try {
            $paymentIntent = PaymentIntent::create([
                'payment_method_types' => ['card'],
                'amount' => intval($request->get('price') * 100),
                'currency' => 'eur',
            ]);

            return response()->json([
                'clientSecret' => $paymentIntent->client_secret,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
