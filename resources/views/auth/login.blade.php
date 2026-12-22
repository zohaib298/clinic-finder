@extends('layouts.app', ['title' => 'Admin sign in'])

@section('content')
<div class="mx-auto max-w-md">
    <div class="rounded-lg border border-line bg-white p-6">
        <h1 class="text-xl font-bold text-ink">Admin</h1>
        <p class="mt-1 text-sm text-mute">Add, edit or remove hospitals and clinics.</p>

        <form method="POST" action="{{ route('login.demo') }}" class="mt-5 rounded-md bg-sign-pale p-4 ring-1 ring-line">
            @csrf
            <p class="text-sm text-ink"><strong>Live demo.</strong> Sign in as the demo admin with one click. Changes you make reset on their own.</p>
            <button class="mt-3 w-full rounded-md bg-sign px-4 py-2.5 font-semibold text-white hover:bg-sign-deep">Open admin demo</button>
        </form>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-3">
            @csrf
            <label class="block text-sm">Email
                <input name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border-slate-300">
            </label>
            <label class="block text-sm">Password
                <input name="password" type="password" required class="mt-1 w-full rounded-lg border-slate-300">
            </label>
            @error('email')<p class="text-sm text-alert">{{ $message }}</p>@enderror
            <button class="w-full rounded-md border border-slate-300 px-4 py-2.5 font-semibold text-ink hover:border-sign">Sign in</button>
        </form>
    </div>
</div>
@endsection
