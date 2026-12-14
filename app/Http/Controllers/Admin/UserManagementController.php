<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserManagementController extends Controller
{
    public function __construct(private readonly UserRepositoryInterface $users) {}

    public function index(Request $request): Response
    {
        $search = $request->string('q')->toString();
        $role = UserRole::tryFrom($request->string('role')->toString());
        $authId = $request->user()->id;

        $users = $this->users->paginateByFilters(
            search: $search ?: null,
            role: $role,
        )->through(fn (User $user): array => [
            'id' => $user->id,
            'uuid' => $user->uuid,
            'name' => $user->name,
            'email' => $user->email,
            'role_name' => $user->role->name ?? '-',
            'last_login_ago' => $user->last_login_at?->diffForHumans() ?? 'Belum pernah',
            'is_active' => (bool) $user->is_active,
            'is_self' => $user->id === $authId,
            'edit_url' => route('admin.users.edit', $user),
            'toggle_active_url' => route('admin.users.toggle-active', $user),
            'destroy_url' => route('admin.users.destroy', $user),
        ]);

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'roles' => collect(UserRole::cases())->map(fn (UserRole $r): array => [
                'value' => $r->value,
                'label' => $r->label(),
            ])->values()->all(),
            'filters' => [
                'q' => $search,
                'role' => $role?->value ?? '',
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Users/Create', [
            'roles' => Role::query()->orderBy('name')->get(['id', 'name'])
                ->map(fn (Role $role): array => [
                    'id' => $role->id,
                    'name' => $role->name,
                ])->values()->all(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['email_verified_at'] = now();

        User::query()->create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): Response
    {
        return Inertia::render('Admin/Users/Edit', [
            'user' => [
                'id' => $user->id,
                'uuid' => $user->uuid,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'role_id' => $user->role_id,
                'is_active' => (bool) $user->is_active,
            ],
            'roles' => Role::query()->orderBy('name')->get(['id', 'name'])
                ->map(fn (Role $role): array => [
                    'id' => $role->id,
                    'name' => $role->name,
                ])->values()->all(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = collect($request->validated())
            ->reject(fn ($value, string $key): bool => $key === 'password' && blank($value))
            ->all();

        $validated['is_active'] = $request->boolean('is_active', true);

        $user->fill($validated)->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->id === $request->user()->id, 422, 'Anda tidak dapat menghapus akun sendiri.');

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        abort_if($user->id === $request->user()->id, 422, 'Anda tidak dapat menonaktifkan akun sendiri.');

        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return back()->with('success', $user->is_active
            ? 'Akun '.$user->name.' diaktifkan.'
            : 'Akun '.$user->name.' dinonaktifkan.');
    }
}
