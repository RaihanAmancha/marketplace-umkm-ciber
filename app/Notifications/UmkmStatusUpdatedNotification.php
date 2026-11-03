<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\UmkmProfile;

class UmkmStatusUpdatedNotification extends BaseNotification
{
    public function __construct(private readonly UmkmProfile $profile) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Status UMKM Diperbarui',
            'message' => 'Status UMKM "'.$this->profile->business_name.'" kini: '
                .$this->profile->status->label()
                .($this->profile->approval_notes ? '. Catatan: '.$this->profile->approval_notes : ''),
            'url' => route('umkm.profile.show', absolute: false),
            'icon' => 'building-storefront',
        ];
    }
}
