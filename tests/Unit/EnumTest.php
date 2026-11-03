<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class EnumTest extends TestCase
{
    public function test_product_status_editable_states(): void
    {
        $this->assertTrue(ProductStatus::Draft->isEditableByOwner());
        $this->assertTrue(ProductStatus::Rejected->isEditableByOwner());
        $this->assertTrue(ProductStatus::Revision->isEditableByOwner());
        $this->assertFalse(ProductStatus::WaitingVerification->isEditableByOwner());
        $this->assertFalse(ProductStatus::Published->isEditableByOwner());
    }

    public function test_product_status_submittable_states(): void
    {
        $this->assertTrue(ProductStatus::Draft->isSubmittable());
        $this->assertFalse(ProductStatus::ReceivedByDc->isSubmittable());
    }

    public function test_order_status_cancellable_states(): void
    {
        $this->assertTrue(OrderStatus::PendingPayment->isCancellable());
        $this->assertTrue(OrderStatus::WaitingVerification->isCancellable());
        $this->assertFalse(OrderStatus::Processing->isCancellable());
        $this->assertFalse(OrderStatus::Completed->isCancellable());
    }

    public function test_order_status_final_states(): void
    {
        $this->assertTrue(OrderStatus::Completed->isFinal());
        $this->assertTrue(OrderStatus::Cancelled->isFinal());
        $this->assertTrue(OrderStatus::Expired->isFinal());
        $this->assertFalse(OrderStatus::Shipped->isFinal());
    }

    public function test_backoffice_roles(): void
    {
        $backoffice = UserRole::backoffice();

        $this->assertContains(UserRole::SuperAdmin, $backoffice);
        $this->assertContains(UserRole::Finance, $backoffice);
        $this->assertContains(UserRole::DcOfficer, $backoffice);
        $this->assertNotContains(UserRole::Customer, $backoffice);
        $this->assertNotContains(UserRole::UmkmMember, $backoffice);
    }
}
