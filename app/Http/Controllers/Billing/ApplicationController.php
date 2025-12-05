<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications assigned to this billing manager.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();

        $query = Application::with(['customer', 'assignedProcessor', 'assignedAccessoriesManager', 'vehicleDetail'])
            ->where('assigned_billing_manager_id', $user->id);

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by application status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('vehicleDetail', function ($q) use ($search) {
                        $q->where('vehicle_number', 'like', "%{$search}%");
                    });
            });
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        return view('billing.applications.index', compact('applications'));
    }

    /**
     * Display the specified application.
     */
    public function show(Application $application): View
    {
        $user = auth()->user();

        // Verify application is assigned to this billing manager
        if ($application->assigned_billing_manager_id !== $user->id) {
            abort(403, 'You do not have access to this application.');
        }

        $application->load(['customer', 'assignedProcessor', 'assignedAccessoriesManager', 'assignedSectionManager', 'vehicleDetail', 'documents', 'statusHistory.changedBy']);

        return view('billing.applications.show', compact('application'));
    }

    /**
     * Mark payment as completed.
     */
    public function markPaid(Request $request, Application $application): RedirectResponse
    {
        $user = auth()->user();

        // Verify application is assigned to this billing manager
        if ($application->assigned_billing_manager_id !== $user->id) {
            abort(403, 'You do not have access to this application.');
        }

        $request->validate([
            'payment_amount' => 'required|numeric|min:0',
            'payment_notes' => 'nullable|string|max:500',
        ]);

        $oldStatus = $application->status;

        $application->update([
            'payment_status' => Application::PAYMENT_PAID,
            'payment_amount' => $request->payment_amount,
            'paid_at' => now(),
            'status' => Application::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);

        // Add status history
        $notes = "Payment of ₹{$request->payment_amount} received";
        if ($request->filled('payment_notes')) {
            $notes .= ". Notes: {$request->payment_notes}";
        }

        $application->statusHistory()->create([
            'from_status' => $oldStatus,
            'to_status' => Application::STATUS_COMPLETED,
            'notes' => $notes,
            'changed_by' => $user->id,
        ]);

        return back()->with('success', 'Payment marked as completed successfully.');
    }

    /**
     * Mark payment as failed.
     */
    public function markFailed(Request $request, Application $application): RedirectResponse
    {
        $user = auth()->user();

        // Verify application is assigned to this billing manager
        if ($application->assigned_billing_manager_id !== $user->id) {
            abort(403, 'You do not have access to this application.');
        }

        $request->validate([
            'failure_reason' => 'required|string|max:500',
        ]);

        $application->update([
            'payment_status' => Application::PAYMENT_FAILED,
        ]);

        // Add status history
        $application->statusHistory()->create([
            'from_status' => $application->status,
            'to_status' => $application->status,
            'notes' => "Payment failed. Reason: {$request->failure_reason}",
            'changed_by' => $user->id,
        ]);

        return back()->with('success', 'Payment marked as failed.');
    }

    /**
     * Process refund for a paid application.
     */
    public function refund(Request $request, Application $application): RedirectResponse
    {
        $user = auth()->user();

        // Verify application is assigned to this billing manager
        if ($application->assigned_billing_manager_id !== $user->id) {
            abort(403, 'You do not have access to this application.');
        }

        if ($application->payment_status !== Application::PAYMENT_PAID) {
            return back()->with('error', 'Only paid applications can be refunded.');
        }

        $request->validate([
            'refund_reason' => 'required|string|max:500',
        ]);

        $application->update([
            'payment_status' => Application::PAYMENT_REFUNDED,
        ]);

        // Add status history
        $application->statusHistory()->create([
            'from_status' => $application->status,
            'to_status' => $application->status,
            'notes' => "Payment refunded. Reason: {$request->refund_reason}",
            'changed_by' => $user->id,
        ]);

        return back()->with('success', 'Payment refunded successfully.');
    }
}
