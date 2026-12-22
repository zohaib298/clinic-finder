@extends('layouts.app')

@section('content')
{{-- The page asks two things in order: where are you, then what is it for. --}}
<div id="ask" data-home="{{ route('home') }}" data-words="{{ json_encode($searchWords) }}" data-labels="{{ json_encode($labels) }}">
    <section class="sign px-7 py-8 sm:px-12 sm:py-11">
        <div data-step="where">
            <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-1">
                <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl">Where are you?</h1>
                <p lang="ur" class="urdu text-3xl sm:text-4xl">آپ کہاں ہیں؟</p>
            </div>
            <p class="mt-3 max-w-xl text-lg">Allow your location and we’ll list hospitals from the nearest one out. It is used only for this search.</p>
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <button type="button" data-locate class="btn btn-lamp px-6 text-lg"><x-icon name="current-location" /> Use my location</button>
                <p data-locate-status role="status" class="min-h-6"></p>
            </div>
            <div class="mt-8">
                <p class="font-bold">Or choose your city</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($cities as $c)
                        <a href="{{ route('home', ['city' => $c]) }}" data-city="{{ $c }}" class="btn btn-on-sign">{{ $c }}</a>
                    @endforeach
                </div>
            </div>
        </div>

        <form data-step="need" method="GET" action="{{ route('home') }}" class="hidden">
            <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-1">
                <h1 class="text-4xl font-extrabold tracking-tight sm:text-[2.75rem] sm:leading-tight">What do you need a hospital for?</h1>
                <p lang="ur" class="urdu text-2xl sm:text-[1.7rem]">آپ کو کس مرض کے لیے ہسپتال چاہیے؟</p>
            </div>
            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                <label for="need" class="sr-only">Illness or problem, in English or Roman Urdu</label>
                <input id="need" name="need" maxlength="80" autocomplete="off" placeholder="dil, aankh, bacha, pathri, fracture"
                       class="min-h-14 flex-1 px-4 text-xl text-ink">
                <button class="btn btn-lamp min-h-14 px-7 text-lg">Show hospitals</button>
            </div>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-x-6 gap-y-2">
                <p data-need-hint role="status" class="min-h-6"></p>
                <p class="flex items-center gap-2"><x-icon name="map-pin" /> <span data-place></span>
                    <button type="button" data-change-place class="underline underline-offset-3">Change</button></p>
            </div>
        </form>
    </section>

    <section data-step="need" class="mt-8 hidden" aria-label="Choose a department">
        <div class="grid grid-cols-2 gap-px overflow-hidden rounded-lg border border-line bg-line sm:grid-cols-3 lg:grid-cols-5">
            <button type="button" data-go="emergency=1" class="flex min-h-24 items-center gap-3 bg-alert p-4 text-left text-white hover:bg-[#a90d26]">
                <x-icon name="ambulance" class="h-8 w-8 shrink-0" />
                <span><span class="block font-bold">Emergency</span><span lang="ur" class="urdu block text-sm">ایمرجنسی</span></span>
            </button>
            @foreach ($departments as $key)
                <button type="button" data-go="speciality={{ $key }}" class="flex min-h-24 items-center gap-3 bg-white p-4 text-left hover:bg-sign-pale">
                    <x-icon :name="\App\Support\Specialities::icon($key)" class="h-8 w-8 shrink-0 text-sign" />
                    <span><span class="block font-bold">{{ \App\Support\Specialities::short($key) }}</span><span lang="ur" class="urdu block text-sm text-mute">{{ \App\Support\Specialities::urdu($key) }}</span></span>
                </button>
            @endforeach
            <button type="button" data-go="type=hospital" class="flex min-h-24 items-center gap-3 bg-white p-4 text-left hover:bg-sign-pale">
                <x-icon name="building-hospital" class="h-8 w-8 shrink-0 text-sign" />
                <span><span class="block font-bold">Any hospital</span><span lang="ur" class="urdu block text-sm text-mute">کوئی بھی ہسپتال</span></span>
            </button>
        </div>
    </section>
</div>

<section class="mt-10">
    <h2 class="text-2xl font-extrabold">Places we list</h2>
    <p class="mt-1 text-mute">{{ number_format($total) }} hospitals and clinics in five cities. We don’t cover other cities yet.</p>
    <ul class="mt-4 grid gap-x-10 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($cityCounts as $c => $n)
            <li class="border-t-2 border-ink"><a href="{{ route('home', ['city' => $c]) }}" class="flex items-baseline justify-between py-3 text-lg font-bold hover:text-sign">{{ $c }} <span class="tabular-nums font-normal text-mute">{{ number_format($n) }}</span></a></li>
        @endforeach
    </ul>
</section>
@endsection
