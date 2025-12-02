<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the super admin dashboard.
     */
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', User::STATUS_ACTIVE)->count(),
            'partners' => User::where('role', User::ROLE_PARTNER)->count(),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'applications' => Application::count(),
            'pending_applications' => Application::where('status', 'pending')->count(),
        ];

        $usersByRole = User::selectRaw('role, count(*) as count')
            ->groupBy('role')
            ->pluck('count', 'role')
            ->toArray();

        $recentUsers = User::latest()->take(5)->get();
        $recentApplications = Application::with('customer')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'usersByRole', 'recentUsers', 'recentApplications'));
    }
}
