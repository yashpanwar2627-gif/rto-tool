<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Services\ApplicationService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function __construct(
        protected ApplicationService $applicationService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Display the customer dashboard.
     */
    public function index(): View
    {
        $user = Auth::user();
        
        // Get applications linked by email in vehicle details
        $applications = Application::whereHas('vehicleDetail', function ($query) use ($user) {
            $query->where('email', $user->email);
        })
        ->with(['vehicleDetail'])
        ->orderBy('updated_at', 'desc')
        ->get();

        return view('customer.dashboard', [
            'applications' => $applications,
        ]);
    }

    /**
     * Get notifications for the customer.
     */
    public function notifications(): JsonResponse
    {
        $user = Auth::user();

        $notifications = $this->notificationService->getRecentNotifications($user);
        $badgeCount = $this->notificationService->getNotificationBadgeCount($user);

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'badge_count' => $badgeCount,
        ]);
    }
}
