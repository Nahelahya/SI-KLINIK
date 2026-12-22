<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\Visit;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $totalPatients = Patient::count();
        $visitsToday = Visit::whereDate('visit_date', $today)->count();
        $waitingExamination = Visit::where('visit_status', Visit::MENUNGGU_PEMERIKSAAN)->count();
        $waitingPayment = Visit::where('visit_status', Visit::MENUNGGU_PEMBAYARAN)->count();

        $todayIncome = (float) Transaction::whereDate('transaction_date', $today)
            ->where('payment_status', Transaction::LUNAS)
            ->sum('total');

        $monthIncome = (float) Transaction::whereYear('transaction_date', now()->year)
            ->whereMonth('transaction_date', now()->month)
            ->where('payment_status', Transaction::LUNAS)
            ->sum('total');

        $visitsByStatus = Visit::select('visit_status', DB::raw('COUNT(*) as total'))
            ->groupBy('visit_status')
            ->pluck('total', 'visit_status');

        $recentVisits = Visit::with(['patient', 'doctor', 'service', 'transaction'])
            ->orderByDesc('visit_date')
            ->orderByDesc('visit_id')
            ->limit(8)
            ->get();

        $user = auth()->user();
        $isDokter = $user->hasRole(Role::DOKTER);
        $myExaminations = $isDokter
            ? Visit::with(['patient', 'service'])
                ->where('doctor_id', $user->doctor?->doctor_id)
                ->where('visit_status', Visit::MENUNGGU_PEMERIKSAAN)
                ->orderBy('visit_date')
                ->limit(5)
                ->get()
            : collect();

        return view('dashboard', compact(
            'totalPatients',
            'visitsToday',
            'waitingExamination',
            'waitingPayment',
            'todayIncome',
            'monthIncome',
            'visitsByStatus',
            'recentVisits',
            'myExaminations'
        ));
    }
}
