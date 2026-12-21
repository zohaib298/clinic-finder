@extends('layouts.app', ['title' => 'API'])

@section('content')
<div class="max-w-3xl">
    <h1 class="text-2xl font-bold text-slate-900">Public JSON API</h1>
    <p class="mt-2 text-slate-600">Read-only, no key needed, 60 requests per minute.</p>

    @php($base = url('/api'))
    <div class="mt-6 space-y-6 text-sm">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="font-mono font-semibold">GET /api/facilities</p>
            <p class="mt-2 text-slate-600">Search and filter. Parameters: <code>city</code>, <code>q</code> (name, area or need — “dil”, “eye”), <code>speciality</code>, <code>type</code> (hospital|clinic), <code>emergency</code> (1), <code>lat</code> + <code>lng</code> (sorts by distance and adds <code>distance_km</code>), <code>per_page</code> (1–100).</p>
            <a href="{{ $base }}/facilities?city=Lahore&q=dil&per_page=3" class="mt-3 block break-all rounded-lg bg-slate-900 p-3 font-mono text-xs text-teal-300">{{ $base }}/facilities?city=Lahore&amp;q=dil&amp;per_page=3</a>
            <a href="{{ $base }}/facilities?lat=33.6938&lng=73.0652&emergency=1&per_page=5" class="mt-2 block break-all rounded-lg bg-slate-900 p-3 font-mono text-xs text-teal-300">{{ $base }}/facilities?lat=33.6938&amp;lng=73.0652&amp;emergency=1&amp;per_page=5</a>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="font-mono font-semibold">GET /api/facilities/{id}</p>
            <p class="mt-2 text-slate-600">One facility.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="font-mono font-semibold">GET /api/departments</p>
            <p class="mt-2 text-slate-600">Department keys, labels and the everyday words (English and Roman Urdu) that map to them.</p>
            <a href="{{ $base }}/departments" class="mt-3 block rounded-lg bg-slate-900 p-3 font-mono text-xs text-teal-300">{{ $base }}/departments</a>
        </div>
    </div>
</div>
@endsection
