import { Link, useForm } from '@inertiajs/react';
import { FormField } from '@/components/FormField';
import { AuthLayout } from '@/layouts/AuthLayout';
import { route } from '@/lib/utils';

export default function ForgotPassword({ title = 'Lupa Kata Sandi' }) {
    const { data, setData, post, processing, errors } = useForm({
        email: '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('password.email'));
    };

    return (
        <AuthLayout title={title}>
            <h1 className="font-display text-2xl tracking-[-0.015em] text-foreground sm:text-3xl">
                Lupa kata sandi?
            </h1>
            <p className="mt-1 text-sm text-muted-foreground">
                Masukkan alamat email Anda dan kami akan mengirim tautan untuk mengatur ulang kata sandi.
            </p>

            <form onSubmit={handleSubmit} className="mt-6 flex flex-col gap-4">
                <FormField
                    label="Alamat Email"
                    name="email"
                    type="email"
                    required
                    autoFocus
                    placeholder="nama@email.com"
                    value={data.email}
                    onChange={(e) => setData('email', e.target.value)}
                    error={errors.email}
                />

                <button type="submit" disabled={processing} className="btn-primary w-full">
                    Kirim Tautan Reset
                </button>
            </form>

            <div className="mt-6 border-t border-border pt-5 text-center text-sm text-muted-foreground">
                <Link href={route('login')} className="font-semibold text-primary hover:underline">
                    Kembali ke halaman masuk
                </Link>
            </div>
        </AuthLayout>
    );
}
