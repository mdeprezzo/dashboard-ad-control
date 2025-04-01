<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class WebhookController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        Log::debug(json_encode($request->all()));

        // Verifica iniziale da Facebook
        if ($request->isMethod('get')) {
            $verifyToken = config('services.facebook.verify_token'); // stesso token messo nel portale Facebook
            if (
                $request->input('hub_mode') === 'subscribe' &&
                $request->input('hub_verify_token') === $verifyToken
            ) {
                return response()->json($request->input('hub_challenge'), 200);
            }

            return response('Errore verifica token', 403);
        }

        // Gestione messaggi POST (messaggi reali)
        $entry = $request->input('entry')[0];
        $messaging = $entry['messaging'][0];

        // Puoi gestire messaggi qui
        Log::info('Messaggio ricevuto', $messaging);

        return response()->json('EVENT_RECEIVED', 200);
    }
}
