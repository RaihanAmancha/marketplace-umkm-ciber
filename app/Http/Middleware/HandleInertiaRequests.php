<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Models\CartItem;
use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Middleware;
use Symfony\Component\HttpFoundation\Response;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Handle an incoming request, ensuring Inertia visits targeting
     * unmigrated Phase 2 Blade pages trigger a full-page reload cleanly.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = parent::handle($request, $next);

        if (
            $request->header('X-Inertia')
            && $response->getStatusCode() === 200
            && ! $response->headers->has('X-Inertia')
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
        ) {
            return Inertia::location($request->fullUrl());
        }

        return $response;
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        if ($user !== null) {
            $user->loadMissing(['role', 'umkmProfile']);
        }

        $role = $user?->roleEnum();

        return [
            ...parent::share($request),
            'appName' => config('app.name'),
            'auth' => [
                'user' => $user !== null ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'email_verified_at' => $user->email_verified_at?->toIso8601String(),
                    'avatar_url' => $user->avatar_path
                        ? Storage::disk('public')->url($user->avatar_path)
                        : null,
                    'role' => [
                        'slug' => $role->value,
                        'label' => $role->label(),
                    ],
                    'is_customer' => $role === UserRole::Customer,
                    'is_super_admin' => $role === UserRole::SuperAdmin,
                    'is_admin_area' => in_array($role, [UserRole::SuperAdmin, UserRole::WebsiteAdmin], true),
                    'is_finance' => $role === UserRole::Finance,
                    'is_dc' => $role === UserRole::DcOfficer,
                    'is_chairman' => $role === UserRole::Chairman,
                    'is_umkm' => $role === UserRole::UmkmMember,
                    'has_approved_umkm' => $user->hasApprovedUmkm(),
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'warning' => fn () => $request->session()->get('warning'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'cartCount' => fn () => $user !== null
                ? (int) CartItem::query()
                    ->whereHas('cart', fn ($query) => $query->where('user_id', $user->id))
                    ->sum('quantity')
                : 0,
            'notifications' => fn () => $user !== null ? [
                'unreadCount' => $user->unreadNotifications()->count(),
                'latest' => $user->notifications()
                    ->latest()
                    ->limit(5)
                    ->get()
                    ->map(fn ($notification): array => [
                        'id' => $notification->id,
                        'title' => data_get($notification->data, 'title'),
                        'message' => data_get($notification->data, 'message'),
                        'icon' => data_get($notification->data, 'icon', 'bell'),
                        'read_at' => $notification->read_at?->toIso8601String(),
                        'time_ago' => $notification->created_at->diffForHumans(),
                    ])
                    ->values()
                    ->all(),
            ] : [
                'unreadCount' => 0,
                'latest' => [],
            ],
            'site' => fn () => [
                'name' => Setting::get('site.name', 'CIBER Distribution Center'),
                'tagline' => Setting::get('site.tagline', 'Marketplace & Distribution Center UMKM Kota Depok'),
                'address' => Setting::get('site.address', 'Depok, Jawa Barat'),
                'phone' => Setting::get('site.phone', '-'),
                'email' => Setting::get('site.email', '-'),
                'qris_merchant_name' => Setting::get('payment.qris_merchant_name', 'CIBER Kota Depok'),
                'qris_image_url' => ($qris = Setting::get('payment.qris_image'))
                    ? Storage::disk('public')->url($qris)
                    : null,
                'invoice_ttl_hours' => (int) config('payment.invoice_ttl_hours', 24),
            ],
        ];
    }
}
