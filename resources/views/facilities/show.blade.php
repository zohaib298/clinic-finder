@extends('layouts.app', ['title' => $facility->name])

@section('content')
<a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="text-sm text-teal-700 hover:underline">← Back to results</a>
<div class="mt-4 grid gap-6 lg:grid-cols-5">
    <div class="lg:col-span-3 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm uppercase tracking-wide text-slate-500">{{ ucfirst($facility->type) }} · {{ $facility->city }}</p>
        <h1 class="mt-1 text-2xl md:text-3xl font-bold text-slate-900">{{ $facility->name }}</h1>
        <div class="mt-3 flex flex-wrap gap-1.5 text-xs">
            @if ($facility->emergency)<span class="rounded-full bg-red-50 px-2 py-0.5 font-medium text-red-700 ring-1 ring-red-200">24/7 emergency</span>@endif
            @foreach ($facility->specialityLabels() as $label)<span class="rounded-full bg-teal-50 px-2 py-0.5 text-teal-800 ring-1 ring-teal-200">{{ $label }}</span>@endforeach
        </div>
        <dl class="mt-6 grid grid-cols-3 gap-y-3 text-sm">
            <dt class="text-slate-500">Address</dt><dd class="col-span-2">{{ $facility->address ?: 'Not listed' }}</dd>
            <dt class="text-slate-500">Phone</dt><dd class="col-span-2">@if($facility->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $facility->phone) }}" class="text-teal-700 underline">{{ $facility->phone }}</a>@else Not listed @endif</dd>
            <dt class="text-slate-500">Hours</dt><dd class="col-span-2">{{ $facility->opening_hours ?: 'Not listed' }}</dd>
            @if ($facility->website)<dt class="text-slate-500">Website</dt><dd class="col-span-2"><a href="{{ $facility->website }}" rel="nofollow noopener" target="_blank" class="text-teal-700 underline break-all">{{ $facility->website }}</a></dd>@endif
        </dl>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ $facility->directionsUrl() }}" target="_blank" rel="noopener" class="rounded-xl bg-teal-600 px-4 py-2.5 font-semibold text-white hover:bg-teal-700">Get directions</a>
            @if ($facility->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $facility->phone) }}" class="rounded-xl border border-slate-300 px-4 py-2.5 font-semibold text-slate-700 hover:border-teal-600">Call</a>@endif
            @if ($facility->osmUrl())<a href="{{ $facility->osmUrl() }}" target="_blank" rel="noopener" class="rounded-xl px-4 py-2.5 text-sm text-slate-500 hover:text-teal-700">Fix this place on OpenStreetMap ↗</a>@endif
        </div>
        <p class="mt-6 text-xs text-slate-500">Departments are worked out from the name and map tags, so a hospital may offer more than shown. Call ahead to confirm.</p>
    </div>
    <div class="lg:col-span-2 space-y-4">
        <div id="map" class="h-72 rounded-xl border border-slate-200 shadow-sm"></div>
        @if ($nearby->isNotEmpty())
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-700">Nearby</h2>
                <ul class="mt-2 divide-y divide-slate-100 text-sm">
                    @foreach ($nearby as $n)
                        <li class="flex justify-between gap-3 py-2"><a href="{{ route('facilities.show', $n) }}" class="text-teal-700 hover:underline">{{ $n->name }}</a><span class="shrink-0 text-slate-500">{{ $n->distanceKm($facility->lat, $facility->lng) }} km</span></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const map = L.map('map').setView([{{ $facility->lat }}, {{ $facility->lng }}], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
    L.marker([{{ $facility->lat }}, {{ $facility->lng }}]).addTo(map);
</script>
@endpush
