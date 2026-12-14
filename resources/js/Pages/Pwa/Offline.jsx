import { Head } from '@inertiajs/react';
import { AlertTriangle, RefreshCw } from 'lucide-react';

export default function Offline({ title = 'Offline' }) {
    return (
        <>
            <Head title={title} />
            <div className="flex min-h-screen flex-col items-center justify-center bg-[#F8FAFC] px-4 text-center text-slate-900 dark:bg-[#0B0F1A] dark:text-slate-100">
                <span className="flex size-14 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-400 shadow-[var(--shadow-xs)] dark:border-slate-800 dark:bg-slate-900 dark:text-slate-500">
                    <AlertTriangle className="size-7" aria-hidden="true" />
                </span>
                <h1 className="mt-5 text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                    Anda sedang offline
                </h1>
                <p className="mt-2 max-w-sm text-sm leading-relaxed text-slate-500 dark:text-slate-400">
                    Koneksi internet tidak tersedia. Beberapa halaman yang pernah dibuka masih dapat diakses dari cache.
                </p>
                <button type="button" onClick={() => window.location.reload()} className="btn-primary mt-6">
                    <RefreshCw className="size-4" aria-hidden="true" />
                    Coba Lagi
                </button>
            </div>
        </>
    );
}
