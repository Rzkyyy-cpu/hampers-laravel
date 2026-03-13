@extends('layouts.app')
@section('title', 'Katalog Hampers')

@section('content')

{{-- HERO --}}
<section class="hero-section px-6 py-20 text-center">
    <p class="font-cinzel text-sm tracking-[0.4em] uppercase mb-4 opacity-70" style="color: var(--gold)">Ramadan Mubarak</p>
    <h1 class="font-cinzel text-5xl md:text-6xl font-bold mb-6 leading-tight" style="color: var(--text)">
        Hampers<br/><span style="color: var(--emerald-dark)">Penuh Berkah</span>
    </h1>
    <p class="max-w-xl mx-auto text-lg font-light mb-10 leading-relaxed" style="color: var(--text-muted)">
        Koleksi hampers premium yang menghadirkan kehangatan dan kebahagiaan di setiap momen Ramadan Anda.
    </p>
    <a href="#katalog" class="btn-emerald px-8 py-3">Lihat Koleksi</a>
</section>

{{-- FILTER --}}
<section class="px-6 py-6 max-w-7xl mx-auto" id="katalog">
    <form method="GET" action="{{ route('catalog') }}" class="flex flex-wrap gap-3 items-center justify-between">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('catalog') }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition-all
               {{ !request('category') ? 'bg-emerald-100 text-emerald-700 border border-emerald-300' : 'bg-white border border-emerald-200 text-gray-500 hover:bg-emerald-50' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('catalog', ['category' => $cat, 'search' => request('search')]) }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition-all
                   {{ request('category') === $cat ? 'bg-emerald-100 text-emerald-700 border border-emerald-300' : 'bg-white border border-emerald-200 text-gray-500 hover:bg-emerald-50' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
        <div class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari hampers..." class="input-field w-56 py-2" />
            <button type="submit" class="btn-emerald text-sm px-4 py-2">Cari</button>
        </div>
    </form>
</section>

{{-- GRID PRODUK --}}
<section class="px-6 pb-20 max-w-7xl mx-auto">
    @if($hampers->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($hampers as $item)
                <div class="card">
                    <div class="relative" style="height: 200px; background: var(--emerald-pale)">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}"
                                 class="w-full h-full object-cover"
                                 onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center text-5xl\'>🎁</div>'" />
                        @else
                            <div class="w-full h-full flex items-center justify-center text-5xl">🎁</div>
                        @endif
                        @if($item->is_featured)
                            <span class="absolute top-3 right-3 text-white text-xs font-bold px-3 py-1 rounded-full"
                                  style="background: linear-gradient(135deg, #b45309, #d97706)">
                                Unggulan
                            </span>
                        @endif
                    </div>
                    <div class="p-4">
                        <p class="text-xs font-bold uppercase tracking-widest mb-1" style="color: var(--emerald-dark)">
                            {{ $item->category }}
                        </p>
                        <h3 class="font-cinzel font-semibold text-sm mb-2 leading-snug" style="color: var(--text)">
                            {{ $item->name }}
                        </h3>
                        <p class="text-xs mb-3 line-clamp-2" style="color: var(--text-muted)">
                            {{ $item->description }}
                        </p>
                        <div class="flex items-center justify-between pt-3" style="border-top: 1px solid rgba(16,185,129,0.12)">
                            <span class="font-cinzel font-bold" style="color: var(--gold)">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </span>
                            <span class="text-xs {{ $item->stock <= 5 ? 'text-red-500' : '' }}" style="{{ $item->stock > 5 ? 'color: var(--text-muted)' : '' }}">
                                Stok: {{ $item->stock }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        <div class="mt-10 flex justify-center">
            {{ $hampers->withQueryString()->links() }}
        </div>

    @else
        <div class="text-center py-20" style="color: var(--text-muted)">
            <p class="text-5xl mb-4">🕌</p>
            <p>Tidak ada hampers ditemukan.</p>
            <a href="{{ route('catalog') }}" class="btn-ghost mt-4 inline-block">Reset Filter</a>
        </div>
    @endif
</section>

@endsection