<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->setLocale('id');
    }

    public function test_forgot_password_page_renders(): void
    {
        $this->get(route('password.request'))->assertOk();
    }

    public function test_reset_link_is_emailed_in_indonesian(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'anggota@contoh.test']);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
            $mail = $notification->toMail($user);
            $html = (string) $mail->render();

            return $mail->subject === 'Atur Ulang Kata Sandi'
                && $mail->actionText === 'Atur Ulang Kata Sandi'
                && str_contains($mail->actionUrl, '/reset-password/')
                && str_contains($mail->actionUrl, urlencode($user->email))
                && str_contains($html, 'Halo!')
                && str_contains($html, 'Tautan ini hanya berlaku selama 60 menit.')
                && str_contains($html, 'Salam,')
                && ! str_contains($html, 'Regards');
        });
    }

    public function test_unknown_email_gets_indonesian_error(): void
    {
        Notification::fake();

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'tidak-ada@contoh.test'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors(['email' => 'Kami tidak menemukan akun dengan alamat email tersebut.']);

        Notification::assertNothingSent();
    }

    public function test_user_can_reset_password_with_valid_token(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'KataSandiBaru123',
            'password_confirmation' => 'KataSandiBaru123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('KataSandiBaru123', $user->fresh()->password));
    }

    public function test_invalid_token_gets_indonesian_error(): void
    {
        $user = User::factory()->create();

        $this->from(route('password.reset', ['token' => 'salah']))
            ->post(route('password.update'), [
                'token' => 'token-salah',
                'email' => $user->email,
                'password' => 'KataSandiBaru123',
                'password_confirmation' => 'KataSandiBaru123',
            ])->assertSessionHasErrors(['email' => 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}
