<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' · ' : '' }}Clinic Finder Pakistan</title>
    <meta name="description" content="Find hospitals and clinics in Islamabad, Rawalpindi, Lahore, Karachi and Peshawar by name, department or distance.">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="bg-red-600 text-white text-sm">
        <div class="mx-auto max-w-6xl px-4 py-2 flex flex-wrap items-center gap-x-4 gap-y-1">
            <strong>Emergency?</strong>
            <span>Call <a href="tel:1122" class="font-bold underline">1122</a> (Rescue) or <a href="tel:115" class="font-bold underline">115</a> (Edhi) — don't wait to search.</span>
        </div>
    </div>
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-slate-900">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-teal-600 text-white text-xl leading-none">+</span>
                <span>Clinic Finder <span class="font-normal text-slate-500">Pakistan</span></span>
            </a>
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('api.docs') }}" class="text-slate-600 hover:text-teal-700">API</a>
                @auth
                    <a href="{{ route('admin.facilities.index') }}" class="text-slate-600 hover:text-teal-700">Admin</a>
                    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="text-slate-600 hover:text-teal-700">Log out</button></form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-slate-700 hover:border-teal-600 hover:text-teal-700">Admin</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-800">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-6 text-xs text-slate-500 flex flex-wrap justify-between gap-2">
            <span>Hospital and clinic data © <a href="https://www.openstreetmap.org/copyright" class="underline">OpenStreetMap contributors</a> (ODbL). Details can be out of date — call before you go.</span>
            <span>Built with Laravel by <a href="https://portfolio-lilac-ten-70.vercel.app" class="underline">Zohaib Mustafa</a> · <a href="https://github.com/zohaib298/clinic-finder" class="underline">Source</a></span>
        </div>
    </footer>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @stack('scripts')
</body>
</html>
