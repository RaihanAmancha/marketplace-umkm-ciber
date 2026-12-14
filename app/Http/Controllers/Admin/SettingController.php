<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\FileStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function __construct(private readonly FileStorageService $files) {}

    public function edit(): Response
    {
        $settings = Setting::query()->get()->keyBy('key');
        $qrisPath = $settings['payment.qris_image']->value ?? null;

        return Inertia::render('Admin/Settings/Edit', [
            'settings' => [
                'site_name' => $settings['site.name']->value ?? 'CIBER Distribution Center',
                'site_tagline' => $settings['site.tagline']->value ?? '',
                'site_address' => $settings['site.address']->value ?? '',
                'site_phone' => $settings['site.phone']->value ?? '',
                'site_email' => $settings['site.email']->value ?? '',
                'qris_merchant_name' => $settings['payment.qris_merchant_name']->value ?? 'CIBER Kota Depok',
                'qris_image_url' => $qrisPath ? Storage::disk('public')->url($qrisPath) : null,
                'platform_fee_percent' => $settings['payment.platform_fee_percent']->value ?? '5',
                'invoice_ttl_hours' => $settings['payment.invoice_ttl_hours']->value ?? '24',
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'site_name' => ['required', 'string', 'max:255'],
                'site_tagline' => ['nullable', 'string', 'max:255'],
                'site_address' => ['nullable', 'string', 'max:500'],
                'site_phone' => ['nullable', 'string', 'max:30'],
                'site_email' => ['nullable', 'email', 'max:255'],
                'qris_merchant_name' => ['required', 'string', 'max:255'],
                'qris_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
                'platform_fee_percent' => ['required', 'numeric', 'min:0', 'max:100'],
                'invoice_ttl_hours' => ['required', 'integer', 'min:1', 'max:168'],
            ],
            [],
            [
                'site_name' => 'nama situs',
                'site_tagline' => 'tagline',
                'site_address' => 'alamat',
                'site_phone' => 'telepon',
                'site_email' => 'email',
                'qris_merchant_name' => 'nama merchant QRIS',
                'qris_image' => 'gambar QRIS',
                'platform_fee_percent' => 'persentase biaya platform',
                'invoice_ttl_hours' => 'masa berlaku invoice (jam)',
            ],
        );

        Setting::set('site.name', $validated['site_name'], 'site');
        Setting::set('site.tagline', $validated['site_tagline'] ?? null, 'site');
        Setting::set('site.address', $validated['site_address'] ?? null, 'site');
        Setting::set('site.phone', $validated['site_phone'] ?? null, 'site');
        Setting::set('site.email', $validated['site_email'] ?? null, 'site');
        Setting::set('payment.qris_merchant_name', $validated['qris_merchant_name'], 'payment');
        Setting::set('payment.platform_fee_percent', (string) $validated['platform_fee_percent'], 'payment', 'integer');
        Setting::set('payment.invoice_ttl_hours', (string) $validated['invoice_ttl_hours'], 'payment', 'integer');

        if ($request->hasFile('qris_image')) {
            $this->files->deletePublic(Setting::get('payment.qris_image'));
            Setting::set(
                'payment.qris_image',
                $this->files->storePublic($request->file('qris_image'), 'settings'),
                'payment',
            );
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
