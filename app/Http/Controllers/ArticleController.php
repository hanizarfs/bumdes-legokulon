<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $artikels = Article::latest()->paginate(10);
        return view('pages.admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('pages.admin.artikel.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
            'gambar' => 'nullable|image|max:2048',
        ]);

        // dd($validated);


        //upload image
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('articles', 'public');
        }

        $validated['slug'] = Str::slug($validated['judul']);

        // Cek data yang dikirimkan
        Article::create($validated);

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function show($slug)
    {
        // Ambil artikel berdasarkan slug
        $artikel = Article::where('slug', $slug)->firstOrFail();

        return view('pages.admin.artikel.show', compact('artikel'));
    }

    public function edit(string $id)
    {
        $article = Article::findOrFail($id);

        return view('pages.admin.artikel.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $artikel = Article::findOrFail($id); // ini penting!

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($artikel->gambar) {
                Storage::disk('public')->delete($artikel->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('articles', 'public');
        }

        $validated['slug'] = Str::slug($validated['judul']);
        $artikel->update($validated);

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy($id)
    {

        $artikel = Article::findOrFail($id);

        if ($artikel->gambar) {
            Storage::disk('public')->delete($artikel->gambar);
        }

        $artikel->delete();

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
