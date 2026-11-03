<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UmkmRegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UmkmRegisterController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function create(): View
    {
        return view('auth.register-umkm');
    }

    public function store(UmkmRegisterRequest $request): RedirectResponse
    {
        $user = $this->authService->registerUmkm($request->validated());

        Auth::guard('web')->login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('umkm.profile.show')
            ->with('success', 'Pendaftaran UMKM berhasil. Lengkapi dokumen legalitas dan tunggu persetujuan admin.');
    }
}
