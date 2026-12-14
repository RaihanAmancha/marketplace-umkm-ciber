import { clsx } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...inputs) {
    return twMerge(clsx(inputs));
}

export function rupiah(amount) {
    const num = Math.round(Number(amount ?? 0));

    return 'Rp' + num.toLocaleString('id-ID');
}

export function route(name, params, absolute) {
    return window.route(name, params, absolute);
}
