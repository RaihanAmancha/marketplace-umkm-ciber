import { Link, useForm } from '@inertiajs/react';
import { FormField } from '@/components/FormField';
import { AuthLayout } from '@/layouts/AuthLayout';
import { route } from '@/lib/utils';

export default function Login({ title = 'Masuk' }) {
    const { data, setData, post, processing, errors } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('login.store'));
    };

    return (
        <AuthLayout title={title}>
            <h1 className="font-display text-2xl tracking-[-0.015em] text-foreground sm:text-3xl">
                Selamat datang kembali
            </h1>
            <p className="mt-1 text-sm text-muted-foreground">
                Masuk untuk melanjutkan ke akun CIBER Anda.
            </p>

            <form onSubmit={handleSubmit} className="mt-6 flex flex-col gap-4">
                <FormField
                    label="Alamat Email"
                    name="email"
                    type="email"
                    required
                    autoFocus
                    autoComplete="email"
                    placeholder="nama@email.com"
                    value={data.email}
                    onChange={(e) => setData('email', e.target.value)}
                    error={errors.email}
                />

                <FormField
                    label="Kata Sandi"
                    name="password"
                    type="password"
                    required
                    autoComplete="current-password"
                    placeholder="••••••••"
                    value={data.password}
                    onChange={(e) => setData('password', e.target.value)}
                    error={errors.password}
                />

                <div className="flex items-center justify-between gap-2">
                    <label className="flex cursor-pointer items-center gap-2 text-sm text-muted-foreground">
                        <input
                            type="checkbox"
                            name="remember"
                            checked={data.remember}
                            onChange={(e) => setData('remember', e.target.checked)}
                            className="size-4 rounded border-input text-primary focus:ring-ring"
                        />
                        Ingat saya
                    </label>
                    <Link
                        href={route('password.request')}
                        className="text-sm font-medium text-primary hover:underline"
                    >
                        Lupa kata sandi?
                    </Link>
                </div>

                <button type="submit" disabled={processing} className="btn-primary w-full">
                    Masuk
                </button>
            </form>

            <div className="mt-6 border-t border-border pt-5 text-center text-sm text-muted-foreground">
                Belum punya akun?{' '}
                <Link href={route('register')} className="font-semibold text-primary hover:underline">
                    Daftar sebagai pelanggan
                </Link>{' '}
                atau{' '}
                <Link
                    href={route('register.umkm')}
                    className="font-semibold text-primary hover:underline"
                >
                    daftar sebagai UMKM
                </Link>
            </div>
        </AuthLayout>
    );
}
