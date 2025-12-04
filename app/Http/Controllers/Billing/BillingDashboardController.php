<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\View\View;

class BillingDashboardController extends Controller
{
    /**
     * Display the billing manager dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();

        // Get applications assigned to this billing manager
        $pendingPayments = Application::where('assigned_billing_manager_id', $user->id)
            ->where('payment_status', Application::PAYMENT_PENDING)
            ->count();

        $completedPayments = Application::where('assigned_billing_manager_id', $user->id)
            ->where('payment_status', Application::PAYMENT_PAID)
            ->count();

        $totalAmount = Application::where('assigned_billing_manager_id', $user->id)
            ->where('payment_status', Application::PAYMENT_PAID)
            ->sum('payment_amount');

        $recentApplications = Application::with(['customer', 'assignedProcessor', 'assignedAccessoriesManager', 'vehicleDetail'])
            ->where('assigned_billing_manager_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('billing.dashboard', compact(
            'pendingPayments',
            'completedPayments',
            'totalAmount',
            'recentApplications'
        ));
    }
}
