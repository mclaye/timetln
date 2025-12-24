@extends('layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!-- Welcome Message -->
        <div class="row">
            <div class="col-12">
                <div class="card radius-10 border-start border-0 border-4 border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <h4 class="mb-1">Bienvenue, {{ $user->name }} !</h4>
                                <p class="mb-0 text-secondary">Voici un aperçu de vos réservations</p>
                            </div>
                            @if($currentReservation)
                            <div class="ms-auto">
                                <div class="badge bg-gradient-quepal text-white p-3">
                                    <i class='bx bxs-calendar-check'></i>
                                    Réservation en cours : {{ $currentReservation->resource->name }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
            <!-- Aujourd'hui -->
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Aujourd'hui</p>
                                <h4 class="my-1 text-info">{{ $myReservationsToday }}</h4>
                                <p class="mb-0 font-13">{{ \Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMMM') }}</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto">
                                <i class='bx bxs-calendar-event'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cette semaine -->
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Cette Semaine</p>
                                <h4 class="my-1 text-success">{{ $myReservationsThisWeek }}</h4>
                                <p class="mb-0 font-13">Mes réservations</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                                <i class='bx bxs-calendar-week'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ce mois -->
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Ce Mois</p>
                                <h4 class="my-1 text-warning">{{ $myReservationsThisMonth }}</h4>
                                <p class="mb-0 font-13">{{ \Carbon\Carbon::now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto">
                                <i class='bx bxs-calendar-star'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total -->
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-danger">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Total</p>
                                <h4 class="my-1 text-danger">{{ $myTotalReservations }}</h4>
                                <p class="mb-0 font-13">Toutes mes réservations</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto">
                                <i class='bx bxs-book-bookmark'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--end row-->


        <!-- Mes Prochaines Réservations -->
        <div class="card radius-10">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-0">🔜 Mes Prochaines Réservations</h6>
                    </div>
                    <div class="ms-auto">
                        <a href="{{ route('reservations.create') }}" class="btn btn-primary btn-sm">
                            <i class='bx bx-plus'></i> Nouvelle Réservation
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>N° Réservation</th>
                                <th>Ressource</th>
                                <th>Début</th>
                                <th>Fin</th>
                                <th>Statut</th>
                                @if($myTotalSpent > 0)
                                <th>Prix</th>
                                @endif
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myUpcomingReservations as $reservation)
                            <tr>
                                <td><strong>#{{ $reservation->numero_reservation ?? $reservation->id }}</strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="widgets-icons-2 rounded-circle bg-light-info text-info me-2">
                                            <i class='bx bxs-building'></i>
                                        </div>
                                        <div>
                                            <strong>{{ $reservation->resource->name }}</strong><br>
                                            <small class="text-secondary">{{ $reservation->resource->type }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $reservation->start_at->format('d/m/Y') }}</strong><br>
                                    <small class="text-secondary">{{ $reservation->start_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <strong>{{ $reservation->end_at->format('d/m/Y') }}</strong><br>
                                    <small class="text-secondary">{{ $reservation->end_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <span class="badge
                                        @if($reservation->status === 'confirmed') bg-gradient-quepal
                                        @elseif($reservation->status === 'pending') bg-gradient-blooker
                                        @endif text-white shadow-sm">
                                        @if($reservation->status === 'confirmed') ✓ Confirmée
                                        @elseif($reservation->status === 'pending') ⏳ En attente
                                        @endif
                                    </span>
                                </td>
                                @if($myTotalSpent > 0)
                                <td><strong>{{ number_format($reservation->price ?? 0, 0, ',', ' ') }} FCFA</strong></td>
                                @endif
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="#" class="btn btn-sm btn-outline-primary">
                                            <i class='bx bx-show'></i>
                                        </a>
                                        @if($reservation->status === 'pending')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class='bx bx-x'></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ $myTotalSpent > 0 ? '7' : '6' }}" class="text-center py-5">
                                    <i class='bx bx-calendar-x' style="font-size: 48px; color: #ccc;"></i>
                                    <p class="text-secondary mt-2 mb-3">Aucune réservation à venir</p>
                                    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
                                        <i class='bx bx-plus'></i> Créer une réservation
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Bottom Row -->
        <div class="row">

            <!-- Ressources Disponibles -->
            <div class="col-12 col-lg-4 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header bg-transparent">
                        <div class="d-flex align-items-center">
                            <div>
                                <h6 class="mb-0">Ressources Disponibles</h6>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            @foreach($availableResources as $resource)
                            <div class="list-group-item bg-transparent border-0 px-0">
                                <div class="d-flex align-items-center">
                                    <div class="widgets-icons-2 rounded-circle bg-light-primary text-primary me-3">
                                        <i class='bx bxs-building'></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $resource->name }}</h6>
                                        <small class="text-secondary">{{ $resource->type }}</small>
                                        @if($resource->capacity)
                                        <br><small class="text-muted">Capacité: {{ $resource->capacity }}</small>
                                        @endif
                                    </div>
                                    <a href="{{ route('reservations.create', ['resource' => $resource->id]) }}"
                                       class="btn btn-sm btn-primary">
                                        Réserver
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <a href="#" class="text-primary">
                            Voir toutes les ressources <i class='bx bx-right-arrow-alt'></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Finances -->
            @if($myTotalSpent > 0)
            <div class="col-12 col-lg-4 d-flex">
                <div class="card w-100 radius-10">
                    <div class="card-body">
                        <div class="card radius-10 border shadow-none mb-3">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <p class="mb-0 text-secondary">Dépenses Ce Mois</p>
                                        <h4 class="my-1">{{ number_format($mySpentThisMonth, 0, ',', ' ') }} FCFA</h4>
                                        <p class="mb-0 font-13">{{ \Carbon\Carbon::now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
                                    </div>
                                    <div class="widgets-icons-2 bg-gradient-cosmic text-white ms-auto">
                                        <i class='bx bxs-wallet'></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card radius-10 border shadow-none mb-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <p class="mb-0 text-secondary">Total Dépensé</p>
                                        <h4 class="my-1">{{ number_format($myTotalSpent, 0, ',', ' ') }} FCFA</h4>
                                        <p class="mb-0 font-13">Toutes périodes</p>
                                    </div>
                                    <div class="widgets-icons-2 bg-gradient-ibiza text-white ms-auto">
                                        <i class='bx bxs-credit-card'></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div><!--end row-->

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Données
    const myLast7DaysData = @json($myLast7Days);
    const myTopResourcesData = @json($myTopResources);

    // Graphique 7 derniers jours
    const ctx1 = document.getElementById('chart1').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: myLast7DaysData.map(item => item.date),
            datasets: [{
                label: 'Mes Réservations',
                data: myLast7DaysData.map(item => item.count),
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true,
                borderWidth: 3,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });

    // Graphique Ressources Préférées
    const ctx2 = document.getElementById('chart2').getContext('2d');
    if (myTopResourcesData.length > 0) {
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: myTopResourcesData.map(item => item.name),
                datasets: [{
                    data: myTopResourcesData.map(item => item.total),
                    backgroundColor: ['#667eea', '#02ba5a', '#fba540', '#ff6384', '#14abef'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    } else {
        ctx2.canvas.parentElement.innerHTML = '<div class="text-center py-5"><i class="bx bx-data" style="font-size: 48px; color: #ccc;"></i><p class="text-secondary mt-2">Aucune donnée</p></div>';
    }

    // Graphique Statuts
    const ctx4 = document.getElementById('chart4').getContext('2d');
    const statusData = [{{ $myConfirmedReservations }}, {{ $myPendingReservations }}, {{ $myCancelledReservations }}, {{ $myCompletedReservations }}];

    if (statusData.some(v => v > 0)) {
        new Chart(ctx4, {
            type: 'doughnut',
            data: {
                labels: ['Confirmées', 'En attente', 'Annulées', 'Terminées'],
                datasets: [{
                    data: statusData,
                    backgroundColor: ['#02ba5a', '#fba540', '#ff6384', '#14abef'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }
            }
        });
    } else {
        ctx4.canvas.parentElement.innerHTML = '<div class="text-center py-5"><i class="bx bx-calendar-x" style="font-size: 48px; color: #ccc;"></i><p class="text-secondary mt-2">Aucune réservation</p></div>';
    }
</script>
@endpush
@endsection
