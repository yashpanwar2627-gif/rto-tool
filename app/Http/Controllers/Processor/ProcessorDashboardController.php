<?php

namespace App\Http\Controllers\Processor;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProcessorDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        
        $stats = [
            'total_applications' => Application::where('customer_id', $user->id)->count(),
            'draft_applications' => Application::where('customer_id', $user->id)->where('status', 'draft')->count(),
            'submitted_applications' => Application::where('customer_id', $user->id)->where('status', 'submitted')->count(),
            'completed_applications' => Application::where('customer_id', $user->id)->where('status', 'completed')->count(),
        ];

        $recentApplications = Application::where('customer_id', $user->id)
            ->with('vehicleDetail')
            ->latest()
            ->take(5)
            ->get();

        return view('processor.dashboard', compact('stats', 'recentApplications'));
    }
}
