<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Tenant;
use App\Models\Contract;
use App\Models\Payment;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques principales
        $stats = [
            'total_properties'    => Property::count(),
            'available'           => Property::where('status', 'disponible')->count(),
            'disponible'          => Property::where('status', 'disponible')->count(),
            'rented'              => Property::where('status', 'loué')->count(),
            'total_tenants'       => Tenant::count(),
            'active_contracts'    => Contract::where('status', 'actif')->count(),
            'monthly_revenue'     => Payment::where('status', 'payé')
                                        ->whereMonth('paid_date', Carbon::now()->month)
                                        ->sum('amount'),
            'pending_payments'    => Payment::where('status', 'en_attente')->count(),
            'overdue_payments'    => Payment::where('status', 'retard')->count(),
        ];

        // Revenus des 6 derniers mois
        $revenueChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenueChart[] = [
                'month'  => $month->translatedFormat('M Y'),
                'amount' => Payment::where('status', 'payé')
                                ->whereYear('paid_date', $month->year)
                                ->whereMonth('paid_date', $month->month)
                                ->sum('amount'),
            ];
        }

        // Répartition par type de bien
        $propertyTypes = Property::selectRaw('type, count(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type');

        // Dernières propriétés ajoutées
        $recentProperties = Property::with('activeContract.tenant')
            ->latest()->take(5)->get();

        // Paiements en attente urgents
        $urgentPayments = Payment::with(['contract.tenant', 'contract.property'])
            ->whereIn('status', ['en_attente', 'retard'])
            ->where('due_date', '<=', Carbon::now()->addDays(7))
            ->latest('due_date')
            ->take(5)
            ->get();

        // Contrats expirant bientôt (30 jours)
        $expiringContracts = Contract::with(['property', 'tenant'])
            ->where('status', 'actif')
            ->whereBetween('end_date', [Carbon::now(), Carbon::now()->addDays(30)])
            ->get();

        return view('dashboard.index', compact(
            'stats', 'revenueChart', 'propertyTypes',
            'recentProperties', 'urgentPayments', 'expiringContracts'
        ));
    }
}
