<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLegalizationRequest;
use App\Http\Requests\UpdateLegalizationRequest;
use App\Models\LegalizationRequest;
use App\Models\User;
use App\Notifications\NewLegalizationRequest;
use App\Services\LegalizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MyLegalizationController extends Controller
{
    public function __construct(
        protected LegalizationService $legalizationService,
    ) {}

    public function index(): View
    {
        $requests = $this->legalizationService->getUserRequests(
            auth()->id(),
            request('search'),
            request('status')
        );

        return view('my-legalizations.index', compact('requests'));
    }

    public function create(): View
    {
        return view('my-legalizations.create');
    }

    public function store(StoreLegalizationRequest $request): RedirectResponse
    {
        $this->legalizationService->createDraft($request->validated(), auth()->id());

        return redirect()->route('my-legalizations.index')
            ->with('success', 'Legalization request created successfully.');
    }

    public function show(LegalizationRequest $myLegalization): View
    {
        $myLegalization->load(['alumni.department', 'alumni.graduationYear', 'verifier', 'processor', 'completer']);

        return view('my-legalizations.show', ['legalization' => $myLegalization]);
    }

    public function edit(LegalizationRequest $myLegalization): View
    {
        if (! $myLegalization->isEditable()) {
            abort(403, 'This request cannot be edited in its current status.');
        }

        return view('my-legalizations.edit', ['legalization' => $myLegalization]);
    }

    public function update(UpdateLegalizationRequest $request, LegalizationRequest $myLegalization): RedirectResponse
    {
        $this->legalizationService->updateDraft($myLegalization, $request->validated());

        return redirect()->route('my-legalizations.show', $myLegalization)
            ->with('success', 'Request updated successfully.');
    }

    public function submit(LegalizationRequest $myLegalization): RedirectResponse
    {
        $this->legalizationService->submitForReview($myLegalization);

        return redirect()->route('my-legalizations.show', $myLegalization)
            ->with('success', 'Request submitted for review successfully.');
    }

    public function cancel(LegalizationRequest $myLegalization): RedirectResponse
    {
        try {
            $this->legalizationService->cancelRequest($myLegalization);

            return redirect()->route('my-legalizations.show', $myLegalization)
                ->with('success', 'Request cancelled successfully.');
        } catch (\RuntimeException $e) {
            return redirect()->route('my-legalizations.show', $myLegalization)
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(LegalizationRequest $myLegalization): RedirectResponse
    {
        try {
            $this->legalizationService->deleteDraft($myLegalization);

            return redirect()->route('my-legalizations.index')
                ->with('success', 'Request deleted successfully.');
        } catch (\RuntimeException $e) {
            return redirect()->route('my-legalizations.index')
                ->with('error', $e->getMessage());
        }
    }
}
