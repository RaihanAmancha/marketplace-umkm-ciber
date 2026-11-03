<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\UmkmProfile;

class UmkmRegisteredNotification extends BaseNotification
{
    public function __construct(private readonly UmkmProfile $profile) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Pendaftaran UMKM Baru',
            'message' => 'UMKM "'.$this->profile->business_name.'" mendaftar dan menunggu persetujuan.',
            'url' => route('admin.umkm.show', $this->profile, absolute: false),
            'icon' => 'building-storefront',
        ];
    }
}
