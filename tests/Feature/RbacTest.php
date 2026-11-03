<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\UmkmProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_backoffice_areas(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('finance.payments.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('dc.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('reports.index'))->assertForbidden();
    }

    public function test_website_admin_can_access_admin_but_not_finance(): void
    {
        $admin = User::factory()->websiteAdmin()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('finance.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_super_admin_can_access_everything(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($superAdmin)->get(route('finance.payments.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('dc.inventories.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.audit-logs.index'))->assertOk();
    }

    public function test_dc_officer_can_access_dc_area_only(): void
    {
        $officer = User::factory()->dcOfficer()->create();

        $this->actingAs($officer)->get(route('dc.dashboard'))->assertOk();
        $this->actingAs($officer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($officer)->get(route('finance.dashboard'))->assertForbidden();
    }

    public function test_chairman_can_view_dashboard_and_reports(): void
    {
        $chairman = User::factory()->chairman()->create();

        $this->actingAs($chairman)->get(route('chairman.dashboard'))->assertOk();
        $this->actingAs($chairman)->get(route('reports.index'))->assertOk();
        $this->actingAs($chairman)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_umkm_member_without_approval_is_redirected_from_products(): void
    {
        $profile = UmkmProfile::factory()->create(); // pending

        $this->actingAs($profile->user)
            ->get(route('umkm.products.index'))
            ->assertRedirect(route('umkm.profile.show'));
    }

    public function test_inactive_user_is_logged_out_by_middleware(): void
    {
        $user = User::factory()->customer()->create();

        $this->actingAs($user);
        $user->forceFill(['is_active' => false])->save();

        $this->get(route('orders.index'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
