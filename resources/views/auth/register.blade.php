@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12"
     style="background: linear-gradient(135deg, #ecfdf5 0%, #fffbeb 100%)">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl p-10 shadow-sm"
             style="border: 1px solid rgba(16,185,129,0.25)">

            <div class="text-center mb-8">
                <div class="text-5xl mb-3">✦</div>
                <h1 class="font-cinzel text-3xl font-bold mb-2" style="color: var(--gold)">
                    Buat Akun
                </h1>
                <p class="text-sm" style="color: var(--text-muted)">
                    Bergabung dengan komunitas Hampers Ramadan
                </p>
            </div>

            @if($errors->any())
                <div class="alert-error mb-4">
                    @foreach($errors->all() as $error)
                        <p class="text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="input-label">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           placeholder="Nama Anda" class="input-field" required autofocus />
                </div>

                <div>
                    <label class="input-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="email@anda.com" class="input-field" required />
                </div>

                <div>
                    <label class="input-label">Password</label>
                    <input type="password" name="password"
                           placeholder="Min. 8 karakter" class="input-field" required />
                </div>

                <div>
                    <label class="input-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           placeholder="Ulangi password" class="input-field" required />
                </div>

                <button type="submit" class="btn-emerald w-full py-3 text-center">
                    Daftar Sekarang
                </button>
            </form>

            <p class="text-center text-sm mt-6" style="color: var(--text-muted)">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold hover:underline"
                   style="color: var(--gold)">Masuk di sini</a>
            </p>

        </div>
    </div>
</div>
@endsection