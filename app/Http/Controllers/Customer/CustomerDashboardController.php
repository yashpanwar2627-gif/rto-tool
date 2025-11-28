<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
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

        $summary = $this->applicationService->getApplicationSummary($user);
        $applications = $this->applicationService->getCustomerApplications($user);
        $recentApplications = $applications->take(5);
        $notificationBadgeCount = $this->notificationService->getNotificationBadgeCount($user);

        // Calculate completion percentage for draft applications
        $drafts = $applications->where('status', 'draft')->map(function ($application) {
            $application->completion_percentage = $this->applicationService->calculateCompletionPercentage($application);
            return $application;
        });

        return view('customer.dashboard', [
            'summary' => $summary,
            'recentApplications' => $recentApplications,
            'drafts' => $drafts,
            'notificationBadgeCount' => $notificationBadgeCount,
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
