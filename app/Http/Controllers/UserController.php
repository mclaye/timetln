<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Resource;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $myReservationsToday = Reservation::where('user_id', $user->id)
            ->whereDate('start_at', Carbon::today())
            ->count();

        $myReservationsThisWeek = Reservation::where('user_id', $user->id)
            ->whereBetween('start_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->count();

        $myReservationsThisMonth = Reservation::where('user_id', $user->id)
            ->whereMonth('start_at', Carbon::now()->month)
            ->whereYear('start_at', Carbon::now()->year)
            ->count();

        $myTotalReservations = Reservation::where('user_id', $user->id)->count();

        $myReservationsByStatus = Reservation::where('user_id', $user->id)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $myPendingReservations = $myReservationsByStatus['pending'] ?? 0;
        $myConfirmedReservations = $myReservationsByStatus['confirmed'] ?? 0;
        $myCancelledReservations = $myReservationsByStatus['cancelled'] ?? 0;
        $myCompletedReservations = $myReservationsByStatus['completed'] ?? 0;

        $myUpcomingReservations = Reservation::where('user_id', $user->id)
            ->where('start_at', '>', Carbon::now())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('start_at', 'asc')
            ->limit(5)
            ->with('resource')
            ->get();

        $myRecentReservations = Reservation::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->with('resource')
            ->get();

        $myLast7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);

            $count = Reservation::where('user_id', $user->id)
                ->whereDate('start_at', $date)
                ->count();

            $myLast7Days[] = [
                'date' => $date->format('d/m'),
                'day' => $date->locale('fr')->isoFormat('ddd'),
                'count' => $count
            ];
        }

        $myTopResources = Reservation::where('user_id', $user->id)
            ->select('resource_id', DB::raw('count(*) as total'))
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

        $availableResources = Resource::orderBy('name', 'asc')
            ->limit(5)
            ->get();

        $myTotalSpent = Reservation::where('user_id', $user->id)
            ->where('status', 'confirmed')
            ->sum('price') ?? 0;

        $mySpentThisMonth = Reservation::where('user_id', $user->id)
            ->whereMonth('start_at', Carbon::now()->month)
            ->whereYear('start_at', Carbon::now()->year)
            ->where('status', 'confirmed')
            ->sum('price') ?? 0;

        $currentReservation = Reservation::where('user_id', $user->id)
            ->where('start_at', '<=', Carbon::now())
            ->where('end_at', '>=', Carbon::now())
            ->where('status', 'confirmed')
            ->with('resource')
            ->first();

        return view('dashboard.user.index', [
            'myReservationsToday' => $myReservationsToday,
            'myReservationsThisWeek' => $myReservationsThisWeek,
            'myReservationsThisMonth' => $myReservationsThisMonth,
            'myTotalReservations' => $myTotalReservations,

            'myPendingReservations' => $myPendingReservations,
            'myConfirmedReservations' => $myConfirmedReservations,
            'myCancelledReservations' => $myCancelledReservations,
            'myCompletedReservations' => $myCompletedReservations,

            'myUpcomingReservations' => $myUpcomingReservations,
            'myRecentReservations' => $myRecentReservations,
            'currentReservation' => $currentReservation,

            'myLast7Days' => $myLast7Days,
            'myTopResources' => $myTopResources,

            'availableResources' => $availableResources,

            'myTotalSpent' => $myTotalSpent,
            'mySpentThisMonth' => $mySpentThisMonth,

            'user' => $user
        ]);
    }
}
