<?php

namespace App\Services;

use App\Models\Alumni;
use App\Models\AlumniDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function getAlumniProfile(int $userId): ?Alumni
    {
        return Alumni::with(['department', 'graduationYear', 'schoolClass', 'documents'])
            ->where('user_id', $userId)
            ->first();
    }

    public function updateProfile(Alumni $alumni, array $data): Alumni
    {
        $alumni->update($data);

        if (isset($data['full_name']) && $alumni->user) {
            $alumni->user->update(['name' => $data['full_name']]);
        }

        if (isset($data['email']) && $alumni->user) {
            $alumni->user->update(['email' => $data['email']]);
        }

        return $alumni->fresh(['department', 'graduationYear', 'schoolClass', 'documents']);
    }

    public function uploadPhoto(Alumni $alumni, UploadedFile $file): Alumni
    {
        if ($alumni->profile_photo) {
            Storage::disk('public')->delete($alumni->profile_photo);
        }

        $path = $file->store('profile-photos', 'public');

        $alumni->update(['profile_photo' => $path]);

        return $alumni;
    }

    public function removePhoto(Alumni $alumni): Alumni
    {
        if ($alumni->profile_photo) {
            Storage::disk('public')->delete($alumni->profile_photo);
            $alumni->update(['profile_photo' => null]);
        }

        return $alumni;
    }

    public function uploadDocument(Alumni $alumni, string $name, UploadedFile $file): AlumniDocument
    {
        $path = $file->store('alumni-documents', 'public');

        return AlumniDocument::create([
            'alumni_id' => $alumni->id,
            'document_name' => $name,
            'file_path' => $path,
        ]);
    }

    public function deleteDocument(AlumniDocument $document): bool
    {
        Storage::disk('public')->delete($document->file_path);

        return $document->delete();
    }
}
