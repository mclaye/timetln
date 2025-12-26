@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg">
                <div class="card-body text-center py-5">
                    <!-- Icône de succès -->
                    <div class="mb-4">
                        <div class="success-icon">
                            <i class='bx bx-check-circle' style="font-size: 120px; color: #28a745;"></i>
                        </div>
                    </div>

                    <!-- Message de succès -->
                    <h1 class="text-success mb-3"> Paiement réussi !</h1>
                    <p class="lead text-muted mb-4">
                        Votre réservation a été confirmée et le paiement a été effectué avec succès.
                    </p>

                    <!-- Détails de la réservation -->
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">📋 Détails de la réservation</h5>

                            <div class="row text-start">
                                <div class="col-md-6 mb-3">
                                    <strong>Numéro :</strong><br>
                                    <span class="text-primary">{{ $reservation->numero_reservation ?? '#' . $reservation->id }}</span>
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
                                    <strong>Date de fin :</strong><br>
                                    {{ $reservation->end_at->format('d/m/Y à H:i') }}
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Montant payé :</strong><br>
                                    <span class="text-success fw-bold">{{ number_format($amount, 0, ',', ' ') }} FCFA</span>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Statut :</strong><br>
                                    <span class="badge bg-success">Payé et confirmé</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations supplémentaires -->
                    <div class="alert alert-info">
                        <i class='bx bx-info-circle'></i>
                        <strong>Confirmation envoyée :</strong> Un email et un SMS de confirmation ont été envoyés.
                    </div>

                    <!-- Boutons d'action -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                        <a href="{{ route('make-reservation') }}" class="btn btn-primary btn-lg">
                            <i class='bx bx-calendar-plus'></i> Nouvelle réservation
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-lg">
                            <i class='bx bx-home'></i> Retour à l'accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.success-icon {
    animation: scaleIn 0.5s ease-in-out;
}

@keyframes scaleIn {
    0% {
        transform: scale(0);
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
    }
}

.card {
    border-radius: 15px;
}
</style>
@endsection
