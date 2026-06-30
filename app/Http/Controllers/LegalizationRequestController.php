<?php

namespace App\Http\Controllers;

use App\Models\LegalizationRequest;
use App\Services\LegalizationService;
use App\Services\LegalizationStatisticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LegalizationRequestController extends Controller
{
    public function __construct(
        protected LegalizationService $legalizationService,
        protected LegalizationStatisticsService $statsService,
    ) {}

    public function index(): View
    {
        $requests = $this->legalizationService->getPaginated(
            request('search'),
            array_filter([
                'status' => request('status'),
                'document_type' => request('document_type'),
                'graduation_year' => request('graduation_year'),
                'submitted_from' => request('submitted_from'),
                'submitted_to' => request('submitted_to'),
            ]),
            request('sort', 'desc')
        );

        $stats = $this->statsService->getAdminStats();

        return view('admin-legalizations.index', compact('requests', 'stats'));
    }

    public function show(LegalizationRequest $legalization): View
    {
        $legalization->load(['alumni.department', 'alumni.graduationYear', 'alumni.user', 'verifier', 'processor', 'completer']);

        return view('admin-legalizations.show', compact('legalization'));
    }

    public function destroy(LegalizationRequest $legalization): RedirectResponse
    {
        if ($legalization->uploaded_document) {
            \Storage::disk('public')->delete($legalization->uploaded_document);
        }

        $legalization->delete();

        return redirect()->route('admin-legalizations.index')
            ->with('success', 'Request deleted successfully.');
    }
}
