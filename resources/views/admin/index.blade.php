@extends('layouts.app', ['title' => 'Admin'])

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-ink">Facilities</h1>
        <p class="text-sm text-mute">{{ number_format($stats['total']) }} total · {{ $stats['emergency'] }} with emergency · {{ $stats['manual'] }} added by hand</p>
    </div>
    <a href="{{ route('admin.facilities.create') }}" class="rounded-md bg-sign px-4 py-2.5 font-semibold text-white hover:bg-sign-deep">+ Add facility</a>
</div>

<form method="GET" class="mt-6 flex flex-wrap gap-3">
    <input name="q" value="{{ request('q') }}" placeholder="Search name or address" class="flex-1 min-w-48 rounded-lg border-slate-300">
    <select name="city" class="rounded-lg border-slate-300"><option value="">All cities</option>@foreach ($cities as $c)<option @selected(request('city') === $c)>{{ $c }}</option>@endforeach</select>
    <button class="rounded-lg border border-slate-300 px-4 py-2 hover:border-sign">Filter</button>
</form>

<div class="mt-4 overflow-x-auto rounded-md border border-line bg-white">
    <table class="w-full text-left text-sm">
        <thead class="bg-sign-pale text-sm text-mute">
            <tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">City</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Emergency</th><th class="px-4 py-3">Source</th><th class="px-4 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-line">
            @foreach ($facilities as $f)
                <tr>
                    <td class="px-4 py-2.5"><a href="{{ route('facilities.show', $f) }}" class="font-medium text-ink hover:text-sign">{{ $f->name }}</a></td>
                    <td class="px-4 py-2.5">{{ $f->city }}</td>
                    <td class="px-4 py-2.5">{{ ucfirst($f->type) }}</td>
                    <td class="px-4 py-2.5">{{ $f->emergency ? 'Yes' : '—' }}</td>
                    <td class="px-4 py-2.5 text-mute">{{ $f->source === 'osm' ? 'OpenStreetMap' : 'Manual' }}</td>
                    <td class="px-4 py-2.5 text-right whitespace-nowrap">
                        <a href="{{ route('admin.facilities.edit', $f) }}" class="text-sign hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.facilities.destroy', $f) }}" class="inline" onsubmit="return confirm('Remove {{ addslashes($f->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="ml-3 text-alert hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<x-pager :items="$facilities" />
@endsection
