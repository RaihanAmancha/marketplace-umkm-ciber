import { Link, useForm } from '@inertiajs/react';
import { FormField } from '@/components/FormField';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function CategoriesEdit({ category, parents = [], icons = [] }) {
    const { data, setData, put, processing, errors } = useForm({
        name: category.name ?? '',
        parent_id: category.parent_id ?? '',
        description: category.description ?? '',
        icon: category.icon ?? 'squares-2x2',
        sort_order: category.sort_order ?? 0,
        is_active: Boolean(category.is_active),
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        put(route('admin.categories.update', category.slug));
    };

    return (
        <AppLayout title="Edit Kategori">
            <div className="mx-auto max-w-2xl">
                <PageHeader
                    title={`Edit Kategori: ${category.name}`}
                    subtitle="Perbarui nama, induk, ikon, atau urutan tampilan kategori."
                    backHref={route('admin.categories.index')}
                    backLabel="Kembali ke daftar kategori"
                />

                <div className="card p-6 sm:p-8">
                    <form onSubmit={handleSubmit} className="flex flex-col gap-6">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <FormField
                                label="Nama Kategori"
                                name="name"
                                required
                                placeholder="Contoh: Makanan & Minuman"
                                value={data.name}
                                onChange={(e) => setData('name', e.target.value)}
                                error={errors.name}
                            />

                            <FormField label="Kategori Induk" name="parent_id" error={errors.parent_id}>
                                <select
                                    id="parent_id"
                                    name="parent_id"
                                    value={data.parent_id}
                                    onChange={(e) => setData('parent_id', e.target.value)}
                                    className="form-input"
                                >
                                    <option value="">— Tanpa induk —</option>
                                    {parents.map((parent) => (
                                        <option key={parent.id} value={parent.id}>
                                            {parent.name}
                                        </option>
                                    ))}
                                </select>
                            </FormField>

                            <div className="sm:col-span-2">
                                <FormField
                                    label="Deskripsi"
                                    name="description"
                                    placeholder="Deskripsi singkat kategori"
                                    value={data.description}
                                    onChange={(e) => setData('description', e.target.value)}
                                    error={errors.description}
                                />
                            </div>

                            <FormField label="Ikon" name="icon" error={errors.icon}>
                                <select
                                    id="icon"
                                    name="icon"
                                    value={data.icon}
                                    onChange={(e) => setData('icon', e.target.value)}
                                    className="form-input"
                                >
                                    {icons.map((icon) => (
                                        <option key={icon} value={icon}>
                                            {icon}
                                        </option>
                                    ))}
                                </select>
                            </FormField>

                            <FormField
                                label="Urutan"
                                name="sort_order"
                                type="number"
                                min={0}
                                value={data.sort_order}
                                onChange={(e) => setData('sort_order', e.target.value)}
                                error={errors.sort_order}
                            />

                            <label className="flex cursor-pointer items-center gap-2.5 text-sm text-foreground/90 sm:col-span-2">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    checked={data.is_active}
                                    onChange={(e) => setData('is_active', e.target.checked)}
                                    className="size-4 rounded border-input text-primary focus:ring-ring"
                                />
                                Kategori aktif (tampil di marketplace)
                            </label>
                        </div>

                        <div className="flex justify-end gap-2.5 border-t border-border pt-5">
                            <Link href={route('admin.categories.index')} className="btn-secondary">
                                Batal
                            </Link>
                            <button type="submit" disabled={processing} className="btn-primary">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    );
}
