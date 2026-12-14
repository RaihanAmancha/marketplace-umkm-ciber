import { useForm, usePage } from '@inertiajs/react';
import { FormField } from '@/components/FormField';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { ShopLayout } from '@/layouts/ShopLayout';
import { route } from '@/lib/utils';

export default function ProfileEdit({ title = 'Profil Saya' }) {
    const { auth } = usePage().props;
    const user = auth?.user;
    const Layout = user?.is_customer ? ShopLayout : AppLayout;

    const profileForm = useForm({
        _method: 'PATCH',
        name: user?.name ?? '',
        email: user?.email ?? '',
        phone: user?.phone ?? '',
        avatar: null,
    });

    const passwordForm = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const submitProfile = (event) => {
        event.preventDefault();
        profileForm.post(route('profile.update'), {
            forceFormData: true,
        });
    };

    const submitPassword = (event) => {
        event.preventDefault();
        passwordForm.patch(route('profile.password'), {
            onSuccess: () => passwordForm.reset(),
        });
    };

    return (
        <Layout title={title}>
            <div className="mx-auto flex max-w-2xl flex-col gap-6">
                <PageHeader
                    title="Profil Saya"
                    subtitle="Kelola informasi pribadi, foto profil, dan keamanan kata sandi akun Anda."
                    className="mb-0"
                />

                <section className="card flex flex-col gap-5 p-6">
                    <div className="flex flex-col gap-0.5">
                        <h2 className="text-base font-bold text-foreground">Informasi Akun</h2>
                        <p className="text-sm text-muted-foreground">
                            Perbarui data diri dan foto profil Anda.
                        </p>
                    </div>

                    <form onSubmit={submitProfile} className="flex flex-col gap-4">
                        <div className="flex items-center gap-4">
                            <span className="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-full bg-primary text-xl font-bold text-primary-foreground">
                                {user?.avatar_url ? (
                                    <img
                                        src={user.avatar_url}
                                        alt={user.name}
                                        className="size-full object-cover"
                                    />
                                ) : (
                                    user?.name?.slice(0, 1).toUpperCase()
                                )}
                            </span>
                            <div className="flex-1">
                                <FormField
                                    label="Foto Profil"
                                    name="avatar"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    hint="JPG, PNG, atau WEBP. Maks 2MB."
                                    error={profileForm.errors.avatar}
                                    onChange={(e) => profileForm.setData('avatar', e.target.files?.[0] ?? null)}
                                />
                            </div>
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="sm:col-span-2">
                                <FormField
                                    label="Nama Lengkap"
                                    name="name"
                                    required
                                    value={profileForm.data.name}
                                    onChange={(e) => profileForm.setData('name', e.target.value)}
                                    error={profileForm.errors.name}
                                />
                            </div>
                            <FormField
                                label="Alamat Email"
                                name="email"
                                type="email"
                                required
                                value={profileForm.data.email}
                                onChange={(e) => profileForm.setData('email', e.target.value)}
                                error={profileForm.errors.email}
                            />
                            <FormField
                                label="Nomor Telepon"
                                name="phone"
                                type="tel"
                                value={profileForm.data.phone}
                                onChange={(e) => profileForm.setData('phone', e.target.value)}
                                error={profileForm.errors.phone}
                            />
                        </div>

                        <div className="flex justify-end border-t border-border pt-4">
                            <button type="submit" disabled={profileForm.processing} className="btn-primary">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </section>

                <section className="card flex flex-col gap-5 p-6">
                    <div className="flex flex-col gap-0.5">
                        <h2 className="text-base font-bold text-foreground">Ubah Kata Sandi</h2>
                        <p className="text-sm text-muted-foreground">
                            Gunakan kata sandi yang kuat dan unik.
                        </p>
                    </div>

                    <form onSubmit={submitPassword} className="flex flex-col gap-4">
                        <FormField
                            label="Kata Sandi Saat Ini"
                            name="current_password"
                            type="password"
                            required
                            autoComplete="current-password"
                            value={passwordForm.data.current_password}
                            onChange={(e) => passwordForm.setData('current_password', e.target.value)}
                            error={passwordForm.errors.current_password}
                        />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <FormField
                                label="Kata Sandi Baru"
                                name="password"
                                type="password"
                                required
                                autoComplete="new-password"
                                hint="Minimal 8 karakter, kombinasi huruf dan angka."
                                value={passwordForm.data.password}
                                onChange={(e) => passwordForm.setData('password', e.target.value)}
                                error={passwordForm.errors.password}
                            />
                            <FormField
                                label="Ulangi Kata Sandi Baru"
                                name="password_confirmation"
                                type="password"
                                required
                                autoComplete="new-password"
                                value={passwordForm.data.password_confirmation}
                                onChange={(e) => passwordForm.setData('password_confirmation', e.target.value)}
                                error={passwordForm.errors.password_confirmation}
                            />
                        </div>

                        <div className="flex justify-end border-t border-border pt-4">
                            <button type="submit" disabled={passwordForm.processing} className="btn-primary">
                                Perbarui Kata Sandi
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </Layout>
    );
}
