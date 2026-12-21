@extends('layouts.app', ['title' => 'Admin'])

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Facilities</h1>
        <p class="text-sm text-slate-500">{{ number_format($stats['total']) }} total · {{ $stats['emergency'] }} with 24/7 emergency · {{ $stats['manual'] }} added by hand</p>
    </div>
    <a href="{{ route('admin.facilities.create') }}" class="rounded-xl bg-teal-600 px-4 py-2.5 font-semibold text-white hover:bg-teal-700">+ Add facility</a>
</div>

<form method="GET" class="mt-6 flex flex-wrap gap-3">
    <input name="q" value="{{ request('q') }}" placeholder="Search name or address" class="flex-1 min-w-48 rounded-lg border-slate-300">
    <select name="city" class="rounded-lg border-slate-300"><option value="">All cities</option>@foreach ($cities as $c)<option @selected(request('city') === $c)>{{ $c }}</option>@endforeach</select>
    <button class="rounded-lg border border-slate-300 px-4 py-2 hover:border-teal-600">Filter</button>
</form>

<div class="mt-4 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
            <tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">City</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Emergency</th><th class="px-4 py-3">Source</th><th class="px-4 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($facilities as $f)
                <tr>
                    <td class="px-4 py-2.5"><a href="{{ route('facilities.show', $f) }}" class="font-medium text-slate-900 hover:text-teal-700">{{ $f->name }}</a></td>
                    <td class="px-4 py-2.5">{{ $f->city }}</td>
                    <td class="px-4 py-2.5">{{ ucfirst($f->type) }}</td>
                    <td class="px-4 py-2.5">{{ $f->emergency ? 'Yes' : '—' }}</td>
                    <td class="px-4 py-2.5 text-slate-500">{{ $f->source === 'osm' ? 'OpenStreetMap' : 'Manual' }}</td>
                    <td class="px-4 py-2.5 text-right whitespace-nowrap">
                        <a href="{{ route('admin.facilities.edit', $f) }}" class="text-teal-700 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.facilities.destroy', $f) }}" class="inline" onsubmit="return confirm('Remove {{ addslashes($f->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="ml-3 text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $facilities->links() }}</div>
@endsection
