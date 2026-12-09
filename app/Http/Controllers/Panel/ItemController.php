<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StaffLog;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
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
            $validated['gambar'] = $this->simpanGambar($request->file('gambar'));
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
            $this->hapusGambar($item->gambar);
            $validated['gambar'] = $this->simpanGambar($request->file('gambar'));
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
        if ($item->bookingItems()->exists()) {
            return redirect()->route('panel.items.index')
                ->with('error', "Item \"{$item->nama}\" tidak dapat dihapus karena sudah pernah dipakai di booking. Atur stok menjadi 0 jika tidak ingin disewakan lagi.");
        }

        $nama   = $item->nama;
        $id     = $item->id;
        $gambar = $item->gambar;

        $item->delete();
        $this->hapusGambar($gambar); // hapus file hanya setelah data berhasil terhapus

        StaffLog::record('hapus_item', "Menghapus item: {$nama} (ID: {$id})");

        return redirect()->route('panel.items.index')
            ->with('success', "Item \"{$nama}\" berhasil dihapus.");
    }

    private function simpanGambar(UploadedFile $file): string
    {
        $folder = public_path('images/uploads');

        if (! is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $nama = Str::random(40) . '.' . $file->extension();
        $file->move($folder, $nama);

        return 'images/uploads/' . $nama;
    }

    private function hapusGambar(?string $path): void
    {
        if (! $path) {
            return;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'images/uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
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
