import { Link, useForm } from '@inertiajs/react';
import { FormField } from '@/components/FormField';
import { AuthLayout } from '@/layouts/AuthLayout';
import { route } from '@/lib/utils';

const BUSINESS_TYPES = ['Kuliner', 'Fashion', 'Kerajinan', 'Kesehatan', 'Agribisnis', 'Jasa', 'Lainnya'];

export default function RegisterUmkm({ title = 'Daftar UMKM' }) {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        phone: '',
        password: '',
        password_confirmation: '',
        business_name: '',
        business_type: '',
        description: '',
        address: '',
        city: 'Depok',
        province: 'Jawa Barat',
        postal_code: '',
        business_phone: '',
        business_email: '',
        nib_number: '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('register.umkm.store'));
    };

    return (
        <AuthLayout title={title} maxWidth="max-w-2xl">
            <h1 className="font-display text-2xl tracking-[-0.015em] text-foreground sm:text-3xl">
                Pendaftaran Anggota UMKM
            </h1>
            <p className="mt-1 text-sm text-muted-foreground">
                Daftarkan usaha Anda untuk menitipkan produk di Distribution Center CIBER Kota Depok. Pendaftaran akan
                diverifikasi oleh admin.
            </p>

            <form onSubmit={handleSubmit} className="mt-6 flex flex-col gap-7">
                <div>
                    <h2 className="mb-3 flex items-center gap-2 border-b border-border pb-2 text-xs font-semibold text-muted-foreground">
                        <span className="flex size-5 items-center justify-center rounded-full bg-accent text-[11px] font-bold text-primary tabular-nums">
                            1
                        </span>
                        Data Pemilik
                    </h2>
                    <div className="grid gap-4 sm:grid-cols-2">
                        <FormField
                            label="Nama Pemilik"
                            name="name"
                            required
                            autoFocus
                            placeholder="Nama lengkap"
                            value={data.name}
                            onChange={(e) => setData('name', e.target.value)}
                            error={errors.name}
                        />
                        <FormField
                            label="Alamat Email"
                            name="email"
                            type="email"
                            required
                            placeholder="nama@email.com"
                            value={data.email}
                            onChange={(e) => setData('email', e.target.value)}
                            error={errors.email}
                        />
                        <FormField
                            label="Nomor Telepon"
                            name="phone"
                            type="tel"
                            required
                            placeholder="08xxxxxxxxxx"
                            value={data.phone}
                            onChange={(e) => setData('phone', e.target.value)}
                            error={errors.phone}
                        />
                        <div className="hidden sm:block" />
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
                    </div>
                </div>

                <div>
                    <h2 className="mb-3 flex items-center gap-2 border-b border-border pb-2 text-xs font-semibold text-muted-foreground">
                        <span className="flex size-5 items-center justify-center rounded-full bg-accent text-[11px] font-bold text-primary tabular-nums">
                            2
                        </span>
                        Data Usaha
                    </h2>
                    <div className="grid gap-4 sm:grid-cols-2">
                        <FormField
                            label="Nama Usaha"
                            name="business_name"
                            required
                            placeholder="Contoh: Dapur Rahma"
                            value={data.business_name}
                            onChange={(e) => setData('business_name', e.target.value)}
                            error={errors.business_name}
                        />

                        <FormField
                            label="Jenis Usaha"
                            name="business_type"
                            required
                            error={errors.business_type}
                        >
                            <select
                                id="business_type"
                                name="business_type"
                                required
                                value={data.business_type}
                                onChange={(e) => setData('business_type', e.target.value)}
                                className="form-input"
                            >
                                <option value="">Pilih jenis usaha</option>
                                {BUSINESS_TYPES.map((type) => (
                                    <option key={type} value={type}>
                                        {type}
                                    </option>
                                ))}
                            </select>
                        </FormField>

                        <div className="sm:col-span-2">
                            <FormField
                                label="Deskripsi Usaha"
                                name="description"
                                multiline
                                rows={3}
                                placeholder="Ceritakan singkat tentang usaha Anda"
                                value={data.description}
                                onChange={(e) => setData('description', e.target.value)}
                                error={errors.description}
                            />
                        </div>

                        <div className="sm:col-span-2">
                            <FormField
                                label="Alamat Usaha"
                                name="address"
                                multiline
                                rows={2}
                                required
                                placeholder="Alamat lengkap usaha"
                                value={data.address}
                                onChange={(e) => setData('address', e.target.value)}
                                error={errors.address}
                            />
                        </div>

                        <FormField
                            label="Kota"
                            name="city"
                            required
                            value={data.city}
                            onChange={(e) => setData('city', e.target.value)}
                            error={errors.city}
                        />
                        <FormField
                            label="Provinsi"
                            name="province"
                            required
                            value={data.province}
                            onChange={(e) => setData('province', e.target.value)}
                            error={errors.province}
                        />
                        <FormField
                            label="Kode Pos"
                            name="postal_code"
                            placeholder="16xxx"
                            value={data.postal_code}
                            onChange={(e) => setData('postal_code', e.target.value)}
                            error={errors.postal_code}
                        />
                        <FormField
                            label="Telepon Usaha"
                            name="business_phone"
                            type="tel"
                            required
                            placeholder="08xxxxxxxxxx"
                            value={data.business_phone}
                            onChange={(e) => setData('business_phone', e.target.value)}
                            error={errors.business_phone}
                        />
                        <FormField
                            label="Email Usaha"
                            name="business_email"
                            type="email"
                            placeholder="Opsional"
                            value={data.business_email}
                            onChange={(e) => setData('business_email', e.target.value)}
                            error={errors.business_email}
                        />
                        <FormField
                            label="Nomor NIB"
                            name="nib_number"
                            placeholder="Nomor Induk Berusaha (opsional)"
                            hint="Dokumen legalitas dapat diunggah setelah pendaftaran."
                            value={data.nib_number}
                            onChange={(e) => setData('nib_number', e.target.value)}
                            error={errors.nib_number}
                        />
                    </div>
                </div>

                <button type="submit" disabled={processing} className="btn-primary w-full">
                    Daftarkan UMKM Saya
                </button>
            </form>

            <div className="mt-6 border-t border-border pt-5 text-center text-sm text-muted-foreground">
                Sudah punya akun?{' '}
                <Link href={route('login')} className="font-semibold text-primary hover:underline">
                    Masuk
                </Link>
            </div>
        </AuthLayout>
    );
}
