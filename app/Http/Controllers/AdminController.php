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
    public function index()
    {
        $user = auth()->user();
        $userRole = $user->role ?? 'user';

        $reservationQuery = Reservation::query();

        if (!in_array($userRole, ['admin', 'manager'])) {
            $reservationQuery->where('user_id', $user->id);
        }

        $reservationsToday = (clone $reservationQuery)
            ->whereDate('start_at', Carbon::today())
            ->count();

        $reservationsThisWeek = (clone $reservationQuery)
            ->whereBetween('start_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->count();

        $reservationsThisMonth = (clone $reservationQuery)
            ->whereMonth('start_at', Carbon::now()->month)
            ->whereYear('start_at', Carbon::now()->year)
            ->count();

        $totalReservations = (clone $reservationQuery)->count();

        $reservationsByStatus = (clone $reservationQuery)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $pendingReservations = $reservationsByStatus['pending'] ?? 0;
        $confirmedReservations = $reservationsByStatus['confirmed'] ?? 0;
        $cancelledReservations = $reservationsByStatus['cancelled'] ?? 0;
        $completedReservations = $reservationsByStatus['completed'] ?? 0;

        $totalResources = Resource::count();
        $activeResources = $totalResources;

        $totalUsers = 0;
        $newUsersThisMonth = 0;

        if ($userRole === 'admin') {
            $totalUsers = User::count();
            $newUsersThisMonth = User::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count();
        }

        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);

            $count = (clone $reservationQuery)
                ->whereDate('start_at', $date)
                ->count();

            $last7Days[] = [
                'date' => $date->format('d/m'),
                'day' => $date->locale('fr')->isoFormat('ddd'),
                'count' => $count
            ];
        }

        $topResources = collect();

        if (in_array($userRole, ['admin', 'manager'])) {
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
        }

        $upcomingReservations = (clone $reservationQuery)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $occupancyRate = 0;

        if ($totalResources > 0 && in_array($userRole, ['admin', 'manager'])) {
            $totalSlots = $totalResources * 30;

            $bookedSlots = Reservation::whereBetween('start_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth()
            ])->where('status', 'confirmed')->count();

            $occupancyRate = round(($bookedSlots / $totalSlots) * 100, 1);
        }

        $revenueThisMonth = 0;
        $revenueThisYear = 0;

        if (in_array($userRole, ['admin', 'manager'])) {
            $revenueThisMonth = Reservation::whereMonth('start_at', Carbon::now()->month)
                ->whereYear('start_at', Carbon::now()->year)
                ->where('status', 'confirmed')
                ->sum('price') ?? 0;

            $revenueThisYear = Reservation::whereYear('start_at', Carbon::now()->year)
                ->where('status', 'confirmed')
                ->sum('price') ?? 0;
        }

        return view('dashboard.admin.index', [
            'reservationsToday' => $reservationsToday,
            'reservationsThisWeek' => $reservationsThisWeek,
            'reservationsThisMonth' => $reservationsThisMonth,
            'totalReservations' => $totalReservations,

            'pendingReservations' => $pendingReservations,
            'confirmedReservations' => $confirmedReservations,
            'cancelledReservations' => $cancelledReservations,
            'completedReservations' => $completedReservations,

            'totalResources' => $totalResources,
            'activeResources' => $activeResources,

            'totalUsers' => $totalUsers,
            'newUsersThisMonth' => $newUsersThisMonth,

            'last7Days' => $last7Days,
            'topResources' => $topResources,

            'upcomingReservations' => $upcomingReservations,

            'occupancyRate' => $occupancyRate,
            'revenueThisMonth' => $revenueThisMonth,
            'revenueThisYear' => $revenueThisYear,

            'userRole' => $userRole
        ]);
    }

    public function getStats(Request $request)
    {
        $period = $request->get('period', 'today');

        $reservationQuery = Reservation::query();

        if (!in_array(auth()->user()->role ?? 'user', ['admin', 'manager'])) {
            $reservationQuery->where('user_id', auth()->id());
        }

        switch ($period) {
            case 'today':
                $count = $reservationQuery->whereDate('start_at', Carbon::today())->count();
                break;
            case 'week':
                $count = $reservationQuery->whereBetween('start_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->count();
                break;
            case 'month':
                $count = $reservationQuery
                    ->whereMonth('start_at', Carbon::now()->month)
                    ->whereYear('start_at', Carbon::now()->year)
                    ->count();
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
