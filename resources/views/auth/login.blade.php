@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen auth-background">
    <div class="auth-card rounded-[2rem] p-10">
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-3xl bg-white/10 mb-4 shadow-inner shadow-cyan-500/10">
                <svg class="w-8 h-8 text-cyan-300" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3.5c1.24 0 2.25 1.01 2.25 2.25S13.24 10 12 10 9.75 8.99 9.75 7.75 10.76 5.5 12 5.5zm0 13.5c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 2 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-white">Login Admin</h2>
            <p class="text-slate-400 mt-2">Masuk untuk mengelola konten website gereja</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-500/10 border border-rose-400/20 text-rose-100 px-4 py-3 rounded-xl mb-6">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('login') }}" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block text-slate-200 text-sm font-semibold mb-2">Email</label>
                <input type="email" name="email" class="auth-input shadow-sm rounded-2xl w-full py-3 px-4 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <div class="mb-8">
                <label class="block text-slate-200 text-sm font-semibold mb-2">Password</label>
                <input type="password" name="password" class="auth-input shadow-sm rounded-2xl w-full py-3 px-4 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <button type="submit" class="auth-button w-full text-white font-semibold py-3 rounded-full transition hover:shadow-xl">
                Masuk Sekarang
            </button>
        </form>
    </div>
</div>
@endsection
