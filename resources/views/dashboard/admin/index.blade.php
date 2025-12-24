@extends('layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!-- Stats Cards -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
            <!-- Aujourd'hui -->
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Réservations Aujourd'hui</p>
                                <h4 class="my-1 text-info">{{ $reservationsToday }}</h4>
                                <p class="mb-0 font-13">{{ \Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMMM') }}</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto">
                                <i class='bx bxs-calendar'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cette semaine -->
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-danger">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Cette Semaine</p>
                                <h4 class="my-1 text-danger">{{ $reservationsThisWeek }}</h4>
                                <p class="mb-0 font-13">Réservations confirmées</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto">
                                <i class='bx bxs-calendar-week'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ce mois -->
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Ce Mois</p>
                                <h4 class="my-1 text-success">{{ $reservationsThisMonth }}</h4>
                                <p class="mb-0 font-13">{{ \Carbon\Carbon::now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                                <i class='bx bxs-bar-chart-alt-2'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total -->
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Total Réservations</p>
                                <h4 class="my-1 text-warning">{{ number_format($totalReservations) }}</h4>
                                <p class="mb-0 font-13">Toutes périodes confondues</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto">
                                <i class='bx bxs-book-bookmark'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--end row-->


        <!-- Prochaines Réservations -->
        <div class="card radius-10">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-0">Prochaines Réservations Confirmées</h6>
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
                                <th>Client</th>
                                <th>Début</th>
                                <th>Fin</th>
                                <th>Statut</th>
                                @if($revenueThisMonth > 0)
                                <th>Prix</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcomingReservations as $reservation)
                            <tr>
                                <td>#{{ $reservation->numero_reservation ?? $reservation->id }}</td>
                                <td>
                                    <strong>{{ $reservation->resource->name }}</strong><br>
                                    <small class="text-secondary">{{ $reservation->resource->type }}</small>
                                </td>
                                <td>{{ $reservation->user->name ?? 'N/A' }}</td>
                                <td>
                                    {{ $reservation->start_at->format('d/m/Y') }}<br>
                                    <small class="text-secondary">{{ $reservation->start_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    {{ $reservation->end_at->format('d/m/Y') }}<br>
                                    <small class="text-secondary">{{ $reservation->end_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <span class="badge
                                        @if($reservation->status === 'confirmed') bg-gradient-quepal
                                        @elseif($reservation->status === 'pending') bg-gradient-blooker
                                        @elseif($reservation->status === 'cancelled') bg-gradient-bloody
                                        @else bg-gradient-deepblue
                                        @endif text-white shadow-sm w-100">
                                        {{ ucfirst($reservation->status) }}
                                    </span>
                                </td>
                                @if($revenueThisMonth > 0)
                                <td>{{ number_format($reservation->price ?? 0, 0, ',', ' ') }} FCFA</td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ $revenueThisMonth > 0 ? '7' : '6' }}" class="text-center py-4">
                                    <i class='bx bx-calendar-x' style="font-size: 48px; color: #ccc;"></i>
                                    <p class="text-secondary mt-2">Aucune réservation confirmée à venir</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

      

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Données PHP converties en JavaScript
    const last7DaysData = @json($last7Days);
    const topResourcesData = @json($topResources);

    console.log('Last 7 Days Data:', last7DaysData);
    console.log('Top Resources Data:', topResourcesData);

    // Graphique 7 derniers jours (Ligne)
    const ctx1 = document.getElementById('chart1').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: last7DaysData.map(item => item.date),
            datasets: [{
                label: 'Réservations',
                data: last7DaysData.map(item => item.count),
                borderColor: '#14abef',
                backgroundColor: 'rgba(20, 171, 239, 0.1)',
                tension: 0.4,
                fill: true,
                borderWidth: 3,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#14abef',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        size: 14
                    },
                    bodyFont: {
                        size: 13
                    },
                    callbacks: {
                        label: function(context) {
                            return 'Réservations: ' + context.parsed.y;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        callback: function(value) {
                            if (Number.isInteger(value)) {
                                return value;
                            }
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Graphique Top Ressources (Donut)
    const ctx2 = document.getElementById('chart2').getContext('2d');

    // Vérifier s'il y a des données
    const hasTopResourcesData = topResourcesData.length > 0 && topResourcesData.some(item => item.total > 0);

    if (hasTopResourcesData) {
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: topResourcesData.map(item => item.name),
                datasets: [{
                    data: topResourcesData.map(item => item.total),
                    backgroundColor: [
                        '#14abef',
                        '#02ba5a',
                        '#d13adf',
                        '#fba540',
                        '#ff6384'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    } else {
        // Afficher un message si pas de données
        ctx2.canvas.parentElement.innerHTML = '<div class="text-center py-5"><i class="bx bx-data" style="font-size: 48px; color: #ccc;"></i><p class="text-secondary mt-2">Aucune donnée disponible</p></div>';
    }

    // Graphique Statuts (Donut)
    const ctx4 = document.getElementById('chart4').getContext('2d');

    const statusData = [
        {{ $confirmedReservations }},
        {{ $pendingReservations }},
        {{ $cancelledReservations }},
        {{ $completedReservations }}
    ];

    const hasStatusData = statusData.some(value => value > 0);

    if (hasStatusData) {
        new Chart(ctx4, {
            type: 'doughnut',
            data: {
                labels: ['Confirmées', 'En attente', 'Annulées', 'Terminées'],
                datasets: [{
                    data: statusData,
                    backgroundColor: [
                        '#02ba5a',
                        '#fba540',
                        '#ff6384',
                        '#14abef'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    } else {
        ctx4.canvas.parentElement.innerHTML = '<div class="text-center py-5"><i class="bx bx-data" style="font-size: 48px; color: #ccc;"></i><p class="text-secondary mt-2">Aucune réservation</p></div>';
    }

    @if($userRole === 'admin' && $revenueThisMonth > 0)
    // Graphique Revenus (Barres)
    const ctx3 = document.getElementById('chart3').getContext('2d');
    new Chart(ctx3, {
        type: 'bar',
        data: {
            labels: ['Revenus'],
            datasets: [{
                label: 'Ce Mois',
                data: [{{ $revenueThisMonth }}],
                backgroundColor: '#02ba5a',
                borderRadius: 8,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            return 'Revenus: ' + context.parsed.y.toLocaleString('fr-FR') + ' FCFA';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString('fr-FR') + ' FCFA';
                        }
                    }
                }
            }
        }
    });
    @endif

    // Log pour debug
    console.log('Graphiques chargés avec succès');
    console.log('Réservations 7 jours:', last7DaysData.map(item => item.count));
    console.log('Top Ressources:', topResourcesData.map(item => item.name + ': ' + item.total));
</script>
@endpush
@endsection
