@extends('layouts.app', ['title' => 'Admin sign in'])

@section('content')
<div class="mx-auto max-w-md">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold text-slate-900">Admin</h1>
        <p class="mt-1 text-sm text-slate-500">Add, edit or remove hospitals and clinics.</p>

        <form method="POST" action="{{ route('login.demo') }}" class="mt-5 rounded-xl bg-teal-50 p-4 ring-1 ring-teal-200">
            @csrf
            <p class="text-sm text-teal-900"><strong>Live demo.</strong> Sign in as the demo admin with one click. Changes you make reset on their own.</p>
            <button class="mt-3 w-full rounded-xl bg-teal-600 px-4 py-2.5 font-semibold text-white hover:bg-teal-700">Open admin demo</button>
        </form>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-3">
            @csrf
            <label class="block text-sm">Email
                <input name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border-slate-300">
            </label>
            <label class="block text-sm">Password
                <input name="password" type="password" required class="mt-1 w-full rounded-lg border-slate-300">
            </label>
            @error('email')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            <button class="w-full rounded-xl border border-slate-300 px-4 py-2.5 font-semibold text-slate-700 hover:border-teal-600">Sign in</button>
        </form>
    </div>
</div>
@endsection
