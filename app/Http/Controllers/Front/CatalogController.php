<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::query();

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $items = $query->latest()->paginate(12)->withQueryString();

        $kategoriList = Item::select('kategori')->distinct()->pluck('kategori');

        return view('front.catalog.index', compact('items', 'kategoriList'));
    }
}
