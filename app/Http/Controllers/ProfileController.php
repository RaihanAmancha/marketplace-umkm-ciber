<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\FileStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function __construct(private readonly FileStorageService $files) {}

    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'title' => 'Profil Saya',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
                'phone' => ['nullable', 'string', 'max:30'],
                'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [],
            ['name' => 'nama', 'email' => 'alamat email', 'phone' => 'nomor telepon', 'avatar' => 'foto profil'],
        );

        if ($request->hasFile('avatar')) {
            $this->files->deletePublic($user->avatar_path);
            $validated['avatar_path'] = $this->files->storePublic($request->file('avatar'), 'avatars');
        }

        if ($user->email !== $validated['email']) {
            $validated['email_verified_at'] = null;
        }

        unset($validated['avatar']);

        $user->fill($validated)->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'current_password' => ['required', 'current_password'],
                'password' => ['required', 'confirmed', Password::defaults()],
            ],
            [],
            ['current_password' => 'kata sandi saat ini', 'password' => 'kata sandi baru'],
        );

        $request->user()->update(['password' => $validated['password']]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
