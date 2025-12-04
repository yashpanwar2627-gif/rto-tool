<?php

namespace App\Http\Controllers\Section;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationSectionAssignment;
use App\Models\User;
use Illuminate\View\View;

class SectionDashboardController extends Controller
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
     * Display the section dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();
        $district = $user->district;
        $sectionType = $this->getSectionType();
        $sectionLabel = $this->getSectionLabel($sectionType);

        // Get assignments for this section manager
        $assignmentsQuery = ApplicationSectionAssignment::where('section_manager_id', $user->id);

        $stats = [
            'total_applications' => (clone $assignmentsQuery)->count(),
            'pending' => (clone $assignmentsQuery)->where('status', ApplicationSectionAssignment::STATUS_PENDING)->count(),
            'in_progress' => (clone $assignmentsQuery)->where('status', ApplicationSectionAssignment::STATUS_IN_PROGRESS)->count(),
            'completed' => (clone $assignmentsQuery)->where('status', ApplicationSectionAssignment::STATUS_COMPLETED)->count(),
        ];

        // Assignments by status
        $assignmentsByStatus = (clone $assignmentsQuery)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Recent applications assigned to this section manager
        $recentApplications = Application::with(['customer', 'assignedProcessor', 'assignedAccessoriesManager', 'vehicleDetail'])
            ->whereHas('sectionAssignments', function ($q) use ($user) {
                $q->where('section_manager_id', $user->id);
            })
            ->latest()
            ->take(10)
            ->get();

        return view('section.dashboard', compact(
            'stats',
            'assignmentsByStatus',
            'recentApplications',
            'district',
            'sectionType',
            'sectionLabel'
        ));
    }
}
