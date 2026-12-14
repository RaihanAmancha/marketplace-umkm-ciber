import { Link, useForm } from '@inertiajs/react';
import { FormField } from '@/components/FormField';
import { AuthLayout } from '@/layouts/AuthLayout';
import { route } from '@/lib/utils';

export default function Register({ title = 'Daftar Pelanggan' }) {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        phone: '',
        password: '',
        password_confirmation: '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('register.store'));
    };

    return (
        <AuthLayout title={title}>
            <h1 className="font-display text-2xl tracking-[-0.015em] text-foreground sm:text-3xl">
                Buat akun pelanggan
            </h1>
            <p className="mt-1 text-sm text-muted-foreground">
                Belanja produk UMKM Kota Depok terverifikasi dengan mudah.
            </p>

            <form onSubmit={handleSubmit} className="mt-6 flex flex-col gap-4">
                <FormField
                    label="Nama Lengkap"
                    name="name"
                    required
                    autoFocus
                    autoComplete="name"
                    placeholder="Nama lengkap Anda"
                    value={data.name}
                    onChange={(e) => setData('name', e.target.value)}
                    error={errors.name}
                />

                <FormField
                    label="Alamat Email"
                    name="email"
                    type="email"
                    required
                    autoComplete="email"
                    placeholder="nama@email.com"
                    value={data.email}
                    onChange={(e) => setData('email', e.target.value)}
                    error={errors.email}
                />

                <FormField
                    label="Nomor Telepon"
                    name="phone"
                    type="tel"
                    autoComplete="tel"
                    placeholder="08xxxxxxxxxx"
                    value={data.phone}
                    onChange={(e) => setData('phone', e.target.value)}
                    error={errors.phone}
                />

                <FormField
                    label="Kata Sandi"
                    name="password"
                    type="password"
                    required
                    autoComplete="new-password"
                    hint="Minimal 8 karakter, kombinasi huruf dan angka."
                    value={data.password}
                    onChange={(e) => setData('password', e.target.value)}
                    error={errors.password}
                />

                <FormField
                    label="Ulangi Kata Sandi"
                    name="password_confirmation"
                    type="password"
                    required
                    autoComplete="new-password"
                    value={data.password_confirmation}
                    onChange={(e) => setData('password_confirmation', e.target.value)}
                    error={errors.password_confirmation}
                />

                <button type="submit" disabled={processing} className="btn-primary w-full">
                    Daftar Sekarang
                </button>
            </form>

            <div className="mt-6 flex flex-col gap-1.5 border-t border-border pt-5 text-center text-sm text-muted-foreground">
                <p>
                    Punya usaha UMKM?{' '}
                    <Link
                        href={route('register.umkm')}
                        className="font-semibold text-primary hover:underline"
                    >
                        Daftar sebagai anggota UMKM
                    </Link>
                </p>
                <p>
                    Sudah punya akun?{' '}
                    <Link href={route('login')} className="font-semibold text-primary hover:underline">
                        Masuk
                    </Link>
                </p>
            </div>
        </AuthLayout>
    );
}
