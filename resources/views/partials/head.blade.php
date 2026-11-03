<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="{{ \App\Models\Setting::get('site.tagline', 'Marketplace & Distribution Center UMKM Kota Depok') }}">
<meta name="theme-color" content="#0284c7">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="CIBER DC">

<title>{{ isset($title) && $title !== '' ? $title.' — '.config('app.name') : config('app.name') }}</title>

<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<link rel="icon" type="image/svg+xml" href="{{ asset('icons/icon.svg') }}">
<link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">

<script>
    // Apply the persisted theme before CSS paints to avoid a flash.
    if (localStorage.getItem('theme') === 'dark'
        || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    }
</script>

@vite(['resources/css/app.css', 'resources/js/app.js'])
