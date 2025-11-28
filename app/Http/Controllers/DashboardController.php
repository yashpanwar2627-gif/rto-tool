<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Redirect to role-specific dashboard.
     */
    public function index(): RedirectResponse
    {
        $user = auth()->user();
        
        return redirect()->route($user->getDashboardRoute());
    }

    /**
     * Super Admin Dashboard.
     */
    public function adminDashboard(): View
    {
        return view('dashboards.admin', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Partner Dashboard.
     */
    public function partnerDashboard(): View
    {
        return view('dashboards.partner', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Project Admin Dashboard.
     */
    public function projectDashboard(): View
    {
        return view('dashboards.project', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Document Processor Dashboard.
     */
    public function processorDashboard(): View
    {
        return view('dashboards.processor', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Billing Manager Dashboard.
     */
    public function billingDashboard(): View
    {
        return view('dashboards.billing', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Accessories Manager Dashboard.
     */
    public function accessoriesDashboard(): View
    {
        return view('dashboards.accessories', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Customer Dashboard.
     */
    public function customerDashboard(): View
    {
        return view('dashboards.customer', [
            'user' => auth()->user(),
        ]);
    }
}
