<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AuditEvent;
use App\Enums\DocumentStatus;
use App\Enums\UmkmStatus;
use App\Models\UmkmDocument;
use App\Models\UmkmProfile;
use App\Models\User;
use App\Notifications\UmkmStatusUpdatedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class UmkmService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly FileStorageService $files,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateProfile(UmkmProfile $profile, array $data, ?UploadedFile $logo = null): UmkmProfile
    {
        if ($logo !== null) {
            $this->files->deletePublic($profile->logo_path);
            $data['logo_path'] = $this->files->storePublic($logo, 'umkm-logos');
        }

        // Any substantive change after a rejection or revision request puts
        // the profile back into the approval queue.
        if (in_array($profile->status, [UmkmStatus::Rejected, UmkmStatus::Revision], true)) {
            $data['status'] = UmkmStatus::Pending;
        }

        $profile->fill($data)->save();

        return $profile;
    }

    public function uploadDocument(UmkmProfile $profile, string $type, UploadedFile $file): UmkmDocument
    {
        return $profile->documents()->create([
            'type' => $type,
            'name' => $file->getClientOriginalName(),
            'file_path' => $this->files->storePublic($file, 'umkm-documents/'.$profile->id),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize() ?: 0,
            'status' => DocumentStatus::Pending,
        ]);
    }

    public function deleteDocument(UmkmDocument $document): void
    {
        $this->files->deletePublic($document->file_path);
        $document->delete();
    }

    public function approve(UmkmProfile $profile, User $approver, ?string $notes = null): UmkmProfile
    {
        return $this->decide($profile, $approver, UmkmStatus::Approved, AuditEvent::UmkmApproved, $notes);
    }

    public function reject(UmkmProfile $profile, User $approver, string $notes): UmkmProfile
    {
        return $this->decide($profile, $approver, UmkmStatus::Rejected, AuditEvent::UmkmRejected, $notes);
    }

    public function requestRevision(UmkmProfile $profile, User $approver, string $notes): UmkmProfile
    {
        return $this->decide($profile, $approver, UmkmStatus::Revision, AuditEvent::UmkmRevision, $notes);
    }

    public function verifyDocument(UmkmDocument $document, User $verifier, DocumentStatus $status, ?string $notes = null): UmkmDocument
    {
        $document->fill([
            'status' => $status,
            'notes' => $notes,
            'verified_by' => $verifier->id,
            'verified_at' => now(),
        ])->save();

        return $document;
    }

    private function decide(
        UmkmProfile $profile,
        User $approver,
        UmkmStatus $status,
        AuditEvent $event,
        ?string $notes,
    ): UmkmProfile {
        return DB::transaction(function () use ($profile, $approver, $status, $event, $notes): UmkmProfile {
            $previous = $profile->status;

            $profile->fill([
                'status' => $status,
                'approval_notes' => $notes,
                'approved_by' => $approver->id,
                'approved_at' => $status === UmkmStatus::Approved ? now() : null,
            ])->save();

            $this->auditLog->log(
                event: $event,
                user: $approver,
                auditable: $profile,
                oldValues: ['status' => $previous->value],
                newValues: ['status' => $status->value],
                description: 'UMKM "'.$profile->business_name.'" '.$status->label().'.',
            );

            $profile->user->notify(new UmkmStatusUpdatedNotification($profile));

            return $profile;
        });
    }
}
