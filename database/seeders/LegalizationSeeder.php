<?php

namespace Database\Seeders;

use App\Enums\LegalizationStatus;
use App\Models\Alumni;
use App\Models\LegalizationRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class LegalizationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@alumni.test')->first();
        $operator = User::where('email', 'operator@alumni.test')->first();

        if (! $admin || ! $operator) {
            return;
        }

        $alumniList = Alumni::all();

        if ($alumniList->isEmpty()) {
            return;
        }

        $requests = [
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'diploma',
                'document_number' => 'DPL-2020-00123',
                'copies' => 3,
                'purpose' => 'Job application at PT. Tech Indonesia',
                'notes' => 'Need certified copies for HR department',
                'status' => LegalizationStatus::Completed,
                'submitted_at' => now()->subDays(30),
                'verified_by' => $operator->id,
                'verified_at' => now()->subDays(28),
                'verification_notes' => 'Document verified successfully',
                'processed_by' => $operator->id,
                'processed_at' => now()->subDays(25),
                'completed_by' => $admin->id,
                'completed_at' => now()->subDays(20),
            ],
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'academic_transcript',
                'document_number' => null,
                'copies' => 2,
                'purpose' => 'Master program admission at UI',
                'notes' => '',
                'status' => LegalizationStatus::Completed,
                'submitted_at' => now()->subDays(45),
                'verified_by' => $operator->id,
                'verified_at' => now()->subDays(43),
                'verification_notes' => 'All documents complete',
                'processed_by' => $operator->id,
                'processed_at' => now()->subDays(40),
                'completed_by' => $admin->id,
                'completed_at' => now()->subDays(35),
            ],
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'diploma',
                'document_number' => 'DPL-2019-00456',
                'copies' => 1,
                'purpose' => 'Scholarship application',
                'notes' => 'Urgent - deadline next week',
                'status' => LegalizationStatus::Processing,
                'submitted_at' => now()->subDays(10),
                'verified_by' => $operator->id,
                'verified_at' => now()->subDays(8),
                'verification_notes' => 'Verified, processing now',
                'processed_by' => $operator->id,
                'processed_at' => now()->subDays(5),
            ],
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'certificate',
                'document_number' => 'CERT-2021-00789',
                'copies' => 5,
                'purpose' => 'Company requirement',
                'notes' => '',
                'status' => LegalizationStatus::ReadyForPickup,
                'submitted_at' => now()->subDays(15),
                'verified_by' => $operator->id,
                'verified_at' => now()->subDays(13),
                'verification_notes' => 'Documents are valid',
                'processed_by' => $operator->id,
                'processed_at' => now()->subDays(10),
                'completed_by' => null,
                'completed_at' => null,
            ],
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'academic_transcript',
                'document_number' => null,
                'copies' => 2,
                'purpose' => 'Further study abroad',
                'notes' => 'Need English version if possible',
                'status' => LegalizationStatus::Verified,
                'submitted_at' => now()->subDays(5),
                'verified_by' => $operator->id,
                'verified_at' => now()->subDays(3),
                'verification_notes' => 'All good, ready for processing',
            ],
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'diploma',
                'document_number' => 'DPL-2022-00321',
                'copies' => 2,
                'purpose' => 'Visa application',
                'notes' => '',
                'status' => LegalizationStatus::DocumentVerification,
                'submitted_at' => now()->subDays(2),
            ],
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'other',
                'document_number' => 'OTH-2020-00654',
                'copies' => 1,
                'purpose' => 'Personal archive',
                'notes' => 'Just need one certified copy',
                'status' => LegalizationStatus::Submitted,
                'submitted_at' => now()->subDay(),
            ],
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'diploma',
                'document_number' => 'DPL-2021-00987',
                'copies' => 4,
                'purpose' => 'Government registration',
                'notes' => '',
                'status' => LegalizationStatus::NeedsRevision,
                'submitted_at' => now()->subDays(7),
                'verified_by' => $operator->id,
                'verified_at' => now()->subDays(5),
                'verification_notes' => 'Document number does not match records. Please resubmit with correct number.',
            ],
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'academic_transcript',
                'document_number' => null,
                'copies' => 3,
                'purpose' => 'Transfer to another university',
                'notes' => '',
                'status' => LegalizationStatus::Rejected,
                'submitted_at' => now()->subDays(20),
                'verified_by' => $operator->id,
                'verified_at' => now()->subDays(18),
                'rejection_reason' => 'Document is not an original or certified copy from the school.',
            ],
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'diploma',
                'document_number' => 'DPL-2020-00111',
                'copies' => 2,
                'purpose' => 'Employment verification',
                'notes' => '',
                'status' => LegalizationStatus::Draft,
                'submitted_at' => null,
            ],
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'certificate',
                'document_number' => 'CERT-2022-00222',
                'copies' => 1,
                'purpose' => 'Training certification',
                'notes' => '',
                'status' => LegalizationStatus::Draft,
                'submitted_at' => null,
            ],
            [
                'alumni' => $alumniList->random(),
                'document_type' => 'diploma',
                'document_number' => 'DPL-2019-00333',
                'copies' => 2,
                'purpose' => 'Marriage documentation',
                'notes' => '',
                'status' => LegalizationStatus::Archived,
                'submitted_at' => now()->subDays(90),
                'verified_by' => $operator->id,
                'verified_at' => now()->subDays(88),
                'verification_notes' => 'Verified',
                'processed_by' => $operator->id,
                'processed_at' => now()->subDays(85),
                'completed_by' => $admin->id,
                'completed_at' => now()->subDays(80),
            ],
        ];

        foreach ($requests as $requestData) {
            $alumni = $requestData['alumni'];
            unset($requestData['alumni']);

            $requestData['alumni_id'] = $alumni->id;
            $requestData['request_number'] = LegalizationRequest::generateRequestNumber();

            LegalizationRequest::create($requestData);
        }
    }
}
