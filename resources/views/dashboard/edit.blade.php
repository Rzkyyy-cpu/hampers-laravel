@extends('layouts.app')
@section('title', 'Edit Hampers')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-10">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('hampers.index') }}" class="btn-ghost text-sm">← Kembali</a>
        <h1 class="font-cinzel text-2xl font-bold" style="color: var(--gold)">Edit Hampers</h1>
    </div>

    <div class="bg-white rounded-2xl p-8" style="border: 1px solid var(--border-emerald)">
        @if($errors->any())
            <div class="alert-error mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('hampers.update', $hamper->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="input-label">Nama Hampers *</label>
                <input type="text" name="name" value="{{ old('name', $hamper->name) }}"
                       placeholder="Nama produk" class="input-field" required />
            </div>

            <div>
                <label class="input-label">Deskripsi</label>
                <textarea name="description" rows="3" placeholder="Deskripsi produk..."
                          class="input-field resize-none">{{ old('description', $hamper->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="input-label">Harga (Rp) *</label>
                    <input type="number" name="price" value="{{ old('price', $hamper->price) }}"
                           placeholder="150000" class="input-field" required min="0" />
                </div>
                <div>
                    <label class="input-label">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $hamper->stock) }}"
                           placeholder="50" class="input-field" min="0" />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="input-label">Kategori</label>
                    <select name="category" class="input-field">
                        @foreach(['Umum','Premium','Keluarga','Mini','Korporat','Anak'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $hamper->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="input-label">URL Gambar</label>
                    <input type="url" name="image_url" value="{{ old('image_url', $hamper->image_url) }}"
                           placeholder="https://..." class="input-field" />
                </div>
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_featured" id="is_featured" value="1"
                       class="w-4 h-4 accent-emerald-500"
                       {{ old('is_featured', $hamper->is_featured) ? 'checked' : '' }} />
                <label for="is_featured" class="input-label mb-0 cursor-pointer">Jadikan produk unggulan</label>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('hampers.index') }}" class="btn-ghost px-6 py-2">Batal</a>
                <button type="submit" class="btn-emerald px-6 py-2">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection