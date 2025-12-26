<?php

namespace App\Services;

use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;
use Illuminate\Support\Facades\Log;

class StripePaymentService
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Créer une session de paiement Checkout
     */
    public function createCheckoutSession($reservation)
    {
        try {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'xof',
                        'product_data' => [
                            'name' => 'Réservation - ' . $reservation->resource->name,
                            'description' => 'Réservation du ' . $reservation->start_at->format('d/m/Y à H:i'),
                        ],
                        'unit_amount' => $reservation->price * 1,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('payment.success', ['reservation' => $reservation->id]) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('payment.cancel', ['reservation' => $reservation->id]),
                'client_reference_id' => $reservation->id,
                'metadata' => [
                    'reservation_id' => $reservation->id,
                    'user_id' => $reservation->user_id,
                ],
            ]);

            Log::info(' Session Stripe créée : ' . $session->id . ' pour la réservation #' . $reservation->id);

            return $session;

        } catch (\Exception $e) {
            Log::error(' Erreur création session Stripe : ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Créer un Payment Intent (pour paiement personnalisé)
     */
    public function createPaymentIntent($reservation)
    {
        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => $reservation->price * 1,
                'currency' => 'xof',
                'metadata' => [
                    'reservation_id' => $reservation->id,
                    'user_id' => $reservation->user_id,
                ],
                'description' => 'Réservation #' . $reservation->id . ' - ' . $reservation->resource->name,
            ]);

            Log::info(' PaymentIntent créé : ' . $paymentIntent->id);

            return $paymentIntent;

        } catch (\Exception $e) {
            Log::error(' Erreur création PaymentIntent : ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Vérifier le statut d'une session de paiement
     */
    public function verifyCheckoutSession($sessionId)
    {
        try {
            $session = Session::retrieve($sessionId);

            return [
                'status' => $session->payment_status,
                'reservation_id' => $session->client_reference_id,
                'amount' => $session->amount_total / 100,
                'payment_intent' => $session->payment_intent,
            ];

        } catch (\Exception $e) {
            Log::error(' Erreur vérification session : ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Traiter le webhook Stripe
     */
    public function handleWebhook($payload, $signature)
    {
        $webhookSecret = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $signature,
                $webhookSecret
            );

            Log::info('Webhook Stripe reçu : ' . $event->type);

            return $event;

        } catch (\Exception $e) {
            Log::error(' Erreur webhook Stripe : ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Créer un remboursement
     */
    public function createRefund($paymentIntentId, $amount = null)
    {
        try {
            $refundData = [
                'payment_intent' => $paymentIntentId,
            ];

            if ($amount) {
                $refundData['amount'] = $amount * 1;
            }

            $refund = \Stripe\Refund::create($refundData);

            Log::info(' Remboursement créé : ' . $refund->id);

            return $refund;

        } catch (\Exception $e) {
            Log::error(' Erreur remboursement : ' . $e->getMessage());
            throw $e;
        }
    }
}
