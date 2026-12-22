<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' | ' : '' }}Clinic Finder Pakistan</title>
    <meta name="description" content="Tell us what you need a hospital for and see the nearest ones in Islamabad, Rawalpindi, Lahore, Karachi and Peshawar.">
    <meta name="theme-color" content="#0b4ea2">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='6' fill='%230b4ea2'/%3E%3Cpath d='M10 7v18M22 7v18M10 16h12' stroke='%23fff' stroke-width='4.5'/%3E%3C/svg%3E">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:p-3">Skip to content</a>
    <div class="bg-alert text-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-5 gap-y-1 px-4 py-2 sm:px-6">
            <span class="font-bold">Emergency? Call first.</span>
            <a href="tel:1122" class="font-bold underline underline-offset-3">1122 Rescue</a>
            <a href="tel:115" class="font-bold underline underline-offset-3">115 Edhi</a>
        </div>
    </div>
    <header class="border-b border-line">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-lg font-extrabold">
                <span class="grid h-9 w-9 place-items-center rounded-md bg-sign text-2xl leading-none font-extrabold text-white" aria-hidden="true">H</span>
                <span>Clinic Finder<span class="hidden font-normal text-mute sm:inline"> Pakistan</span></span>
            </a>
            <nav class="flex items-center gap-5">
                <a href="{{ route('api.docs') }}" class="text-mute hover:text-sign">API</a>
                @auth
                    <a href="{{ route('admin.facilities.index') }}" class="text-mute hover:text-sign">Admin</a>
                    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="text-mute hover:text-sign">Log out</button></form>
                @else
                    <a href="{{ route('login') }}" class="text-mute hover:text-sign">Admin demo</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="main" class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8">
        @if (session('status'))
            <div role="status" class="mb-6 rounded-md bg-sign-pale px-4 py-3">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="mt-8 border-t border-line">
        <div class="mx-auto flex max-w-7xl flex-wrap justify-between gap-x-8 gap-y-2 px-4 py-6 text-sm text-mute sm:px-6">
            <p>Places come from <a href="https://www.openstreetmap.org/copyright" class="underline">OpenStreetMap contributors</a> (ODbL) and can be out of date. Call before you go.</p>
            <p>Built with Laravel by <a href="https://portfolio-lilac-ten-70.vercel.app" class="underline">Zohaib Mustafa</a>. <a href="https://github.com/zohaib298/clinic-finder" class="underline">Source code</a></p>
        </div>
    </footer>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @stack('scripts')
</body>
</html>
