<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\ProductStatus;
use App\Enums\UserRole;
use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isBackoffice() || $user->isUmkmMember();
    }

    public function view(User $user, Product $product): bool
    {
        if ($product->isPublished() || $user->isBackoffice()) {
            return true;
        }

        return $this->owns($user, $product);
    }

    public function create(User $user): bool
    {
        return $user->isUmkmMember() && $user->hasApprovedUmkm();
    }

    public function update(User $user, Product $product): bool
    {
        return $this->owns($user, $product)
            && $product->status->isEditableByOwner();
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->owns($user, $product)
            && in_array($product->status, [ProductStatus::Draft, ProductStatus::Rejected], true);
    }

    public function submit(User $user, Product $product): bool
    {
        return $this->owns($user, $product)
            && $product->status->isSubmittable();
    }

    public function verify(User $user, Product $product): bool
    {
        return $user->hasRole(UserRole::WebsiteAdmin, UserRole::SuperAdmin)
            && $product->status === ProductStatus::WaitingVerification;
    }

    public function receive(User $user, Product $product): bool
    {
        return $user->hasRole(UserRole::DcOfficer, UserRole::SuperAdmin)
            && $product->status === ProductStatus::WaitingDelivery;
    }

    public function publish(User $user, Product $product): bool
    {
        return $user->hasRole(UserRole::WebsiteAdmin, UserRole::SuperAdmin)
            && in_array($product->status, [ProductStatus::ReceivedByDc, ProductStatus::Unpublished], true);
    }

    public function unpublish(User $user, Product $product): bool
    {
        return $user->hasRole(UserRole::WebsiteAdmin, UserRole::SuperAdmin)
            && $product->status === ProductStatus::Published;
    }

    private function owns(User $user, Product $product): bool
    {
        return $user->isUmkmMember()
            && $user->umkmProfile?->id === $product->umkm_profile_id;
    }
}
