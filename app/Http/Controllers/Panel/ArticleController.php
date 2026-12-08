<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\StaffLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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
            $validated['gambar'] = $request->file('gambar')->store('articles', 'public');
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
            if ($article->gambar && ! str_starts_with(ltrim($article->gambar, '/'), 'images/')) {
                Storage::disk('public')->delete($article->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('articles', 'public');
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

        if ($article->gambar && ! str_starts_with(ltrim($article->gambar, '/'), 'images/')) {
            Storage::disk('public')->delete($article->gambar);
        }

        $article->delete();

        StaffLog::record('hapus_artikel', "Menghapus artikel: \"{$judul}\" (ID: {$id})");

        return redirect()->route('panel.articles.index')
            ->with('success', "Artikel \"{$judul}\" berhasil dihapus.");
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
