<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AuditEvent;
use App\Enums\UmkmStatus;
use App\Enums\UserRole;
use App\Models\Role;
use App\Models\UmkmProfile;
use App\Models\User;
use App\Notifications\UmkmRegisteredNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly NotificationService $notifications,
    ) {}

    /**
     * Attempt to authenticate. Throws a ValidationException with an
     * Indonesian message on failure so the form can display it inline.
     *
     * @param  array{email: string, password: string}  $credentials
     */
    public function login(array $credentials, bool $remember = false): User
    {
        if (! Auth::guard('web')->attempt($credentials, $remember)) {
            $this->auditLog->log(
                event: AuditEvent::LoginFailed,
                description: 'Percobaan login gagal untuk '.$credentials['email'].'.',
            );

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi salah.',
            ]);
        }

        /** @var User $user */
        $user = Auth::guard('web')->user();

        if (! $user->is_active) {
            Auth::guard('web')->logout();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda telah dinonaktifkan. Silakan hubungi admin.',
            ]);
        }

        $user->forceFill(['last_login_at' => now()])->save();

        $this->auditLog->log(
            event: AuditEvent::Login,
            user: $user,
            auditable: $user,
            description: $user->name.' masuk ke sistem.',
        );

        return $user;
    }

    public function logout(): void
    {
        $user = Auth::guard('web')->user();

        if ($user !== null) {
            $this->auditLog->log(
                event: AuditEvent::Logout,
                user: $user,
                auditable: $user,
                description: $user->name.' keluar dari sistem.',
            );
        }

        Auth::guard('web')->logout();
    }

    /**
     * Register a marketplace customer account.
     *
     * @param  array{name: string, email: string, phone?: string|null, password: string}  $data
     */
    public function registerCustomer(array $data): User
    {
        $role = Role::query()->firstOrCreate(
            ['slug' => UserRole::Customer->value],
            ['name' => UserRole::Customer->label()],
        );

        $user = User::query()->create([
            'role_id' => $role->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
        ]);

        event(new Registered($user));

        $this->auditLog->log(
            event: AuditEvent::Registered,
            user: $user,
            auditable: $user,
            description: 'Akun pelanggan '.$user->email.' terdaftar.',
        );

        return $user;
    }

    /**
     * Register an UMKM member account together with its business profile
     * (status: pending approval).
     *
     * @param  array<string, mixed>  $data
     */
    public function registerUmkm(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $role = Role::query()->firstOrCreate(
                ['slug' => UserRole::UmkmMember->value],
                ['name' => UserRole::UmkmMember->label()],
            );

            $user = User::query()->create([
                'role_id' => $role->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
            ]);

            $profile = UmkmProfile::query()->create([
                'user_id' => $user->id,
                'business_name' => $data['business_name'],
                'slug' => $this->uniqueBusinessSlug($data['business_name']),
                'business_type' => $data['business_type'],
                'description' => $data['description'] ?? null,
                'address' => $data['address'],
                'city' => $data['city'],
                'province' => $data['province'],
                'postal_code' => $data['postal_code'] ?? null,
                'phone' => $data['business_phone'],
                'email' => $data['business_email'] ?? null,
                'nib_number' => $data['nib_number'] ?? null,
                'status' => UmkmStatus::Pending,
            ]);

            event(new Registered($user));

            $this->auditLog->log(
                event: AuditEvent::UmkmRegistered,
                user: $user,
                auditable: $profile,
                newValues: ['business_name' => $profile->business_name],
                description: 'UMKM "'.$profile->business_name.'" mendaftar.',
            );

            $this->notifications->notifyRoles(
                new UmkmRegisteredNotification($profile),
                UserRole::WebsiteAdmin,
                UserRole::SuperAdmin,
            );

            return $user;
        });
    }

    private function uniqueBusinessSlug(string $businessName): string
    {
        $base = Str::slug($businessName);
        $slug = $base;

        while (UmkmProfile::query()->withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(5));
        }

        return $slug;
    }
}
