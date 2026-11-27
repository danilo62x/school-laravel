{{-- Shared <head> contents + window.SC bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Escola — Gestão & Secretaria</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine sc-school store + window.scHelpers
    // (mirrors school/react src/data/mock.ts seeding the zustand store).
    window.SC = @json(\App\Support\ScData::all());
    window.SC.user = @json(session('user'));
</script>
@stack('head')
