<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AuditEvent;
use App\Enums\UmkmStatus;
use App\Models\UmkmProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->customer()->create();

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'event' => AuditEvent::Login->value,
        ]);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->customer()->create();

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'salah-total-123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->customer()->inactive()->create();

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->customer()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'event' => AuditEvent::Logout->value,
        ]);
    }

    public function test_customer_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@example.com',
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'baru@example.com')->firstOrFail();
        $this->assertSame('customer', $user->role->slug);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'event' => AuditEvent::Registered->value,
        ]);
    }

    public function test_umkm_can_register_with_business_profile(): void
    {
        User::factory()->websiteAdmin()->create();

        $response = $this->post(route('register.umkm.store'), [
            'name' => 'Bu Siti',
            'email' => 'siti@example.com',
            'phone' => '081234567891',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'business_name' => 'Dapur Siti',
            'business_type' => 'Kuliner',
            'description' => 'Aneka camilan rumahan.',
            'address' => 'Jl. Melati No. 1',
            'city' => 'Depok',
            'province' => 'Jawa Barat',
            'postal_code' => '16424',
            'business_phone' => '081234567892',
            'business_email' => 'dapur@example.com',
            'nib_number' => '1234567890123',
        ]);

        $response->assertRedirect(route('umkm.profile.show'));

        $profile = UmkmProfile::query()->where('business_name', 'Dapur Siti')->firstOrFail();
        $this->assertSame(UmkmStatus::Pending, $profile->status);
        $this->assertSame('umkm_member', $profile->user->role->slug);

        // Admin is notified about the new registration.
        $this->assertDatabaseCount('notifications', 1);
        $this->assertDatabaseHas('audit_logs', [
            'event' => AuditEvent::UmkmRegistered->value,
        ]);
    }

    public function test_registration_validates_password_confirmation(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'baru2@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'beda123456',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }
}
