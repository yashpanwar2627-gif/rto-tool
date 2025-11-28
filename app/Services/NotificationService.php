<?php

namespace App\Services;

use App\Mail\ApplicationStatusChanged;
use App\Mail\ApplicationSubmitted;
use App\Models\Application;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Send submission confirmation email.
     *
     * @param Application $application
     * @return void
     */
    public function sendSubmissionConfirmation(Application $application): void
    {
        $customer = $application->customer;

        Mail::to($customer->email)->queue(new ApplicationSubmitted($application));
    }

    /**
     * Send status change notification.
     *
     * @param Application $application
     * @param string $oldStatus
     * @param string $newStatus
     * @param string|null $notes
     * @return void
     */
    public function sendStatusChangeNotification(
        Application $application,
        string $oldStatus,
        string $newStatus,
        ?string $notes = null
    ): void {
        $customer = $application->customer;

        Mail::to($customer->email)->queue(
            new ApplicationStatusChanged($application, $oldStatus, $newStatus, $notes)
        );
    }

    /**
     * Get notification badge count for a customer.
     * Counts documents requiring attention (rejected status).
     *
     * @param User $customer
     * @return int
     */
    public function getNotificationBadgeCount(User $customer): int
    {
        return $customer->applications()
            ->with('documents')
            ->get()
            ->flatMap(function ($application) {
                return $application->documents;
            })
            ->where('status', 'rejected')
            ->whereNull('parent_document_id')
            ->count();
    }

    /**
     * Get recent notifications for a customer.
     *
     * @param User $customer
     * @param int $limit
     * @return \Illuminate\Support\Collection
     */
    public function getRecentNotifications(User $customer, int $limit = 10)
    {
        // Get recent status changes as notifications
        return $customer->applications()
            ->with(['statusHistory' => function ($query) use ($limit) {
                $query->orderBy('created_at', 'desc')->limit($limit);
            }])
            ->get()
            ->flatMap(function ($application) {
                return $application->statusHistory->map(function ($history) use ($application) {
                    return [
                        'id' => $history->id,
                        'application_id' => $application->id,
                        'reference_number' => $application->reference_number,
                        'message' => $this->formatStatusChangeMessage($history->from_status, $history->to_status),
                        'timestamp' => $history->created_at,
                        'action_link' => route('customer.applications.show', $application),
                        'notes' => $history->notes,
                    ];
                });
            })
            ->sortByDesc('timestamp')
            ->take($limit)
            ->values();
    }

    /**
     * Format status change message.
     *
     * @param string|null $fromStatus
     * @param string $toStatus
     * @return string
     */
    protected function formatStatusChangeMessage(?string $fromStatus, string $toStatus): string
    {
        $statusLabels = [
            'draft' => 'Draft',
            'submitted' => 'Submitted',
            'under_review' => 'Under Review',
            'verified' => 'Verified',
            'completed' => 'Completed',
            'rejected' => 'Rejected',
        ];

        $toLabel = $statusLabels[$toStatus] ?? ucfirst($toStatus);

        if ($fromStatus === null) {
            return "Application created as {$toLabel}";
        }

        $fromLabel = $statusLabels[$fromStatus] ?? ucfirst($fromStatus);
        return "Application status changed from {$fromLabel} to {$toLabel}";
    }
}
