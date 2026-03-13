<?php

namespace App\Http\Controllers;

use App\Models\Hampers;
use Illuminate\Http\Request;

class HampersController extends Controller
{
    public function index()
    {
        $data       = Hampers::latest()->paginate(10);
        $totalStok  = Hampers::sum('stock');
        $featured   = Hampers::where('is_featured', true)->count();
        $categories = Hampers::distinct()->pluck('category')->count();

        return view('dashboard.index', [
            'hampers'    => $data,
            'totalStok'  => $totalStok,
            'featured'   => $featured,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        return view('dashboard.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image_url'   => 'nullable|url',
            'category'    => 'required|string',
        ]);

        Hampers::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'image_url'   => $request->image_url,
            'category'    => $request->category,
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('hampers.index')
            ->with('success', 'Hampers berhasil ditambahkan!');
    }

    public function edit(Hampers $hamper)
    {
        return view('dashboard.edit', ['hamper' => $hamper]);
    }

    public function update(Request $request, Hampers $hamper)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image_url'   => 'nullable|url',
            'category'    => 'required|string',
        ]);

        $hamper->update([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'image_url'   => $request->image_url,
            'category'    => $request->category,
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('hampers.index')
            ->with('success', 'Hampers berhasil diperbarui!');
    }

    public function destroy(Hampers $hamper)
    {
        $hamper->delete();

        return redirect()->route('hampers.index')
            ->with('success', 'Hampers berhasil dihapus!');
    }
}