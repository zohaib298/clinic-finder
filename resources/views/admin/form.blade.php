@extends('layouts.app', ['title' => $facility->exists ? 'Edit facility' : 'Add facility'])

@section('content')
<a href="{{ route('admin.facilities.index') }}" class="text-sm text-teal-700 hover:underline">← All facilities</a>
<h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $facility->exists ? 'Edit '.$facility->name : 'Add a facility' }}</h1>

<form method="POST" action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
      class="mt-6 grid gap-6 lg:grid-cols-2">
    @csrf
    @if ($facility->exists) @method('PUT') @endif
    <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @php($sel = old('specialities', $facility->specialityKeys()))
        <label class="block text-sm">Name<input name="name" value="{{ old('name', $facility->name) }}" required class="mt-1 w-full rounded-lg border-slate-300"></label>
        <div class="grid grid-cols-2 gap-4">
            <label class="block text-sm">Type
                <select name="type" class="mt-1 w-full rounded-lg border-slate-300">@foreach (['hospital', 'clinic'] as $t)<option value="{{ $t }}" @selected(old('type', $facility->type) === $t)>{{ ucfirst($t) }}</option>@endforeach</select>
            </label>
            <label class="block text-sm">City
                <select name="city" class="mt-1 w-full rounded-lg border-slate-300">@foreach ($cities as $c)<option @selected(old('city', $facility->city) === $c)>{{ $c }}</option>@endforeach</select>
            </label>
        </div>
        <label class="block text-sm">Address<input name="address" value="{{ old('address', $facility->address) }}" class="mt-1 w-full rounded-lg border-slate-300"></label>
        <div class="grid grid-cols-2 gap-4">
            <label class="block text-sm">Phone<input name="phone" value="{{ old('phone', $facility->phone) }}" class="mt-1 w-full rounded-lg border-slate-300"></label>
            <label class="block text-sm">Website<input name="website" value="{{ old('website', $facility->website) }}" class="mt-1 w-full rounded-lg border-slate-300"></label>
        </div>
        <label class="block text-sm">Opening hours<input name="opening_hours" value="{{ old('opening_hours', $facility->opening_hours) }}" placeholder="e.g. Mo-Sa 09:00-17:00 or 24/7" class="mt-1 w-full rounded-lg border-slate-300"></label>
        <input type="hidden" name="emergency" value="0">
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="emergency" value="1" @checked(old('emergency', $facility->emergency)) class="rounded"> 24/7 emergency department</label>
        <fieldset>
            <legend class="text-sm">Departments</legend>
            <div class="mt-2 grid grid-cols-2 gap-2 text-sm">
                @foreach ($specialities as $k => $label)
                    <label class="flex items-center gap-2"><input type="checkbox" name="specialities[]" value="{{ $k }}" @checked(in_array($k, $sel)) class="rounded"> {{ $label }}</label>
                @endforeach
            </div>
        </fieldset>
        @if ($errors->any())
            <ul class="rounded-lg bg-red-50 p-3 text-sm text-red-700">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        @endif
        <button class="rounded-xl bg-teal-600 px-5 py-2.5 font-semibold text-white hover:bg-teal-700">{{ $facility->exists ? 'Save changes' : 'Add facility' }}</button>
    </div>
    <div class="space-y-3">
        <div id="map" class="h-96 rounded-xl border border-slate-200 shadow-sm"></div>
        <p class="text-sm text-slate-500">Click the map or drag the pin to set the location.</p>
        <div class="grid grid-cols-2 gap-4">
            <label class="block text-sm">Latitude<input name="lat" id="lat" value="{{ old('lat', $facility->lat) }}" required class="mt-1 w-full rounded-lg border-slate-300"></label>
            <label class="block text-sm">Longitude<input name="lng" id="lng" value="{{ old('lng', $facility->lng) }}" required class="mt-1 w-full rounded-lg border-slate-300"></label>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const lat = document.getElementById('lat'), lng = document.getElementById('lng');
    const start = [parseFloat(lat.value) || 33.6938, parseFloat(lng.value) || 73.0652];
    const map = L.map('map').setView(start, 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
    const pin = L.marker(start, { draggable: true }).addTo(map);
    const set = (ll) => { pin.setLatLng(ll); lat.value = ll.lat.toFixed(7); lng.value = ll.lng.toFixed(7); };
    map.on('click', e => set(e.latlng));
    pin.on('dragend', () => set(pin.getLatLng()));
</script>
@endpush
