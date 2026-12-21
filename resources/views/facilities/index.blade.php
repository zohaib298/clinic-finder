@extends('layouts.app')

@section('content')
<section class="rounded-2xl bg-gradient-to-br from-teal-700 to-teal-900 p-6 md:p-8 text-white shadow-sm">
    <h1 class="text-2xl md:text-4xl font-bold tracking-tight">Find a hospital or clinic near you</h1>
    <p class="mt-2 text-teal-100 max-w-2xl">{{ number_format($total) }} hospitals and clinics across Islamabad, Rawalpindi, Lahore, Karachi and Peshawar. Search by name, area or what you need — “dil”, “aankh”, “bachon ka doctor”, “dental”.</p>

    <form method="GET" action="{{ route('home') }}" id="search" class="mt-6 grid gap-3 md:grid-cols-12">
        <input type="hidden" name="lat" value="{{ $filters['lat'] ?? '' }}">
        <input type="hidden" name="lng" value="{{ $filters['lng'] ?? '' }}">
        <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Name, area or need — e.g. dil, eye, F-8, children"
               class="md:col-span-5 rounded-xl border-0 px-4 py-3 text-slate-900 shadow-sm focus:ring-2 focus:ring-amber-300">
        <select name="city" class="md:col-span-2 rounded-xl border-0 px-3 py-3 text-slate-900">
            <option value="">All cities</option>
            @foreach ($cities as $c)<option @selected(($filters['city'] ?? '') === $c)>{{ $c }}</option>@endforeach
        </select>
        <select name="speciality" class="md:col-span-3 rounded-xl border-0 px-3 py-3 text-slate-900">
            <option value="">Any department</option>
            @foreach ($specialities as $k => $label)<option value="{{ $k }}" @selected(($filters['speciality'] ?? '') === $k)>{{ $label }}</option>@endforeach
        </select>
        <button class="md:col-span-2 rounded-xl bg-amber-400 px-4 py-3 font-semibold text-slate-900 hover:bg-amber-300">Search</button>
        <div class="md:col-span-12 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="emergency" value="1" @checked($filters['emergency'] ?? false) class="rounded"> 24/7 emergency only</label>
            <label class="flex items-center gap-2"><input type="radio" name="type" value="" @checked(empty($filters['type']))> All</label>
            <label class="flex items-center gap-2"><input type="radio" name="type" value="hospital" @checked(($filters['type'] ?? '') === 'hospital')> Hospitals</label>
            <label class="flex items-center gap-2"><input type="radio" name="type" value="clinic" @checked(($filters['type'] ?? '') === 'clinic')> Clinics</label>
            <button type="button" id="near-me" class="ml-auto inline-flex items-center gap-2 rounded-lg bg-white/15 px-3 py-1.5 hover:bg-white/25">
                📍 <span>{{ $near ? 'Sorted by distance from you' : 'Nearest to me' }}</span>
            </button>
        </div>
    </form>
</section>

@if ($detected)
    <p class="mt-4 text-sm text-slate-600">Showing places that match your words and departments for:
        @foreach ($detected as $d)<span class="ml-1 rounded-full bg-teal-50 px-2 py-0.5 text-teal-800 ring-1 ring-teal-200">{{ \App\Support\Specialities::label($d) }}</span>@endforeach
    </p>
@endif

<div class="mt-6 grid gap-6 lg:grid-cols-5">
    <div class="lg:col-span-3 space-y-3">
        <p class="text-sm text-slate-500">{{ number_format($facilities->total()) }} {{ Str::plural('result', $facilities->total()) }}</p>
        @forelse ($facilities as $f)
            <a href="{{ route('facilities.show', $f) }}" data-id="{{ $f->id }}"
               class="result block rounded-xl border border-slate-200 bg-white p-4 shadow-sm hover:border-teal-500 hover:shadow">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-slate-900">{{ $f->name }}</h2>
                        <p class="mt-0.5 text-sm text-slate-500">{{ ucfirst($f->type) }} · {{ $f->city }}@if($f->address) · {{ $f->address }}@endif</p>
                    </div>
                    @if ($near)<span class="shrink-0 rounded-lg bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">{{ $f->distanceKm(...$near) }} km</span>@endif
                </div>
                <div class="mt-2 flex flex-wrap gap-1.5 text-xs">
                    @if ($f->emergency)<span class="rounded-full bg-red-50 px-2 py-0.5 font-medium text-red-700 ring-1 ring-red-200">24/7 emergency</span>@endif
                    @foreach ($f->specialityLabels() as $label)<span class="rounded-full bg-teal-50 px-2 py-0.5 text-teal-800 ring-1 ring-teal-200">{{ $label }}</span>@endforeach
                    @if ($f->phone)<span class="rounded-full bg-slate-100 px-2 py-0.5 text-slate-700">☎ {{ $f->phone }}</span>@endif
                </div>
            </a>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">No places match. Try another word or remove a filter.</div>
        @endforelse
        <div class="pt-2">{{ $facilities->links() }}</div>
    </div>
    <div class="lg:col-span-2">
        <div id="map" class="sticky top-4 h-[420px] lg:h-[620px] rounded-xl border border-slate-200 bg-slate-100 shadow-sm"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    @php
        $points = $facilities->getCollection()->map(fn ($f) => [
            'id' => $f->id, 'name' => $f->name, 'lat' => $f->lat, 'lng' => $f->lng,
            'url' => route('facilities.show', $f), 'er' => $f->emergency,
        ])->values();
    @endphp
    const places = {{ Js::from($points) }};
    const me = {{ Js::from($near) }};
    const map = L.map('map', { scrollWheelZoom: false });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
    const pts = [];
    const markers = {};
    places.forEach(p => {
        const m = L.circleMarker([p.lat, p.lng], { radius: 8, weight: 2, color: '#fff', fillColor: p.er ? '#dc2626' : '#0f766e', fillOpacity: 1 })
            .addTo(map).bindPopup(`<a href="${p.url}" style="font-weight:600">${p.name.replace(/</g, '&lt;')}</a>`);
        markers[p.id] = m; pts.push([p.lat, p.lng]);
    });
    if (me) { L.circleMarker(me, { radius: 7, color: '#fff', weight: 3, fillColor: '#2563eb', fillOpacity: 1 }).addTo(map).bindPopup('You'); pts.push(me); }
    pts.length ? map.fitBounds(pts, { padding: [30, 30], maxZoom: 14 }) : map.setView([30.4, 70.3], 5);
    document.querySelectorAll('.result').forEach(el => el.addEventListener('mouseenter', () => markers[el.dataset.id]?.openPopup()));

    document.getElementById('near-me').addEventListener('click', () => {
        const btn = document.querySelector('#near-me span');
        if (!navigator.geolocation) { btn.textContent = 'Location not available'; return; }
        btn.textContent = 'Finding you…';
        navigator.geolocation.getCurrentPosition(pos => {
            const f = document.getElementById('search');
            f.lat.value = pos.coords.latitude.toFixed(5);
            f.lng.value = pos.coords.longitude.toFixed(5);
            f.submit();
        }, () => { btn.textContent = 'Location blocked — choose a city instead'; }, { timeout: 10000 });
    });
</script>
@endpush
