<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\StaffLog;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('author')->latest()->paginate(15);
        return view('panel.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('panel.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'  => 'required|string|max:255',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['slug']    = $this->generateUniqueSlug($request->judul);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->simpanGambar($request->file('gambar'));
        }

        $article = Article::create($validated);

        StaffLog::record('tambah_artikel', "Menambahkan artikel: \"{$article->judul}\" (ID: {$article->id})");

        return redirect()->route('panel.articles.index')
            ->with('success', "Artikel \"{$article->judul}\" berhasil ditambahkan.");
    }

    public function edit(Article $article)
    {
        return view('panel.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'judul'  => 'required|string|max:255',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($article->gambar);
            $validated['gambar'] = $this->simpanGambar($request->file('gambar'));
        }

        if ($request->judul !== $article->judul) {
            $validated['slug'] = $this->generateUniqueSlug($request->judul, $article->id);
        }

        $article->update($validated);

        StaffLog::record('edit_artikel', "Mengedit artikel: \"{$article->judul}\" (ID: {$article->id})");

        return redirect()->route('panel.articles.index')
            ->with('success', "Artikel \"{$article->judul}\" berhasil diperbarui.");
    }

    public function destroy(Article $article)
    {
        $judul = $article->judul;
        $id    = $article->id;

        $this->hapusGambar($article->gambar);

        $article->delete();

        StaffLog::record('hapus_artikel', "Menghapus artikel: \"{$judul}\" (ID: {$id})");

        return redirect()->route('panel.articles.index')
            ->with('success', "Artikel \"{$judul}\" berhasil dihapus.");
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

    private function generateUniqueSlug(string $judul, ?int $excludeId = null): string
    {
        $slug = Str::slug($judul);
        $original = $slug;
        $count = 1;

        while (true) {
            $query = Article::where('slug', $slug);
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
