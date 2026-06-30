<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAlumniProfileRequest;
use App\Http\Requests\UploadDocumentRequest;
use App\Http\Requests\UploadPhotoRequest;
use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AlumniProfileController extends Controller
{
    public function __construct(
        protected ProfileService $profileService,
    ) {}

    public function index(): View
    {
        $alumni = $this->profileService->getAlumniProfile(auth()->id());

        if (! $alumni) {
            abort(404, 'Alumni profile not found.');
        }

        return view('alumni-profile.show', compact('alumni'));
    }

    public function edit(): View
    {
        $alumni = $this->profileService->getAlumniProfile(auth()->id());

        if (! $alumni) {
            abort(404, 'Alumni profile not found.');
        }

        return view('alumni-profile.edit', compact('alumni'));
    }

    public function update(UpdateAlumniProfileRequest $request): RedirectResponse
    {
        $alumni = $this->profileService->getAlumniProfile(auth()->id());

        if (! $alumni) {
            abort(404, 'Alumni profile not found.');
        }

        $this->profileService->updateProfile($alumni, $request->validated());

        return redirect()->route('alumni-profile.index')
            ->with('success', 'Profile updated successfully.');
    }

    public function uploadPhoto(UploadPhotoRequest $request): RedirectResponse
    {
        $alumni = $this->profileService->getAlumniProfile(auth()->id());

        if (! $alumni) {
            abort(404, 'Alumni profile not found.');
        }

        $this->profileService->uploadPhoto($alumni, $request->file('photo'));

        return redirect()->route('alumni-profile.index')
            ->with('success', 'Profile photo updated successfully.');
    }

    public function removePhoto(): RedirectResponse
    {
        $alumni = $this->profileService->getAlumniProfile(auth()->id());

        if (! $alumni) {
            abort(404, 'Alumni profile not found.');
        }

        $this->profileService->removePhoto($alumni);

        return redirect()->route('alumni-profile.index')
            ->with('success', 'Profile photo removed successfully.');
    }

    public function uploadDocument(UploadDocumentRequest $request): RedirectResponse
    {
        $alumni = $this->profileService->getAlumniProfile(auth()->id());

        if (! $alumni) {
            abort(404, 'Alumni profile not found.');
        }

        $this->profileService->uploadDocument(
            $alumni,
            $request->input('document_name'),
            $request->file('file'),
        );

        return redirect()->route('alumni-profile.index')
            ->with('success', 'Document uploaded successfully.');
    }

    public function deleteDocument(int $documentId): RedirectResponse
    {
        $alumni = $this->profileService->getAlumniProfile(auth()->id());

        if (! $alumni) {
            abort(404, 'Alumni profile not found.');
        }

        $document = $alumni->documents()->where('id', $documentId)->firstOrFail();

        $this->profileService->deleteDocument($document);

        return redirect()->route('alumni-profile.index')
            ->with('success', 'Document deleted successfully.');
    }
}
