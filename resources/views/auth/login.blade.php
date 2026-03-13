@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12"
     style="background: linear-gradient(135deg, #ecfdf5 0%, #fffbeb 100%)">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl p-10 shadow-sm"
             style="border: 1px solid rgba(16,185,129,0.25)">

            <div class="text-center mb-8">
                <div class="text-5xl mb-3">☽</div>
                <h1 class="font-cinzel text-3xl font-bold mb-2" style="color: var(--gold)">
                    Selamat Datang
                </h1>
                <p class="text-sm" style="color: var(--text-muted)">
                    Masuk ke akun Hampers Ramadan Anda
                </p>
            </div>

            @if($errors->any())
                <div class="alert-error mb-4">
                    @foreach($errors->all() as $error)
                        <p class="text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="input-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="email@anda.com" class="input-field" required autofocus />
                </div>

                <div>
                    <label class="input-label">Password</label>
                    <input type="password" name="password"
                           placeholder="••••••••" class="input-field" required />
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember"
                           class="w-4 h-4 accent-emerald-500" />
                    <label for="remember" class="text-sm" style="color: var(--text-muted)">
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn-emerald w-full py-3 text-center">
                    Masuk
                </button>
            </form>

            <p class="text-center text-sm mt-6" style="color: var(--text-muted)">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold hover:underline"
                   style="color: var(--gold)">Daftar sekarang</a>
            </p>

            <div class="mt-4 p-3 rounded-lg text-xs text-center"
                 style="background: var(--emerald-pale); border: 1px solid rgba(16,185,129,0.25); color: var(--emerald-dark)">
                Demo Admin: <strong>admin@hampersramadan.id</strong> / <strong>Admin@123</strong>
            </div>
        </div>
    </div>
</div>
@endsection