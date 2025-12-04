<?php

namespace App\Http\Controllers\Section;

use App\Http\Controllers\Controller;
use App\Models\Application;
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
        $districtId = $user->district_id;
        $district = $user->district;
        $districtName = $district ? $district->name : null;
        $sectionType = $this->getSectionType();
        $sectionLabel = $this->getSectionLabel($sectionType);

        // Get applications in this district (by vehicle's city)
        $applicationsQuery = Application::whereHas('vehicleDetail', function ($q) use ($districtName) {
            $q->where('city', $districtName);
        });

        // Only show applications that are assigned to a processor (ready for section work)
        $stats = [
            'total_applications' => (clone $applicationsQuery)->whereNotNull('assigned_to')->count(),
            'pending' => (clone $applicationsQuery)
                ->whereNotNull('assigned_to')
                ->whereIn('status', [Application::STATUS_SUBMITTED, Application::STATUS_UNDER_REVIEW])
                ->count(),
            'in_progress' => (clone $applicationsQuery)
                ->whereNotNull('assigned_to')
                ->where('status', Application::STATUS_VERIFIED)
                ->count(),
            'completed' => (clone $applicationsQuery)
                ->whereNotNull('assigned_to')
                ->where('status', Application::STATUS_COMPLETED)
                ->count(),
        ];

        // Applications by status
        $applicationsByStatus = (clone $applicationsQuery)
            ->whereNotNull('assigned_to')
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Recent applications
        $recentApplications = Application::with(['customer', 'assignedProcessor', 'vehicleDetail'])
            ->whereHas('vehicleDetail', function ($q) use ($districtName) {
                $q->where('city', $districtName);
            })
            ->whereNotNull('assigned_to')
            ->latest()
            ->take(10)
            ->get();

        return view('section.dashboard', compact(
            'stats',
            'applicationsByStatus',
            'recentApplications',
            'district',
            'sectionType',
            'sectionLabel'
        ));
    }
}
