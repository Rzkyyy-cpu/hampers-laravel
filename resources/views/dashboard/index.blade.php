@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-cinzel text-3xl font-bold" style="color: var(--gold)">Dashboard Admin</h1>
            <p class="text-sm mt-1" style="color: var(--text-muted)">Kelola produk hampers Anda</p>
        </div>
        <a href="{{ route('hampers.create') }}" class="btn-emerald flex items-center gap-2">
            + Tambah Hampers
        </a>
    </div>

    {{-- STATS --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="stat-card">
            <p class="text-xs uppercase tracking-widest mb-2" style="color: var(--text-muted)">Total Produk</p>
            <p class="font-cinzel text-3xl font-bold" style="color: var(--text)">{{ $hampers->total() }}</p>
        </div>
        <div class="stat-card">
            <p class="text-xs uppercase tracking-widest mb-2" style="color: var(--text-muted)">Unggulan</p>
            <p class="font-cinzel text-3xl font-bold" style="color: var(--gold)">{{ $featured }}</p>
        </div>
        <div class="stat-card">
            <p class="text-xs uppercase tracking-widest mb-2" style="color: var(--text-muted)">Kategori</p>
            <p class="font-cinzel text-3xl font-bold" style="color: var(--emerald-dark)">{{ $categories }}</p>
        </div>
        <div class="stat-card">
            <p class="text-xs uppercase tracking-widest mb-2" style="color: var(--text-muted)">Total Stok</p>
            <p class="font-cinzel text-3xl font-bold text-blue-500">{{ number_format($totalStok) }}</p>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="bg-white rounded-2xl overflow-hidden" style="border: 1px solid var(--border-emerald)">
        <table class="w-full text-sm">
            <thead>
                <tr style="background: var(--emerald-pale); border-bottom: 1px solid var(--border-emerald)">
                    <th class="px-4 py-4 text-left text-xs uppercase tracking-widest font-bold" style="color: var(--emerald-dark)">Produk</th>
                    <th class="px-4 py-4 text-left text-xs uppercase tracking-widest font-bold" style="color: var(--emerald-dark)">Kategori</th>
                    <th class="px-4 py-4 text-left text-xs uppercase tracking-widest font-bold" style="color: var(--emerald-dark)">Harga</th>
                    <th class="px-4 py-4 text-left text-xs uppercase tracking-widest font-bold" style="color: var(--emerald-dark)">Stok</th>
                    <th class="px-4 py-4 text-left text-xs uppercase tracking-widest font-bold" style="color: var(--emerald-dark)">Unggulan</th>
                    <th class="px-4 py-4 text-center text-xs uppercase tracking-widest font-bold" style="color: var(--emerald-dark)">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hampers as $item)
                    <tr style="border-bottom: 1px solid rgba(16,185,129,0.08)">
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg overflow-hidden flex-shrink-0 flex items-center justify-center"
                                     style="background: var(--emerald-pale)">
                                    @if($item->image_url)
                                        <img src="{{ $item->image_url }}" class="w-full h-full object-cover"
                                             onerror="this.parentElement.textContent='🎁'" />
                                    @else
                                        🎁
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold" style="color: var(--text)">{{ $item->name }}</p>
                                    <p class="text-xs truncate max-w-[160px]" style="color: var(--text-muted)">
                                        {{ Str::limit($item->description, 50) }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-medium"
                                  style="background: var(--emerald-pale); color: var(--emerald-dark)">
                                {{ $item->category }}
                            </span>
                        </td>
                        <td class="px-4 py-4 font-semibold" style="color: var(--gold)">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-4" style="color: var(--text)">{{ $item->stock }}</td>
                        <td class="px-4 py-4">
                            @if($item->is_featured)
                                <span style="color: var(--gold)" class="text-lg">✦</span>
                            @else
                                <span style="color: var(--text-muted)">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('hampers.edit', $item->id) }}"
                                   class="px-3 py-1 rounded-md text-xs font-medium transition-all"
                                   style="background: var(--emerald-pale); color: var(--emerald-dark); border: 1px solid var(--border-emerald)">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('hampers.destroy', $item->id) }}"
                                      onsubmit="return confirm('Yakin hapus hampers ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 rounded-md text-xs font-medium transition-all"
                                            style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-16 text-center" style="color: var(--text-muted)">
                            Belum ada produk. <a href="{{ route('hampers.create') }}" style="color: var(--emerald-dark)" class="font-semibold">Tambah sekarang</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-4">
            {{ $hampers->links() }}
        </div>
    </div>
</div>
@endsection