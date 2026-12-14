<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class RegisterController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function create(): Response
    {
        return Inertia::render('Auth/Register', [
            'title' => 'Daftar Pelanggan',
        ]);
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = $this->authService->registerCustomer($request->validated());

        Auth::guard('web')->login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Selamat datang di '.config('app.name').'!');
    }
}
