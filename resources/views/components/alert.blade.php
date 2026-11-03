{{--
    Flash messages float in as toasts (top-right, auto-dismiss with progress
    bar); validation errors stay inline so they sit next to the form.
--}}

@if (session('success') || session('warning') || session('error'))
    <div class="pointer-events-none fixed top-20 right-4 z-[60] flex w-full max-w-sm flex-col gap-3">
        @foreach (['success' => 'check-badge', 'warning' => 'exclamation-triangle', 'error' => 'x-circle'] as $type => $flashIcon)
            @if (session($type))
                @php
                    $toastClasses = match ($type) {
                        'success' => 'border-sky-200 bg-white/95 text-sky-900 dark:border-sky-900 dark:bg-zinc-900/95 dark:text-sky-100',
                        'warning' => 'border-amber-200 bg-white/95 text-amber-900 dark:border-amber-900 dark:bg-zinc-900/95 dark:text-amber-100',
                        'error' => 'border-red-200 bg-white/95 text-red-900 dark:border-red-900 dark:bg-zinc-900/95 dark:text-red-100',
                    };
                    $iconWrap = match ($type) {
                        'success' => 'from-sky-400 to-blue-500 shadow-sky-500/40',
                        'warning' => 'from-amber-400 to-orange-500 shadow-amber-500/40',
                        'error' => 'from-red-400 to-rose-500 shadow-red-500/40',
                    };
                    $barColor = match ($type) {
                        'success' => 'bg-sky-400',
                        'warning' => 'bg-amber-400',
                        'error' => 'bg-red-400',
                    };
                @endphp
                <div
                    x-data="{ show: false, progress: 100 }"
                    x-init="
                        $nextTick(() => show = true);
                        const started = Date.now();
                        const timer = setInterval(() => {
                            progress = Math.max(0, 100 - ((Date.now() - started) / 6000) * 100);
                            if (progress === 0) { clearInterval(timer); show = false; }
                        }, 50);
                    "
                    x-show="show"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 translate-x-8 scale-95"
                    x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-end="opacity-0 translate-x-8"
                    class="pointer-events-auto relative overflow-hidden rounded-2xl border shadow-xl backdrop-blur-md {{ $toastClasses }}"
                >
                    <div class="flex items-start gap-3 p-4">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br text-white shadow-lg {{ $iconWrap }}">
                            <x-icon :name="$flashIcon" class="h-5 w-5" />
                        </span>
                        <p class="flex-1 pt-1 text-sm font-medium">{{ session($type) }}</p>
                        <button type="button" @click="show = false" class="shrink-0 rounded-lg p-1 opacity-50 transition hover:bg-black/5 hover:opacity-100">
                            <x-icon name="x-mark" class="h-4 w-4" />
                        </button>
                    </div>
                    <div class="absolute bottom-0 left-0 h-0.5 transition-all duration-100 {{ $barColor }}" :style="`width: ${progress}%`"></div>
                </div>
            @endif
        @endforeach
    </div>
@endif

@if ($errors->any())
    <div x-data="{ show: true }" x-show="show" class="animate-fade-in-up mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-800 shadow-sm dark:border-red-900 dark:bg-red-950/80 dark:text-red-200">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-red-400 to-rose-500 text-white shadow-lg shadow-red-500/30">
            <x-icon name="x-circle" class="h-5 w-5" />
        </span>
        <div class="flex-1 pt-0.5">
            <p class="font-semibold">Periksa kembali isian Anda:</p>
            <ul class="mt-1 list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" @click="show = false" class="shrink-0 rounded-lg p-1 opacity-50 transition hover:bg-black/5 hover:opacity-100">
            <x-icon name="x-mark" class="h-4 w-4" />
        </button>
    </div>
@endif
