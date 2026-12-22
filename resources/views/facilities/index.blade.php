@extends('layouts.app', ['title' => $heading])

@section('content')
@if ($urgent)
    <div role="alert" class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-lg bg-alert px-5 py-4 text-white">
        <p class="max-w-2xl text-lg"><strong>This can be an emergency.</strong> Call an ambulance before you look for a hospital.</p>
        <a href="tel:1122" class="btn bg-white px-6 text-lg text-alert hover:bg-red-50"><x-icon name="phone" /> Call 1122</a>
    </div>
@endif

<div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $heading }}</h1>
        <p class="mt-1 text-mute">
            {{ number_format($facilities->total()) }} {{ Str::plural('place', $facilities->total()) }}{{ $near ? ', nearest first. Distances are straight-line, so the road is longer.' : '.' }}
        </p>
    </div>
    <a href="{{ route('home') }}#ask" class="btn btn-line">Ask again</a>
</div>

@if ($need !== '' && ! $needDepartments)
    <p class="mt-4 rounded-md bg-sign-pale px-4 py-3">We couldn't match “{{ $need }}” to a department, so these are {{ $urgent ? 'places marked with an emergency department' : 'general hospitals' }}. Call to check they treat it.</p>
@endif
@if ($farFrom)
    <p class="mt-4 rounded-md bg-sign-pale px-4 py-3">The nearest place we list is {{ $farFrom }} km from you. We only cover {{ implode(', ', array_slice($cities, 0, -1)) }} and {{ end($cities) }}.</p>
@endif

<button type="button" id="filters-toggle" aria-expanded="false" aria-controls="filters" class="btn btn-line mt-4 w-full lg:hidden"><x-icon name="search" /> Filter or search by name</button>
<form method="GET" action="{{ route('home') }}" id="filters" class="mt-5 hidden grid-cols-2 items-end gap-3 border-y border-line py-4 [&.is-open]:grid lg:flex! lg:flex-wrap">
    @if ($near)<input type="hidden" name="lat" value="{{ $filters['lat'] }}"><input type="hidden" name="lng" value="{{ $filters['lng'] }}">@endif
    <label class="col-span-2 lg:min-w-64 lg:flex-1"><span class="mb-1 block text-sm text-mute">Name or area</span>
        <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Shifa, F-8, Jail Road" class="w-full"></label>
    <label><span class="mb-1 block text-sm text-mute">Department</span>
        <select name="speciality" class="w-full">
            <option value="">Any</option>
            @foreach ($departments as $k)<option value="{{ $k }}" @selected($chosen === $k)>{{ \App\Support\Specialities::short($k) }}</option>@endforeach
        </select></label>
    <label><span class="mb-1 block text-sm text-mute">City</span>
        <select name="city" class="w-full">
            <option value="">{{ $near ? 'Near me' : 'All five' }}</option>
            @foreach ($cities as $c)<option @selected(($filters['city'] ?? '') === $c)>{{ $c }}</option>@endforeach
        </select></label>
    <label><span class="mb-1 block text-sm text-mute">Type</span>
        <select name="type" class="w-full">
            <option value="">Any</option>
            <option value="hospital" @selected(($filters['type'] ?? '') === 'hospital')>Hospitals</option>
            <option value="clinic" @selected(($filters['type'] ?? '') === 'clinic')>Clinics</option>
        </select></label>
    <label class="flex min-h-11 items-center gap-2"><input type="checkbox" name="emergency" value="1" @checked($filters['emergency'] ?? false) class="h-5 w-5"> Has emergency</label>
    <button class="btn btn-sign">Search</button>
    @unless ($near)<button type="button" id="near-me" class="btn btn-line"><x-icon name="current-location" /> <span>Nearest to me</span></button>@endunless
</form>

@php($first = $near && $facilities->currentPage() === 1 ? $facilities->first() : null)
@php($q = $near ? '?'.http_build_query(['lat' => $filters['lat'], 'lng' => $filters['lng']]) : '')

