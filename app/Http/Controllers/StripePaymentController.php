<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\PagoInscripcion;
use App\Services\PostulanteAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StripePaymentController extends Controller
{
    public function createCheckoutSession(Inscripcion $inscripcion)
    {
        $inscripcion->load('postulante');

        if ($inscripcion->estado_pago === 'PAGADO') {
            return redirect()->route('login')->with('success', 'Esta inscripcion ya se encuentra pagada.');
        }

        if (!config('services.stripe.secret')) {
            return back()->with('error', 'Stripe no esta configurado. Agrega las claves de prueba en el archivo .env.');
        }

        $currency = strtolower(config('services.stripe.currency', 'bob'));
        $amount = (int) config('services.stripe.amount', 70000);
        $priceId = config('services.stripe.price_id');

        $payload = [
            'mode' => 'payment',
            'success_url' => route('stripe.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe.cancel', $inscripcion->id_inscripcion),
            'customer_email' => $inscripcion->postulante->correo,
            'client_reference_id' => (string) $inscripcion->id_inscripcion,
            'metadata' => [
                'id_inscripcion' => (string) $inscripcion->id_inscripcion,
                'id_postulante' => (string) $inscripcion->id_postulante,
            ],
            'payment_intent_data' => [
                'metadata' => [
                    'id_inscripcion' => (string) $inscripcion->id_inscripcion,
                    'id_postulante' => (string) $inscripcion->id_postulante,
                ],
            ],
            'line_items' => [[
                'quantity' => 1,
            ]],
        ];

        if ($priceId) {
            $payload['line_items'][0]['price'] = $priceId;
        } else {
            $payload['line_items'][0]['price_data'] = [
                'currency' => $currency,
                'unit_amount' => $amount,
                'product_data' => [
                    'name' => 'Inscripcion CUP FICCT',
                    'description' => 'Pago unico correspondiente a la inscripcion del postulante al Curso Preuniversitario CUP FICCT.',
                ],
            ];
        }

        $response = Http::asForm()
            ->withToken(config('services.stripe.secret'))
            ->withHeaders([
                'Idempotency-Key' => 'cup-inscripcion-'.$inscripcion->id_inscripcion,
            ])
            ->post('https://api.stripe.com/v1/checkout/sessions', $payload);

        if ($response->failed()) {
            $message = $response->json('error.message', 'No fue posible iniciar el pago con Stripe.');
            Log::warning('Stripe Checkout no pudo crearse', [
                'id_inscripcion' => $inscripcion->id_inscripcion,
                'status' => $response->status(),
                'message' => $message,
            ]);

            $currencyWarning = str_contains(strtolower($message), 'currency')
                ? ' Stripe no acepto BOB en esta cuenta. Cambia STRIPE_CURRENCY y STRIPE_AMOUNT en .env; la interfaz mantendra el monto referencial de 700 Bs.'
                : '';

            return back()->with('error', $message.$currencyWarning);
        }

        $session = $response->json();

        PagoInscripcion::updateOrCreate(
            ['stripe_session_id' => $session['id']],
            [
                'id_postulante' => $inscripcion->id_postulante,
                'id_inscripcion' => $inscripcion->id_inscripcion,
                'stripe_payment_intent_id' => $session['payment_intent'] ?? null,
                'monto' => $amount,
                'moneda' => strtoupper($currency),
                'estado_pago' => 'PAGO PENDIENTE',
                'fecha_creacion' => now(),
            ]
        );

        return redirect()->away($session['url']);
    }

    public function success(Request $request, PostulanteAccessService $accessService)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId || !config('services.stripe.secret')) {
            return redirect()->route('login')->with('error', 'No fue posible verificar el pago.');
        }

        $response = Http::withToken(config('services.stripe.secret'))
            ->get('https://api.stripe.com/v1/checkout/sessions/'.$sessionId);

        if ($response->failed() || $response->json('payment_status') !== 'paid') {
            $pago = PagoInscripcion::where('stripe_session_id', $sessionId)->first();

            return $pago
                ? redirect()->route('postulantes.public.payment', $pago->id_inscripcion)
                    ->with('error', 'El pago aun no fue confirmado por Stripe.')
                : redirect()->route('login')->with('error', 'No se encontro el pago solicitado.');
        }

        $pago = PagoInscripcion::where('stripe_session_id', $sessionId)->firstOrFail();
        $numeroRegistro = $this->completePayment($pago, $response->json(), $accessService);

        return view('postulantes.pago-exitoso', compact('numeroRegistro'));
    }

    public function cancel(Inscripcion $inscripcion)
    {
        return redirect()
            ->route('postulantes.public.payment', $inscripcion->id_inscripcion)
            ->with('error', 'El pago no fue completado. Puedes intentarlo nuevamente.');
    }

    public function webhook(Request $request, PostulanteAccessService $accessService)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature', '');

        if (!$this->validWebhookSignature($payload, $signature)) {
            return response()->json(['message' => 'Firma de Stripe invalida.'], 400);
        }

        $event = json_decode($payload, true);

        if (!in_array($event['type'] ?? '', ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
            return response()->json(['received' => true]);
        }

        $session = $event['data']['object'] ?? [];
        if (($session['payment_status'] ?? null) !== 'paid') {
            return response()->json(['received' => true]);
        }

        $pago = PagoInscripcion::where('stripe_session_id', $session['id'] ?? '')->first();
        if (!$pago) {
            return response()->json(['message' => 'Pago no encontrado.'], 404);
        }

        $this->completePayment($pago, $session, $accessService);

        return response()->json(['received' => true]);
    }

    private function completePayment(
        PagoInscripcion $pago,
        array $session,
        PostulanteAccessService $accessService
    ): string {
        return DB::transaction(function () use ($pago, $session, $accessService) {
            $pago->refresh();

            $pago->update([
                'stripe_payment_intent_id' => $session['payment_intent'] ?? $pago->stripe_payment_intent_id,
                'estado_pago' => 'PAGADO',
                'fecha_pago' => $pago->fecha_pago ?: now(),
            ]);

            $inscripcion = Inscripcion::with('postulante')->findOrFail($pago->id_inscripcion);
            $inscripcion->comprobante_pago = $session['payment_intent'] ?? $session['id'] ?? 'Stripe Checkout';
            $inscripcion->save();

            return $accessService->confirmPaidInscription($inscripcion);
        });
    }

    private function validWebhookSignature(string $payload, string $signatureHeader): bool
    {
        $secret = config('services.stripe.webhook_secret');
        if (!$secret || !$signatureHeader) {
            return false;
        }

        $parts = [];
        foreach (explode(',', $signatureHeader) as $part) {
            [$key, $value] = array_pad(explode('=', $part, 2), 2, null);
            $parts[$key][] = $value;
        }

        $timestamp = $parts['t'][0] ?? null;
        $signatures = $parts['v1'] ?? [];

        if (!$timestamp || abs(time() - (int) $timestamp) > 300) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$payload, $secret);

        foreach ($signatures as $signature) {
            if ($signature && hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }
}
