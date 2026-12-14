import { Link, useForm } from '@inertiajs/react';
import { FormField } from '@/components/FormField';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function UsersCreate({ roles = [] }) {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        phone: '',
        role_id: '',
        password: '',
        password_confirmation: '',
        is_active: true,
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('admin.users.store'));
    };

    return (
        <AppLayout title="Tambah Pengguna">
            <div className="mx-auto max-w-2xl">
                <PageHeader
                    title="Tambah Pengguna"
                    subtitle="Buat akun untuk staf operasional atau pengguna baru."
                    backHref={route('admin.users.index')}
                    backLabel="Kembali ke daftar pengguna"
                />

                <div className="card p-6 sm:p-8">
                    <form onSubmit={handleSubmit} className="grid gap-4 sm:grid-cols-2">
                        <FormField
                            label="Nama Lengkap"
                            name="name"
                            required
                            value={data.name}
                            onChange={(e) => setData('name', e.target.value)}
                            error={errors.name}
                        />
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
                            label="Nomor Telepon"
                            name="phone"
                            type="tel"
                            value={data.phone}
                            onChange={(e) => setData('phone', e.target.value)}
                            error={errors.phone}
                        />
                        <FormField label="Peran" name="role_id" required error={errors.role_id}>
                            <select
                                id="role_id"
                                name="role_id"
                                required
                                value={data.role_id}
                                onChange={(e) => setData('role_id', e.target.value)}
                                className="form-input"
                            >
                                <option value="">Pilih peran</option>
                                {roles.map((role) => (
                                    <option key={role.id} value={role.id}>
                                        {role.name}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                        <FormField
                            label="Kata Sandi"
                            name="password"
                            type="password"
                            required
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
                            value={data.password_confirmation}
                            onChange={(e) => setData('password_confirmation', e.target.value)}
                            error={errors.password_confirmation}
                        />

                        <label className="flex cursor-pointer items-center gap-2.5 text-sm text-foreground/90 sm:col-span-2">
                            <input
                                type="checkbox"
                                name="is_active"
                                checked={data.is_active}
                                onChange={(e) => setData('is_active', e.target.checked)}
                                className="size-4 rounded border-input text-primary focus:ring-ring"
                            />
                            Akun aktif
                        </label>

                        <div className="flex justify-end gap-2.5 border-t border-border pt-4 sm:col-span-2">
                            <Link href={route('admin.users.index')} className="btn-secondary">
                                Batal
                            </Link>
                            <button type="submit" disabled={processing} className="btn-primary">
                                Simpan Pengguna
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    );
}
