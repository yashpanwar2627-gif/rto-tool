<?php

namespace App\Http\Controllers\Section;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationSectionAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    /**
     * Get section type from user role.
     */
    private function getSectionType(): string
    {
        $user = auth()->user();
        return match ($user->role) {
            User::ROLE_SECTION_FITNESS => 'fitness',
            User::ROLE_SECTION_GPS => 'gps',
            User::ROLE_SECTION_SPEED_CAM => 'speed_cam',
            User::ROLE_SECTION_REFLECTIVE_TAPE => 'reflective_tape',
            User::ROLE_SECTION_FIRE_CYLINDER => 'fire_cylinder',
            User::ROLE_SECTION_FIRST_AID => 'first_aid',
            default => 'unknown',
        };
    }

    /**
     * Get section label from type.
     */
    private function getSectionLabel(string $type): string
    {
        return match ($type) {
            'fitness' => 'Fitness',
            'gps' => 'GPS',
            'speed_cam' => 'Speed Cam',
            'reflective_tape' => 'Reflective Tape',
            'fire_cylinder' => 'Fire Cylinder',
            'first_aid' => 'First Aid Kit',
            default => ucwords(str_replace('_', ' ', $type)),
        };
    }

    /**
     * Display a listing of applications assigned to this section manager.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $district = $user->district;
        $sectionType = $this->getSectionType();
        $sectionLabel = $this->getSectionLabel($sectionType);

        // Only show applications assigned to this section manager via the pivot table
        $query = Application::with(['customer', 'assignedProcessor', 'assignedAccessoriesManager', 'vehicleDetail'])
            ->whereHas('sectionAssignments', function ($q) use ($user) {
                $q->where('section_manager_id', $user->id);
            });

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('vehicleDetail', function ($q) use ($search) {
                        $q->where('vehicle_number', 'like', "%{$search}%");
                    });
            });
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        return view('section.applications.index', compact(
            'applications',
            'district',
            'sectionType',
            'sectionLabel'
        ));
    }

    /**
     * Display the specified application.
     */
    public function show(Application $application): View
    {
        $user = auth()->user();
        $district = $user->district;
        $sectionType = $this->getSectionType();
        $sectionLabel = $this->getSectionLabel($sectionType);

        // Verify application is assigned to this section manager via pivot table
        $assignment = ApplicationSectionAssignment::where('application_id', $application->id)
            ->where('section_manager_id', $user->id)
            ->first();

        if (!$assignment) {
            abort(403, 'You do not have access to this application.');
        }

        $application->load(['customer', 'assignedProcessor', 'assignedAccessoriesManager', 'assignedBillingManager', 'vehicleDetail', 'documents', 'statusHistory.changedBy']);

        return view('section.applications.show', compact(
            'application',
            'district',
            'sectionType',
            'sectionLabel',
            'assignment'
        ));
    }
}
