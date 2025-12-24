<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $twilio;
    protected $fromNumber;

    public function __construct()
    {
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $this->fromNumber = config('services.twilio.from');

        if ($sid && $token) {
            $this->twilio = new Client($sid, $token);
        }
    }

    /**
     * Envoyer un SMS de confirmation de réservation
     */
    public function sendReservationConfirmation($reservation)
    {
        try {
            // Récupérer le numéro de téléphone
            $phoneNumber = $this->getPhoneNumber($reservation);

            if (!$phoneNumber) {
                Log::warning('📱 Aucun numéro de téléphone trouvé pour la réservation #');
                return false;
            }

            // Formater le message
            $message = $this->formatReservationMessage($reservation);

            // Envoyer le SMS
            $result = $this->sendSms($phoneNumber, $message);

            if ($result) {
                Log::info('✅ SMS envoyé avec succès pour la réservation #' . $reservation->id . ' au ' . $phoneNumber);
            }

            return $result;

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'envoi du SMS pour la réservation #' . $reservation->id . ': ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envoyer un SMS de rappel (24h avant)
     */
    public function sendReservationReminder($reservation)
    {
        try {
            $phoneNumber = $this->getPhoneNumber($reservation);

            if (!$phoneNumber) {
                return false;
            }

            $message = $this->formatReminderMessage($reservation);
            $result = $this->sendSms($phoneNumber, $message);

            if ($result) {
                Log::info('🔔 SMS de rappel envoyé pour la réservation #' . $reservation->id);
            }

            return $result;

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'envoi du SMS de rappel : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envoyer un SMS d'annulation
     */
    public function sendReservationCancellation($reservation)
    {
        try {
            $phoneNumber = $this->getPhoneNumber($reservation);

            if (!$phoneNumber) {
                return false;
            }

            $message = $this->formatCancellationMessage($reservation);
            $result = $this->sendSms($phoneNumber, $message);

            if ($result) {
                Log::info('🚫 SMS d\'annulation envoyé pour la réservation #' . $reservation->id);
            }

            return $result;

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'envoi du SMS d\'annulation : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envoyer un SMS générique
     */
    protected function sendSms($to, $message)
    {
        if (!$this->twilio) {
            Log::warning('⚠️ Twilio n\'est pas configuré. SMS non envoyé.');
            return false;
        }

        try {
            // Formater le numéro au format international
            $to = $this->formatPhoneNumber($to);

            $this->twilio->messages->create(
                $to,
                [
                    'from' => $this->fromNumber,
                    'body' => $message
                ]
            );

            return true;

        } catch (\Exception $e) {
            Log::error('❌ Erreur Twilio : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupérer le numéro de téléphone
     */
    protected function getPhoneNumber($reservation)
    {
        // Essayer d'abord client_phone, puis user->phone
        return $reservation->client_phone
            ?? $reservation->user->phone
            ?? null;
    }

    /**
     * Formater le message de confirmation
     */
    protected function formatReservationMessage($reservation)
    {
        $numero = $reservation->numero_reservation ?? '#' . $reservation->id;
        $ressource = $reservation->resource->name;
        $debut = $reservation->start_at->format('d/m/Y à H:i');
        $fin = $reservation->end_at->format('H:i');

        $message = "✅ Réservation confirmée !\n\n";
        $message .= "N° : {$numero}\n";
        $message .= "Ressource : {$ressource}\n";
        $message .= "Date : {$debut}\n";
        $message .= "Fin : {$fin}\n\n";
        $message .= "Merci de votre confiance !\n";
        $message .= config('app.name');

        return $message;
    }

    /**
     * Formater le message de rappel
     */
    protected function formatReminderMessage($reservation)
    {
        $ressource = $reservation->resource->name;
        $debut = $reservation->start_at->format('d/m/Y à H:i');

        $message = "🔔 Rappel : Votre réservation est demain !\n\n";
        $message .= "Ressource : {$ressource}\n";
        $message .= "Date : {$debut}\n\n";
        $message .= "À bientôt !\n";
        $message .= config('app.name');

        return $message;
    }

    /**
     * Formater le message d'annulation
     */
    protected function formatCancellationMessage($reservation)
    {
        $numero = $reservation->numero_reservation ?? '#' . $reservation->id;
        $ressource = $reservation->resource->name;

        $message = "🚫 Réservation annulée\n\n";
        $message .= "N° : {$numero}\n";
        $message .= "Ressource : {$ressource}\n\n";
        $message .= "Pour toute question, contactez-nous.\n";
        $message .= config('app.name');

        return $message;
    }

    /**
     * Formater le numéro au format international
     */
    protected function formatPhoneNumber($phone)
    {
        // Enlever les espaces et caractères spéciaux
        $phone = preg_replace('/[^0-9+]/', '', $phone);

        // Si le numéro commence par 0, remplacer par l'indicatif pays (Sénégal +221)
        if (substr($phone, 0, 1) === '0') {
            $phone = '+221' . substr($phone, 1);
        }

        // Si pas de +, ajouter +221 (Sénégal par défaut)
        if (substr($phone, 0, 1) !== '+') {
            $phone = '+221' . $phone;
        }

        return $phone;
    }

    /**
     * Vérifier si Twilio est configuré
     */
    public function isConfigured()
    {
        return $this->twilio !== null;
    }
}
