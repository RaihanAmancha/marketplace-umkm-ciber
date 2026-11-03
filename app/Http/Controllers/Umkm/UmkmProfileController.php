<?php

declare(strict_types=1);

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Http\Requests\Umkm\UpdateUmkmProfileRequest;
use App\Services\UmkmService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmkmProfileController extends Controller
{
    public function __construct(private readonly UmkmService $umkmService) {}

    public function show(Request $request): View
    {
        $profile = $request->user()->umkmProfile()->with(['documents.verifier'])->firstOrFail();

        return view('umkm.profile.show', ['profile' => $profile]);
    }

    public function edit(Request $request): View
    {
        $profile = $request->user()->umkmProfile;

        abort_if($profile === null, 404);

        $this->authorize('update', $profile);

        return view('umkm.profile.edit', ['profile' => $profile]);
    }

    public function update(UpdateUmkmProfileRequest $request): RedirectResponse
    {
        $this->umkmService->updateProfile(
            profile: $request->user()->umkmProfile,
            data: $request->safe()->except('logo'),
            logo: $request->file('logo'),
        );

        return redirect()
            ->route('umkm.profile.show')
            ->with('success', 'Profil usaha berhasil diperbarui.');
    }
}
