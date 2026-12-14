import { Paperclip, Plus, Trash2 } from 'lucide-react';
import { FormField } from '@/components/FormField';

export function ProductForm({
    data,
    setData,
    errors,
    categories = [],
    units = [],
    documentTypes = [],
    product = null,
    onSetPrimaryImage = null,
    onDeleteImage = null,
    onDeleteDocument = null,
}) {
    const isEdit = Boolean(product);
    const imageArrayErrors = Object.entries(errors)
        .filter(([key]) => key === 'images' || key.startsWith('images.'))
        .map(([, message]) => (Array.isArray(message) ? message[0] : message));

    const handleDocTypeChange = (index, value) => {
        const next = data.documents.map((doc, idx) => (idx === index ? { ...doc, type: value } : doc));
        setData('documents', next);
    };

    const handleDocFileChange = (index, file) => {
        const next = data.documents.map((doc, idx) => (idx === index ? { ...doc, file } : doc));
        setData('documents', next);
    };

    const addDocumentRow = () => {
        if (data.documents.length >= 5) {
            return;
        }
        setData('documents', [...data.documents, { type: '', file: null }]);
    };

    return (
        <div className="flex flex-col gap-6">
            <div className="grid gap-4 sm:grid-cols-2">
                <div className="sm:col-span-2">
                    <FormField
                        label="Nama Produk"
                        name="name"
                        required
                        placeholder="Contoh: Keripik Singkong Balado"
                        value={data.name}
                        onChange={(e) => setData('name', e.target.value)}
                        error={errors.name}
                    />
                </div>

                <FormField label="Kategori" name="category_id" required error={errors.category_id}>
                    <select
                        id="category_id"
                        name="category_id"
                        required
                        value={data.category_id}
                        onChange={(e) => setData('category_id', e.target.value)}
                        className="form-input"
                    >
                        <option value="">Pilih kategori</option>
                        {categories.map((category) => (
                            <option key={category.id} value={category.id}>
                                {category.name}
                            </option>
                        ))}
                    </select>
                </FormField>

                <FormField label="Satuan" name="unit" required error={errors.unit}>
                    <select
                        id="unit"
                        name="unit"
                        required
                        value={data.unit}
                        onChange={(e) => setData('unit', e.target.value)}
                        className="form-input"
                    >
                        {units.map((unit) => (
                            <option key={unit} value={unit}>
                                {unit}
                            </option>
                        ))}
                    </select>
                </FormField>

                <div className="sm:col-span-2">
                    <FormField
                        label="Deskripsi"
                        name="description"
                        multiline
                        rows={5}
                        required
                        placeholder="Jelaskan detail produk, bahan, keunggulan, dan cara penyimpanan."
                        value={data.description}
                        onChange={(e) => setData('description', e.target.value)}
                        error={errors.description}
                    />
                </div>

                <FormField
                    label="Harga (Rp)"
                    name="price"
                    type="number"
                    min="100"
                    step="50"
                    required
                    placeholder="15000"
                    value={data.price}
                    onChange={(e) => setData('price', e.target.value)}
                    error={errors.price}
                />

                <FormField
                    label="Harga Coret (Rp)"
                    name="compare_at_price"
                    type="number"
                    min="100"
                    step="50"
                    hint="Opsional — harga sebelum diskon."
                    value={data.compare_at_price}
                    onChange={(e) => setData('compare_at_price', e.target.value)}
                    error={errors.compare_at_price}
                />

                <FormField
                    label="Berat (gram)"
                    name="weight"
                    type="number"
                    min="1"
                    required
                    placeholder="500"
                    value={data.weight}
                    onChange={(e) => setData('weight', e.target.value)}
                    error={errors.weight}
                />
            </div>

            <div className="flex flex-col gap-2 border-t border-border pt-6">
                <div>
                    <label htmlFor="images" className="form-label !mb-1">
                        Gambar Produk {!isEdit && <span className="text-destructive">*</span>}
                    </label>
                    <p className="text-xs text-muted-foreground">
                        JPG/PNG/WEBP maks 2MB per gambar, maksimal 6 gambar. Gambar pertama menjadi gambar
                        utama.
                    </p>
                </div>
                <input
                    id="images"
                    name="images"
                    type="file"
                    multiple
                    accept=".jpg,.jpeg,.png,.webp"
                    required={!isEdit}
                    onChange={(e) => setData('images', Array.from(e.target.files ?? []))}
                    className="form-input"
                />
                {imageArrayErrors.map((message, idx) => (
                    <p key={idx} className="form-error">
                        {message}
                    </p>
                ))}

                {isEdit && product.images.length > 0 && (
                    <div className="mt-1 grid grid-cols-3 gap-3 sm:grid-cols-6">
                        {product.images.map((image) => (
                            <div
                                key={image.id}
                                className="group relative aspect-square overflow-hidden rounded-lg border border-border bg-muted"
                            >
                                <img src={image.url} alt="Gambar produk" className="size-full object-cover" />
                                {image.is_primary && (
                                    <span className="absolute top-1.5 left-1.5 rounded-md bg-primary px-1.5 py-0.5 text-[10px] font-bold text-primary-foreground">
                                        Utama
                                    </span>
                                )}
                                <div className="absolute inset-x-0 bottom-0 flex justify-center gap-1 bg-slate-950/70 p-1.5 opacity-0 transition-opacity duration-150 group-focus-within:opacity-100 group-hover:opacity-100">
                                    {!image.is_primary && onSetPrimaryImage && (
                                        <button
                                            type="button"
                                            onClick={() => onSetPrimaryImage(image.id)}
                                            className="cursor-pointer rounded bg-card px-1.5 py-0.5 text-[10px] font-semibold text-foreground"
                                        >
                                            Jadikan Utama
                                        </button>
                                    )}
                                    {onDeleteImage && (
                                        <button
                                            type="button"
                                            onClick={() => onDeleteImage(image)}
                                            className="cursor-pointer rounded bg-destructive px-1.5 py-0.5 text-[10px] font-semibold text-destructive-foreground"
                                        >
                                            Hapus
                                        </button>
                                    )}
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>

            <div className="flex flex-col gap-2.5 border-t border-border pt-6">
                <div>
                    <p className="form-label !mb-0.5">Dokumen Produk</p>
                    <p className="text-xs text-muted-foreground">
                        Opsional — sertifikat halal, PIRT, BPOM, dll. PDF/JPG/PNG maks 4MB.
                    </p>
                </div>

                <div className="flex flex-col gap-2">
                    {data.documents.map((doc, index) => {
                        const typeErr = errors[`documents.${index}.type`];
                        const fileErr = errors[`documents.${index}.file`];

                        return (
                            <div key={index} className="flex flex-col gap-1">
                                <div className="grid gap-2 sm:grid-cols-2">
                                    <select
                                        value={doc.type}
                                        onChange={(e) => handleDocTypeChange(index, e.target.value)}
                                        className="form-input"
                                        aria-label={`Jenis dokumen ${index + 1}`}
                                    >
                                        <option value="">Pilih jenis dokumen</option>
                                        {documentTypes.map((type) => (
                                            <option key={type.value} value={type.value}>
                                                {type.label}
                                            </option>
                                        ))}
                                    </select>
                                    <input
                                        type="file"
                                        accept=".pdf,.jpg,.jpeg,.png"
                                        onChange={(e) => handleDocFileChange(index, e.target.files?.[0] ?? null)}
                                        className="form-input"
                                        aria-label={`Berkas dokumen ${index + 1}`}
                                    />
                                </div>
                                {typeErr && <p className="form-error">{typeErr}</p>}
                                {fileErr && <p className="form-error">{fileErr}</p>}
                            </div>
                        );
                    })}
                </div>

                {errors.documents && <p className="form-error">{errors.documents}</p>}

                {data.documents.length < 5 && (
                    <div>
                        <button
                            type="button"
                            onClick={addDocumentRow}
                            className="btn-secondary !px-3 !py-1.5 text-xs"
                        >
                            <Plus className="size-3.5" aria-hidden="true" />
                            Tambah baris dokumen
                        </button>
                    </div>
                )}

                {isEdit && product.documents.length > 0 && (
                    <ul className="flex flex-col gap-2">
                        {product.documents.map((doc) => (
                            <li
                                key={doc.id}
                                className="flex items-center gap-3 rounded-lg border border-border px-3.5 py-2.5 text-sm"
                            >
                                <Paperclip className="size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                                <a
                                    href={doc.file_url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="min-w-0 flex-1 truncate text-foreground/90 hover:text-primary"
                                >
                                    {doc.type_label} — {doc.name}
                                </a>
                                {onDeleteDocument && (
                                    <button
                                        type="button"
                                        onClick={() => onDeleteDocument(doc)}
                                        className="cursor-pointer text-destructive hover:text-destructive/80"
                                        aria-label={`Hapus dokumen ${doc.name}`}
                                    >
                                        <Trash2 className="size-4" aria-hidden="true" />
                                    </button>
                                )}
                            </li>
                        ))}
                    </ul>
                )}
            </div>
        </div>
    );
}
