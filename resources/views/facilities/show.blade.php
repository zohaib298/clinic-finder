@extends('layouts.app', ['title' => $facility->name])

@section('content')
@php($missing = array_keys(array_filter(['address' => ! $facility->address, 'phone number' => ! $facility->phone, 'opening hours' => ! $facility->opening_hours])))
@php($q = $near ? '?'.http_build_query(['lat' => $near[0], 'lng' => $near[1]]) : '')
<a href="{{ str_starts_with(url()->previous(), route('home').'?') || str_starts_with(url()->previous(), route('home').'/?') ? url()->previous() : route('home', $near ? ['lat' => $near[0], 'lng' => $near[1]] : ['city' => $facility->city]) }}" class="link">Back to the list</a>

<div class="mt-4 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,26rem)] xl:grid-cols-[minmax(0,1fr)_minmax(0,34rem)]">
    <div>
        <div class="sign px-7 py-8 sm:px-9">
            <div class="flex items-start justify-between gap-5">
                <div class="min-w-0">
                    <h1 class="text-3xl leading-tight font-extrabold tracking-tight sm:text-4xl">{{ $facility->name }}</h1>
                    <p class="mt-2 text-lg">{{ $facility->address ? $facility->address.', ' : '' }}{{ $facility->city }}</p>
                </div>
                @if ($near)
                    <div class="shrink-0 text-right">
                        <span class="inline-block" style="transform: rotate({{ $facility->bearingFrom(...$near) }}deg)"><x-icon name="sign-arrow" class="h-12 w-12" /></span>
                        <p class="text-3xl leading-none font-extrabold tabular-nums">{{ $facility->distanceKm(...$near) }} km</p>
                        <p class="mt-1">{{ $facility->compassFrom(...$near) }}</p>
                    </div>
                @endif
            </div>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ $facility->directionsUrl() }}" target="_blank" rel="noopener" class="btn btn-lamp"><x-icon name="navigation" /> Directions</a>
                @if ($facility->telUrl())<a href="{{ $facility->telUrl() }}" class="btn btn-on-sign"><x-icon name="phone" /> Call</a>@endif
                @if ($facility->website && preg_match('#^https?://#i', $facility->website))<a href="{{ $facility->website }}" target="_blank" rel="nofollow noopener" class="btn btn-on-sign"><x-icon name="world" /> Website</a>@endif
            </div>
        </div>

        <dl class="mt-6 divide-y divide-line border-y border-line text-lg">
            <div class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr]"><dt class="text-mute">Type</dt><dd>{{ ucfirst($facility->type) }}</dd></div>
            @if ($facility->emergency)<div class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr]"><dt class="text-mute">Emergency</dt><dd><span class="er">Has an emergency department</span>{{ $facility->isOpenAllHours() ? ', open 24 hours' : '. Hours aren’t confirmed, so call first.' }}</dd></div>@endif
            @if ($facility->specialityKeys())<div class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr]"><dt class="text-mute">Departments</dt><dd>{{ implode(', ', array_map([\App\Support\Specialities::class, 'short'], $facility->specialityKeys())) }}<span class="block text-base text-mute">From the name and map tags. There may be more.</span></dd></div>@endif
            @if ($facility->phone)<div class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr]"><dt class="text-mute">Phone</dt><dd class="tabular-nums">{{ $facility->phone }}</dd></div>@endif
            @if ($facility->opening_hours)<div class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr]"><dt class="text-mute">Hours</dt><dd>{{ $facility->isOpenAllHours() ? 'Open 24 hours' : $facility->opening_hours }}</dd></div>@endif
        </dl>
        @if ($missing || $facility->osmUrl())
            <p class="mt-4 text-mute">
                @if ($missing)We don’t have the {{ Arr::join($missing, ', ', ' or ') }} for this place. @endif
                @if ($facility->osmUrl())<a href="{{ $facility->osmUrl() }}" target="_blank" rel="noopener" class="link">Correct it on OpenStreetMap</a>@endif
            </p>
        @endif

        @if ($nearby->isNotEmpty())
            <h2 class="mt-10 text-2xl font-extrabold">Close to this one</h2>
            <ul class="mt-3 border-t border-line">
                @foreach ($nearby as $n)
                    <li class="row-hit relative flex items-baseline gap-4 border-b border-line px-2 py-3">
                        <span class="w-16 shrink-0 font-extrabold tabular-nums">{{ $n->distanceKm($facility->lat, $facility->lng) }} km</span>
                        <a href="{{ route('facilities.show', $n).$q }}" class="font-bold after:absolute after:inset-0">{{ $n->name }}</a>
                        @if ($n->emergency)<span class="er ml-auto text-right text-sm">Emergency department</span>@endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <div class="lg:sticky lg:top-4">
        <div id="map" class="h-80 rounded-lg border border-line bg-sign-pale lg:h-[calc(100vh-2rem)]" data-zoom="15" data-points="{{ json_encode($points) }}" data-me="null"></div>
    </div>
</div>
@endsection
