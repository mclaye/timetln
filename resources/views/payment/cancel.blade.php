@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg">
                <div class="card-body text-center py-5">
                    <!-- Icône d'annulation -->
                    <div class="mb-4">
                        <div class="cancel-icon">
                            <i class='bx bx-x-circle' style="font-size: 120px; color: #dc3545;"></i>
                        </div>
                    </div>

                    <!-- Message d'annulation -->
                    <h1 class="text-danger mb-3"> Paiement annulé</h1>
                    <p class="lead text-muted mb-4">
                        Vous avez annulé le processus de paiement.
                    </p>

                    <!-- Détails de la réservation -->
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">📋 Réservation en attente</h5>

                            <div class="row text-start">
                                <div class="col-md-6 mb-3">
                                    <strong>Numéro :</strong><br>
                                    {{ $reservation->numero_reservation ?? '#' . $reservation->id }}
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Ressource :</strong><br>
                                    {{ $reservation->resource->name }}
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Date de début :</strong><br>
                                    {{ $reservation->start_at->format('d/m/Y à H:i') }}
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Montant :</strong><br>
                                    <span class="fw-bold">{{ number_format($reservation->price, 0, ',', ' ') }} FCFA</span>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <strong>Statut :</strong><br>
                                    <span class="badge bg-warning text-dark">En attente de paiement</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations -->
                    <div class="alert alert-warning">
                        <i class='bx bx-info-circle'></i>
                        <strong>Que se passe-t-il maintenant ?</strong><br>
                        Votre réservation est toujours en attente. Vous pouvez réessayer le paiement à tout moment.
                    </div>

                    <!-- Boutons d'action -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                        <a href="{{ route('payment.checkout', $reservation->id) }}" class="btn btn-success btn-lg">
                            <i class='bx bx-credit-card'></i> Réessayer le paiement
                        </a>
                        <a href="{{ route('make-reservation') }}" class="btn btn-outline-secondary btn-lg">
                            <i class='bx bx-calendar-plus'></i> Nouvelle réservation
                        </a>
                    </div>

                    <!-- Lien retour -->
                    <div class="mt-4">
                        <a href="{{ url('/') }}" class="text-muted">
                            <i class='bx bx-arrow-back'></i> Retour à l'accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.cancel-icon {
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%, 100% {
        transform: translateX(0);
    }
    10%, 30%, 50%, 70%, 90% {
        transform: translateX(-10px);
    }
    20%, 40%, 60%, 80% {
        transform: translateX(10px);
    }
}

.card {
    border-radius: 15px;
}
</style>
@endsection