<div id="results" class="mt-6 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,26rem)] xl:grid-cols-[minmax(0,1fr)_minmax(0,34rem)]">
    <div data-list>
        @if ($first)
            {{-- The nearest place, set like the sign you would follow to it. --}}
            <article data-id="{{ $first->id }}" class="result sign px-7 py-7 sm:px-9">
                <div class="flex items-start justify-between gap-5">
                    <div class="min-w-0">
                        <h2 class="text-2xl leading-tight font-extrabold sm:text-3xl"><a href="{{ route('facilities.show', $first).$q }}" class="hover:underline">{{ $first->name }}</a></h2>
                        <p class="mt-1">{{ $first->address ? $first->address.', ' : '' }}{{ $first->city }}</p>
                        @if ($first->emergency || $first->specialityKeys())
                            <p class="mt-1">{{ implode(', ', array_filter([$first->emergency ? 'Emergency department' : null, $first->departmentSummary()])) }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 text-right">
                        <span class="inline-block" style="transform: rotate({{ $first->bearingFrom(...$near) }}deg)"><x-icon name="sign-arrow" class="h-11 w-11 sm:h-14 sm:w-14" /></span>
                        <p class="text-3xl leading-none font-extrabold tabular-nums sm:text-4xl">{{ $first->distanceKm(...$near) }} km</p>
                        <p class="mt-1">{{ $first->compassFrom(...$near) }}</p>
                    </div>
                </div>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ $first->directionsUrl() }}" target="_blank" rel="noopener" class="btn btn-lamp"><x-icon name="navigation" /> Directions</a>
                    @if ($first->telUrl())<a href="{{ $first->telUrl() }}" class="btn btn-on-sign"><x-icon name="phone" /> Call</a>@endif
                    <a href="{{ route('facilities.show', $first).$q }}" class="btn btn-on-sign">Details</a>
                </div>
            </article>
        @endif

        <ol class="{{ $first ? 'mt-3' : '' }}">
            @foreach ($facilities as $i => $f)
                @continue($first && $f->is($first))
                <li data-id="{{ $f->id }}" class="result row-hit relative flex gap-4 border-b border-line px-2 py-4 sm:px-3">
                    <div class="w-[4.5rem] shrink-0">
                        @if ($near)
                            <p class="text-lg leading-tight font-extrabold whitespace-nowrap tabular-nums">{{ $f->distanceKm(...$near) }} km</p>
                            <p class="mt-0.5 flex items-center gap-1 text-sm text-mute"><span class="inline-block" style="transform: rotate({{ $f->bearingFrom(...$near) }}deg)" title="{{ $f->compassFrom(...$near) }}"><x-icon name="arrow-up" class="h-4 w-4" /></span> no. {{ $facilities->firstItem() + $i }}</p>
                        @else
                            <p class="text-lg font-extrabold tabular-nums text-mute">{{ $facilities->firstItem() + $i }}</p>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 class="text-lg leading-snug font-bold"><a href="{{ route('facilities.show', $f).$q }}" class="after:absolute after:inset-0 hover:text-sign">{{ $f->name }}</a></h2>
                        <p class="text-mute">{{ $f->address ? $f->address.', ' : '' }}{{ $f->city }}</p>
                        @if ($f->emergency || $f->specialityKeys())
                            <p class="mt-0.5">@if ($f->emergency)<span class="er">Emergency department</span>{{ $f->specialityKeys() ? ', ' : '' }}@endif{{ $f->departmentSummary() }}</p>
                        @endif
                    </div>
                    <div class="relative z-10 flex shrink-0 items-start gap-2">
                        @if ($f->telUrl())<a href="{{ $f->telUrl() }}" class="btn btn-line w-11 px-0" aria-label="Call {{ $f->name }}"><x-icon name="phone" /></a>@endif
                        <a href="{{ $f->directionsUrl() }}" target="_blank" rel="noopener" class="btn btn-line w-11 px-0" aria-label="Directions to {{ $f->name }}"><x-icon name="navigation" /></a>
                    </div>
                </li>
            @endforeach
        </ol>

        @if ($facilities->isEmpty())
            <div class="rounded-lg bg-sign-pale p-6">
                <p class="text-lg font-bold">Nothing matches these filters.</p>
                <p class="mt-1">Remove one, or <a class="link" href="{{ route('home', array_filter(['type' => 'hospital', 'lat' => $filters['lat'] ?? null, 'lng' => $filters['lng'] ?? null, 'city' => $filters['city'] ?? null])) }}">see every hospital {{ $near ? 'near you' : 'we list' }}</a>.</p>
            </div>
        @elseif ($chosen || $needDepartments)
            <p class="mt-5 text-mute">We only know a department when the name or the map says so. Many large general hospitals have it too: <a class="link" href="{{ route('home', array_filter(['type' => 'hospital', 'lat' => $filters['lat'] ?? null, 'lng' => $filters['lng'] ?? null, 'city' => $filters['city'] ?? null])) }}">see every hospital {{ $near ? 'near you' : 'here' }}</a>.</p>
        @endif
        <x-pager :items="$facilities" />
    </div>

    <div data-map-panel class="hidden lg:sticky lg:top-4 lg:block">
        <div id="map" class="h-[calc(100svh-9rem)] min-h-96 rounded-lg border border-line bg-sign-pale lg:h-[calc(100vh-2rem)]" data-points="{{ json_encode($points) }}" data-me="{{ json_encode($near) }}"></div>
    </div>
</div>
<button type="button" id="map-toggle" class="btn btn-sign fixed bottom-5 left-1/2 z-[900] -translate-x-1/2 px-6 shadow-lg lg:hidden" aria-pressed="false">
    <span data-when="list" class="flex items-center gap-2"><x-icon name="map" /> Show map</span>
    <span data-when="map" class="hidden items-center gap-2"><x-icon name="list" /> Show list</span>
</button>
@endsection
