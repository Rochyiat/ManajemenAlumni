<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole('Administrator')) {
            return $this->adminDashboard($user);
        }

        if ($user->hasRole('Operator')) {
            return $this->operatorDashboard($user);
        }

        if ($user->hasRole('Kepala Sekolah')) {
            return $this->principalDashboard($user);
        }

        if ($user->hasRole('Alumni')) {
            return $this->alumniDashboard($user);
        }

        return view('dashboard');
    }

    private function adminDashboard($user): View
    {
        $stats              = $this->dashboardService->getAdminStats();
        $chartData          = $this->dashboardService->getAdminChartData();
        $recentLegalizations = $this->dashboardService->getRecentLegalizationRequests(5);
        $notifications      = $user->notifications()->latest()->take(5)->get();
        $unreadCount        = $user->unreadNotifications()->count();

        return view('admin.dashboard', compact(
            'stats', 'chartData', 'recentLegalizations', 'notifications', 'unreadCount'
        ));
    }

    private function operatorDashboard($user): View
    {
        $stats         = $this->dashboardService->getOperatorStats();
        $recentRequests = $this->dashboardService->getRecentLegalizationRequests();
        $notifications  = $user->notifications()->latest()->take(5)->get();
        $unreadCount    = $user->unreadNotifications()->count();

        return view('operator.dashboard', compact(
            'stats', 'recentRequests', 'notifications', 'unreadCount'
        ));
    }

    private function principalDashboard($user): View
    {
        $stats       = $this->dashboardService->getPrincipalStats();
        $chartData   = $this->dashboardService->getPrincipalChartData();
        $notifications = $user->notifications()->latest()->take(5)->get();
        $unreadCount  = $user->unreadNotifications()->count();

        return view('principal.dashboard', compact(
            'stats', 'chartData', 'notifications', 'unreadCount'
        ));
    }

    private function alumniDashboard($user): View
    {
        $stats              = $this->dashboardService->getAlumniStats($user);
        $profile            = $this->dashboardService->getAlumniProfile($user);
        $latestNews         = $this->dashboardService->getLatestNewsForAlumni(5);
        $featuredAchievements = $this->dashboardService->getLatestFeaturedAchievements(3);
        $recentSubmissions  = $this->dashboardService->getAlumniRecentSubmissions($user, 5);
        $notifications      = $user->notifications()->latest()->take(5)->get();
        $unreadCount        = $user->unreadNotifications()->count();

        return view('alumni.dashboard', compact(
            'stats', 'profile', 'latestNews', 'featuredAchievements',
            'recentSubmissions', 'notifications', 'unreadCount'
        ));
    }
}
