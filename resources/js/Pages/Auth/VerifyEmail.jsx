import { router, usePage } from '@inertiajs/react';
import { AuthLayout } from '@/layouts/AuthLayout';
import { route } from '@/lib/utils';

export default function VerifyEmail({ title = 'Verifikasi Email' }) {
    const { auth } = usePage().props;

    return (
        <AuthLayout title={title}>
            <h1 className="font-display text-2xl tracking-[-0.015em] text-foreground sm:text-3xl">
                Verifikasi email Anda
            </h1>
            <p className="mt-1 text-sm text-muted-foreground">
                Kami telah mengirim tautan verifikasi ke{' '}
                <span className="font-semibold text-foreground">{auth?.user?.email}</span>. Klik
                tautan tersebut untuk memverifikasi akun Anda.
            </p>

            <button
                type="button"
                onClick={() => router.post(route('verification.send'))}
                className="btn-primary mt-6 w-full"
            >
                Kirim Ulang Email Verifikasi
            </button>

            <button
                type="button"
                onClick={() => router.post(route('logout'))}
                className="btn-secondary mt-3 w-full"
            >
                Keluar
            </button>
        </AuthLayout>
    );
}
