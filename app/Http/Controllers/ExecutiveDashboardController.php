<?php

namespace App\Http\Controllers;

use App\Services\ExecutiveDashboardService;
use Illuminate\View\View;

class ExecutiveDashboardController extends Controller
{
    public function __construct(
        protected ExecutiveDashboardService $executiveService,
    ) {}

    public function index(): View
    {
        $kpis = $this->executiveService->getKPIs();
        $charts = $this->executiveService->getCharts();

        return view('principal.statistics', compact('kpis', 'charts'));
    }
}
