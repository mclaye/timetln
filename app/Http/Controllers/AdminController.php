<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Afficher le dashboard
     */
    public function index()
    {
        // Vérifier si l'utilisateur est admin ou manager
        $user = auth()->user();

        // Vérifier le rôle
        $userRole = $user->role ?? 'user';

        if (!in_array($userRole, ['admin', 'manager'])) {
            abort(403, 'Accès réservé aux administrateurs et managers');
        }

        // ============================================
        // STATISTIQUES GÉNÉRALES
        // ============================================

        // Réservations aujourd'hui
        $reservationsToday = Reservation::whereDate('start_at', Carbon::today())->count();

        // Réservations cette semaine
        $reservationsThisWeek = Reservation::whereBetween('start_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->count();

        // Réservations ce mois
        $reservationsThisMonth = Reservation::whereMonth('start_at', Carbon::now()->month)
            ->whereYear('start_at', Carbon::now()->year)
            ->count();

        // Total des réservations
        $totalReservations = Reservation::count();

        // ============================================
        // RÉSERVATIONS PAR STATUT
        // ============================================

        $reservationsByStatus = Reservation::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status')
            ->toArray();

        $pendingReservations = $reservationsByStatus['pending'] ?? 0;
        $confirmedReservations = $reservationsByStatus['confirmed'] ?? 0;
        $cancelledReservations = $reservationsByStatus['cancelled'] ?? 0;
        $completedReservations = $reservationsByStatus['completed'] ?? 0;

        // ============================================
        // RESSOURCES
        // ============================================

        $totalResources = Resource::count();
        $activeResources = $totalResources; // Toutes les ressources

        // ============================================
        // UTILISATEURS (Admin uniquement)
        // ============================================

        $totalUsers = 0;
        $newUsersThisMonth = 0;

        if ($userRole === 'admin') {
            $totalUsers = User::count();
            $newUsersThisMonth = User::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count();
        }

        // ============================================
        // RÉSERVATIONS PAR JOUR (7 derniers jours)
        // ============================================

        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = Reservation::whereDate('start_at', $date)->count();

            $last7Days[] = [
                'date' => $date->format('d/m'),
                'day' => $date->locale('fr')->isoFormat('ddd'),
                'count' => $count
            ];
        }

        // ============================================
        // TOP 5 RESSOURCES LES PLUS RÉSERVÉES
        // ============================================

        $topResources = Reservation::select('resource_id', DB::raw('count(*) as total'))
            ->groupBy('resource_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->with('resource')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->resource->name ?? 'Ressource supprimée',
                    'total' => $item->total
                ];
            });

        // ============================================
        // RÉSERVATIONS À VENIR (Prochaines 5)
        // ============================================

        $upcomingReservations = Reservation::where('start_at', '>', Carbon::now())
            ->where('status', 'confirmed')
            ->orderBy('start_at', 'asc')
            ->limit(5)
            ->with(['resource', 'user'])
            ->get();

        // ============================================
        // TAUX D'OCCUPATION
        // ============================================

        $occupancyRate = 0;
        if ($totalResources > 0) {
            $totalSlots = $totalResources * 30; // 30 jours
            $bookedSlots = Reservation::whereBetween('start_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth()
            ])->where('status', 'confirmed')->count();

            $occupancyRate = round(($bookedSlots / $totalSlots) * 100, 1);
        }

        // ============================================
        // REVENUS (Si vous avez un champ price)
        // ============================================

        $revenueThisMonth = Reservation::whereMonth('start_at', Carbon::now()->month)
            ->whereYear('start_at', Carbon::now()->year)
            ->where('status', 'confirmed')
            ->sum('price') ?? 0;

        $revenueThisYear = Reservation::whereYear('start_at', Carbon::now()->year)
            ->where('status', 'confirmed')
            ->sum('price') ?? 0;

        // ============================================
        // RETOURNER LA VUE
        // ============================================

        return view('dashboard.admin.index', [
            // Statistiques générales
            'reservationsToday' => $reservationsToday,
            'reservationsThisWeek' => $reservationsThisWeek,
            'reservationsThisMonth' => $reservationsThisMonth,
            'totalReservations' => $totalReservations,

            // Par statut
            'pendingReservations' => $pendingReservations,
            'confirmedReservations' => $confirmedReservations,
            'cancelledReservations' => $cancelledReservations,
            'completedReservations' => $completedReservations,

            // Ressources
            'totalResources' => $totalResources,
            'activeResources' => $activeResources,

            // Utilisateurs
            'totalUsers' => $totalUsers,
            'newUsersThisMonth' => $newUsersThisMonth,

            // Graphiques
            'last7Days' => $last7Days,
            'topResources' => $topResources,

            // Prochaines réservations
            'upcomingReservations' => $upcomingReservations,

            // Autres stats
            'occupancyRate' => $occupancyRate,
            'revenueThisMonth' => $revenueThisMonth,
            'revenueThisYear' => $revenueThisYear,

            // User role
            'userRole' => $userRole
        ]);
    }

    /**
     * API pour obtenir les stats en temps réel (optionnel)
     */
    public function getStats(Request $request)
    {
        $period = $request->get('period', 'today');

        switch ($period) {
            case 'today':
                $count = Reservation::whereDate('start_at', Carbon::today())->count();
                break;
            case 'week':
                $count = Reservation::whereBetween('start_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->count();
                break;
            case 'month':
                $count = Reservation::whereMonth('start_at', Carbon::now()->month)->count();
                break;
            default:
                $count = 0;
        }

        return response()->json([
            'period' => $period,
            'count' => $count
        ]);
    }
}
