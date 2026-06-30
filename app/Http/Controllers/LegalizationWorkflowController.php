<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkflowLegalizationRequest;
use App\Models\LegalizationRequest;
use App\Services\LegalizationStatisticsService;
use App\Services\LegalizationWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LegalizationWorkflowController extends Controller
{
    public function __construct(
        protected LegalizationWorkflowService $workflowService,
        protected LegalizationStatisticsService $statsService,
    ) {}

    public function index(): View
    {
        $requests = $this->workflowService->getPendingReview(
            request('search'),
            request('status'),
            request('sort', 'desc')
        );

        $stats = $this->statsService->getOperatorStats();

        return view('legalization-workflow.index', compact('requests', 'stats'));
    }

    public function processing(): View
    {
        $requests = $this->workflowService->getProcessingQueue(
            request('search'),
            request('sort', 'desc')
        );

        $stats = $this->statsService->getOperatorStats();

        return view('legalization-workflow.processing', compact('requests', 'stats'));
    }

    public function show(LegalizationRequest $legalization): View
    {
        $legalization->load(['alumni.department', 'alumni.graduationYear', 'alumni.user', 'verifier', 'processor', 'completer']);

        return view('legalization-workflow.show', compact('legalization'));
    }

    public function startReview(LegalizationRequest $legalization): RedirectResponse
    {
        $this->workflowService->startVerification($legalization);

        return redirect()->route('legalization-workflow.show', $legalization)
            ->with('success', 'Document verification started.');
    }

    public function verify(WorkflowLegalizationRequest $request, LegalizationRequest $legalization): RedirectResponse
    {
        $this->workflowService->verify($legalization, $request->validated()['notes'] ?? null);

        return redirect()->route('legalization-workflow.show', $legalization)
            ->with('success', 'Document verified successfully.');
    }

    public function requestRevision(WorkflowLegalizationRequest $request, LegalizationRequest $legalization): RedirectResponse
    {
        $this->workflowService->requestRevision($legalization, $request->validated()['reason']);

        return redirect()->route('legalization-workflow.show', $legalization)
            ->with('success', 'Revision requested successfully.');
    }

    public function reject(WorkflowLegalizationRequest $request, LegalizationRequest $legalization): RedirectResponse
    {
        $this->workflowService->reject($legalization, $request->validated()['reason']);

        return redirect()->route('legalization-workflow.show', $legalization)
            ->with('success', 'Request rejected.');
    }

    public function startProcessing(WorkflowLegalizationRequest $request, LegalizationRequest $legalization): RedirectResponse
    {
        $this->workflowService->startProcessing($legalization, $request->validated()['notes'] ?? null);

        return redirect()->route('legalization-workflow.show', $legalization)
            ->with('success', 'Processing started.');
    }

    public function markReady(LegalizationRequest $legalization): RedirectResponse
    {
        $this->workflowService->markReadyForPickup($legalization);

        return redirect()->route('legalization-workflow.show', $legalization)
            ->with('success', 'Request marked as ready for pickup.');
    }

    public function complete(WorkflowLegalizationRequest $request, LegalizationRequest $legalization): RedirectResponse
    {
        $this->workflowService->complete($legalization, $request->validated()['notes'] ?? null);

        return redirect()->route('legalization-workflow.show', $legalization)
            ->with('success', 'Request completed successfully.');
    }

    public function archive(LegalizationRequest $legalization): RedirectResponse
    {
        $this->workflowService->archive($legalization);

        return redirect()->route('legalization-workflow.show', $legalization)
            ->with('success', 'Request archived.');
    }

    public function reopen(LegalizationRequest $legalization): RedirectResponse
    {
        $this->workflowService->reopen($legalization);

        return redirect()->route('legalization-workflow.show', $legalization)
            ->with('success', 'Request reopened for processing.');
    }
}
