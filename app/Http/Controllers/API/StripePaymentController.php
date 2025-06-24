<?php

namespace App\Http\Controllers\API;

use Exception;
use Stripe\PaymentIntent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StripePaymentController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $paymentIntent = null;

        try {
            $paymentIntent = PaymentIntent::retrieve(id: $request->get('paymentIntentId'));
            if ($paymentIntent->status !== 'requires_payment_method') {
                $paymentIntent = PaymentIntent::create([
                    'payment_method_types' => ['card'],
                    'amount' => intval($request->get('price') * 100),
                    'currency' => 'eur',
                ]);
            }
        } catch (Exception $e) {
            $paymentIntent = PaymentIntent::create([
                'payment_method_types' => ['card'],
                'amount' => intval($request->get('price') * 100),
                'currency' => 'eur',
            ]);
        }

        return response()->json([
            'paymentIntent' => $paymentIntent->id,
            'clientSecret' => $paymentIntent->client_secret,
        ]);
    }
}
