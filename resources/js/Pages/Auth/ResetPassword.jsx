import { useForm } from '@inertiajs/react';
import { FormField } from '@/components/FormField';
import { AuthLayout } from '@/layouts/AuthLayout';
import { route } from '@/lib/utils';

export default function ResetPassword({ title = 'Reset Kata Sandi', token = '', email = '' }) {
    const { data, setData, post, processing, errors } = useForm({
        token,
        email: email ?? '',
        password: '',
        password_confirmation: '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('password.update'));
    };

    return (
        <AuthLayout title={title}>
            <h1 className="font-display text-2xl tracking-[-0.015em] text-foreground sm:text-3xl">
                Atur ulang kata sandi
            </h1>
            <p className="mt-1 text-sm text-muted-foreground">
                Buat kata sandi baru untuk akun Anda.
            </p>

            <form onSubmit={handleSubmit} className="mt-6 flex flex-col gap-4">
                <FormField
                    label="Alamat Email"
                    name="email"
                    type="email"
                    required
                    value={data.email}
                    onChange={(e) => setData('email', e.target.value)}
                    error={errors.email}
                />

                <FormField
                    label="Kata Sandi Baru"
                    name="password"
                    type="password"
                    required
                    autoFocus
                    hint="Minimal 8 karakter, kombinasi huruf dan angka."
                    value={data.password}
                    onChange={(e) => setData('password', e.target.value)}
                    error={errors.password}
                />

                <FormField
                    label="Ulangi Kata Sandi Baru"
                    name="password_confirmation"
                    type="password"
                    required
                    value={data.password_confirmation}
                    onChange={(e) => setData('password_confirmation', e.target.value)}
                    error={errors.password_confirmation}
                />

                <button type="submit" disabled={processing} className="btn-primary w-full">
                    Simpan Kata Sandi Baru
                </button>
            </form>
        </AuthLayout>
    );
}
