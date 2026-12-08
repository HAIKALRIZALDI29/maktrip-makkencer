<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StaffLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::latest()->paginate(15);
        return view('panel.items.index', compact('items'));
    }

    public function create()
    {
        return view('panel.items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'kategori'    => 'required|string|max:255',
            'jenis'       => 'required|in:alat,glamping',
            'deskripsi'   => 'nullable|string',
            'stok_total'  => 'required|integer|min:0',
            'tarif_harian'=> 'required|integer|min:0',
            'gambar'      => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($request->nama);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('items', 'public');
        }

        $item = Item::create($validated);

        StaffLog::record('tambah_item', "Menambahkan item: {$item->nama} (ID: {$item->id})");

        return redirect()->route('panel.items.index')
            ->with('success', "Item \"{$item->nama}\" berhasil ditambahkan.");
    }

    public function edit(Item $item)
    {
        return view('panel.items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'kategori'    => 'required|string|max:255',
            'jenis'       => 'required|in:alat,glamping',
            'deskripsi'   => 'nullable|string',
            'stok_total'  => 'required|integer|min:0',
            'tarif_harian'=> 'required|integer|min:0',
            'gambar'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($item->gambar && ! str_starts_with(ltrim($item->gambar, '/'), 'images/')) {
                Storage::disk('public')->delete($item->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('items', 'public');
        }

        // Re-generate slug only if name changed
        if ($request->nama !== $item->nama) {
            $validated['slug'] = $this->generateUniqueSlug($request->nama, $item->id);
        }

        $item->update($validated);

        StaffLog::record('edit_item', "Mengedit item: {$item->nama} (ID: {$item->id})");

        return redirect()->route('panel.items.index')
            ->with('success', "Item \"{$item->nama}\" berhasil diperbarui.");
    }

    public function destroy(Item $item)
    {
        $nama = $item->nama;
        $id   = $item->id;

        if ($item->gambar && ! str_starts_with(ltrim($item->gambar, '/'), 'images/')) {
            Storage::disk('public')->delete($item->gambar);
        }

        $item->delete();

        StaffLog::record('hapus_item', "Menghapus item: {$nama} (ID: {$id})");

        return redirect()->route('panel.items.index')
            ->with('success', "Item \"{$nama}\" berhasil dihapus.");
    }

    private function generateUniqueSlug(string $nama, ?int $excludeId = null): string
    {
        $slug = Str::slug($nama);
        $original = $slug;
        $count = 1;

        while (true) {
            $query = Item::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
            if (!$query->exists()) {
                break;
            }
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }
}
