<?php

namespace App\Http\Controllers;

use App\Models\Hampers;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Hampers::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $hampers    = $query->latest()->paginate(12);
        $categories = ['Premium', 'Keluarga', 'Mini', 'Korporat', 'Anak'];

        return view('catalog.index', compact('hampers', 'categories'));
    }
}