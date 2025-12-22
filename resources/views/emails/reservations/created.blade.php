<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>TimePLN - Réservation créée</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f3f4f6;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            color: #111827;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .header {
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
        }

        .content {
            padding: 32px;
        }

        .content p {
            margin: 0 0 16px;
            font-size: 15px;
            line-height: 1.6;
            color: #374151;
        }

        .detail-box {
            background: #f9fafb;
            border-radius: 10px;
            padding: 24px;
            margin: 24px 0;
        }

        .detail-box h2 {
            margin: 0 0 16px;
            font-size: 18px;
            color: #111827;
        }

        .sentence {
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 12px;
            color: #374151;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: #fef3c7;
            color: #92400e;
        }

        .price {
            font-weight: 700;
            color: #2563eb;
        }

        .alert {
            margin: 24px 0;
            padding: 18px;
            border-radius: 8px;
            font-size: 14px;
        }

        .alert-warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            color: #92400e;
        }

        .button {
            display: inline-block;
            margin-top: 16px;
            background: #2563eb;
            color: #ffffff !important;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .button:hover {
            background: #1d4ed8;
        }

        .footer {
            background: #f9fafb;
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>✅ Réservation créée</h1>
    </div>

    <div class="content">
        <p>Bonjour <strong>{{ $user->name }}</strong>,</p>

        <p>
            Votre réservation a bien été créée. Vous trouverez ci-dessous les informations complètes
            concernant votre demande.
        </p>

        <div class="detail-box">
            <h2>📋 Informations sur la réservation</h2>

            <p class="sentence">
                Vous avez réservé la ressource <strong>{{ $resource->name }}</strong>,
                située à <strong>{{ $resource->location }}</strong>.
            </p>

            <p class="sentence">
                Cette réservation est prévue pour le
                <strong>{{ $reservation->start_at->format('F d, Y') }}</strong>,
                de <strong>{{ $reservation->start_at->format('H:i') }}</strong>
                à <strong>{{ $reservation->end_at->format('H:i') }}</strong>.
            </p>

            <p class="sentence">
                Le statut actuel de votre réservation est :
                <span class="status-badge">{{ strtoupper($reservation->status) }}</span>.
            </p>

            @if($reservation->price)
            <p class="sentence">
                Le montant total de cette réservation est de
                <span class="price">${{ number_format($reservation->price, 2) }}</span>.
            </p>
            @endif
        </div>

        @if($reservation->status === 'pending')
            <div class="alert alert-warning">
                <strong>⏳ En attente d'approbation</strong><br>
                Votre réservation est actuellement en attente de validation.
                Vous serez automatiquement informé(e) dès qu’elle sera approuvée.
            </div>
        @elseif($reservation->payment_status === 'unpaid')
            <div class="alert alert-warning">
                <strong>💳 Paiement requis</strong><br>
                Afin de confirmer votre réservation, un paiement est nécessaire.
                <br>
                <a href="{{ url('/payments/' . $reservation->id) }}" class="button">
                    Procéder au paiement
                </a>
            </div>
        @endif

        <p>
            Si vous avez des questions ou besoin d’assistance, notre équipe reste à votre entière disposition.
        </p>

        <p>
            Cordialement,<br>
            <strong>L’équipe TimePLN</strong>
        </p>
    </div>

    <div class="footer">
        © {{ date('Y') }} TimePLN · Tous droits réservés
    </div>
</div>

</body>
</html>
