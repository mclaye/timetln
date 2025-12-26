<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Payment;
use App\Services\StripePaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    protected $stripeService;

    public function __construct(StripePaymentService $stripeService)
    {
        $this->stripeService = $stripeService;
    }

    /**
     * Créer une session de paiement
     */
    public function createCheckout(Request $request, $reservationId)
    {
        try {
            $reservation = Reservation::with('resource')->findOrFail($reservationId);

            if ($reservation->user_id !== auth()->id() && !in_array(auth()->user()->role ?? 'user', ['admin', 'manager'])) {
                abort(403, 'Non autorisé');
            }

            if (!$reservation->price || $reservation->price <= 0) {
                return redirect()->route('reservations.show', $reservation->id)
                    ->with('info', 'Cette réservation ne nécessite pas de paiement.');
            }

            if ($reservation->payment_status === 'paid') {
                return redirect()->route('reservations.show', $reservation->id)
                    ->with('info', 'Cette réservation est déjà payée.');
            }

            $session = $this->stripeService->createCheckoutSession($reservation);

            Payment::create([
                'reservation_id' => $reservation->id,
                'amount' => $reservation->price,
                'provider' => 'stripe',
                'status' => 'pending',
                'stripe_checkout_session_id' => $session->id,
            ]);

            return redirect($session->url);

        } catch (\Exception $e) {
            Log::error('Erreur création checkout : ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Erreur lors de la création du paiement. Veuillez réessayer.');
        }
    }

    /**
     * Page de succès après paiement
     */
    public function success(Request $request, $reservationId)
    {
        try {
            $sessionId = $request->get('session_id');

            if (!$sessionId) {
                return redirect()->route('reservations.index')
                    ->with('error', 'Session invalide');
            }

            $sessionData = $this->stripeService->verifyCheckoutSession($sessionId);

            $reservation = Reservation::with('resource')->findOrFail($reservationId);

            if ($sessionData['status'] === 'paid') {
                DB::transaction(function () use ($reservation, $sessionData, $sessionId) {

                    $reservation->update([
                        'payment_status' => 'paid',
                        'status' => 'confirmed',
                    ]);

                    Payment::where('stripe_checkout_session_id', $sessionId)
                        ->update([
                            'status' => 'completed',
                            'stripe_payment_intent_id' => $sessionData['payment_intent'],
                            'transaction_id' => $sessionData['payment_intent'],
                        ]);
                });

                Log::info(' Paiement confirmé pour la réservation #' . $reservation->id);

                return view('payment.success', [
                    'reservation' => $reservation,
                    'amount' => $sessionData['amount'],
                ]);
            }

            return redirect()->route('reservations.show', $reservation->id)
                ->with('warning', 'Le paiement est en cours de traitement.');

        } catch (\Exception $e) {
            Log::error('Erreur success payment : ' . $e->getMessage());

            return redirect()->route('reservations.index')
                ->with('error', 'Erreur lors de la vérification du paiement.');
        }
    }

    /**
     * Page d'annulation de paiement
     */
    public function cancel($reservationId)
    {
        $reservation = Reservation::with('resource')->findOrFail($reservationId);

        Payment::where('reservation_id', $reservation->id)
            ->where('status', 'pending')
            ->update(['status' => 'failed']);

        return view('payment.cancel', [
            'reservation' => $reservation,
        ]);
    }

    /**
     * Webhook Stripe
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        try {
            $event = $this->stripeService->handleWebhook($payload, $signature);

            switch ($event->type) {
                case 'checkout.session.completed':
                    $this->handleCheckoutCompleted($event->data->object);
                    break;

                case 'payment_intent.succeeded':
                    $this->handlePaymentSucceeded($event->data->object);
                    break;

                case 'payment_intent.payment_failed':
                    $this->handlePaymentFailed($event->data->object);
                    break;

                default:
                    Log::info('Event non géré : ' . $event->type);
            }

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('Erreur webhook : ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Gérer le checkout complété
     */
    protected function handleCheckoutCompleted($session)
    {
        $payment = Payment::where('stripe_checkout_session_id', $session->id)->first();

        if ($payment && $session->payment_status === 'paid') {
            DB::transaction(function () use ($payment, $session) {

                $payment->update([
                    'status' => 'completed',
                    'stripe_payment_intent_id' => $session->payment_intent,
                    'transaction_id' => $session->payment_intent,
                ]);

                $payment->reservation->update([
                    'payment_status' => 'paid',
                    'status' => 'confirmed',
                ]);

                Log::info(' Webhook : Paiement confirmé pour réservation #' . $payment->reservation_id);
            });
        }
    }

    /**
     * Gérer le paiement réussi
     */
    protected function handlePaymentSucceeded($paymentIntent)
    {
        $payment = Payment::where('stripe_payment_intent_id', $paymentIntent->id)->first();

        if ($payment && $payment->status !== 'completed') {
            DB::transaction(function () use ($payment) {
                $payment->update(['status' => 'completed']);

                $payment->reservation->update([
                    'payment_status' => 'paid',
                    'status' => 'confirmed',
                ]);

                Log::info(' Webhook : Payment succeeded pour réservation #' . $payment->reservation_id);
            });
        }
    }

    /**
     * Gérer le paiement échoué
     */
    protected function handlePaymentFailed($paymentIntent)
    {
        $payment = Payment::where('stripe_payment_intent_id', $paymentIntent->id)->first();

        if ($payment) {
            $payment->update(['status' => 'failed']);

            $payment->reservation->update(['payment_status' => 'failed']);

            Log::warning('⚠️ Webhook : Payment failed pour réservation #' . $payment->reservation_id);
        }
    }

    /**
     * Créer un remboursement
     */
    public function refund($reservationId)
    {
        try {
            $reservation = Reservation::findOrFail($reservationId);

            if (!in_array(auth()->user()->role ?? 'user', ['admin', 'manager'])) {
                abort(403, 'Non autorisé');
            }

            if ($reservation->payment_status !== 'paid') {
                return redirect()->back()
                    ->with('error', 'Cette réservation n\'est pas payée.');
            }

            $payment = Payment::where('reservation_id', $reservation->id)
                ->where('status', 'completed')
                ->first();

            if (!$payment || !$payment->stripe_payment_intent_id) {
                return redirect()->back()
                    ->with('error', 'Aucun paiement trouvé pour cette réservation.');
            }

            $refund = $this->stripeService->createRefund($payment->stripe_payment_intent_id);

            DB::transaction(function () use ($payment, $reservation) {

                $payment->update(['status' => 'refunded']);

                $reservation->update([
                    'payment_status' => 'refunded',
                    'status' => 'cancelled',
                ]);
            });

            return redirect()->back()
                ->with('success', 'Remboursement effectué avec succès.');

        } catch (\Exception $e) {
            Log::error('Erreur remboursement : ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Erreur lors du remboursement.');
        }
    }
}
