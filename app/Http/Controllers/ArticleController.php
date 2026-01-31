<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    // READ: Menampilkan daftar artikel
    public function index() {
        $articles = Article::all();
        return view('articles.index', compact('articles'));
    }

    // CREATE: Form tambah
    public function create() {
        return view('articles.create');
    }

    // STORE: Simpan data ke database
    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Article::create($request->all());

        return redirect()->route('articles.index')
                         ->with('success', 'Artikel berhasil ditambahkan');
    }

    // EDIT: Form ubah
    public function edit($id) {
        $article = Article::find($id);
        return view('articles.edit', compact('article'));
    }

    // UPDATE: Proses ubah data
    public function update(Request $request, $id) {
        $article = Article::find($id);
        $article->update($request->all());
        return redirect('/articles');
    }

    // DELETE: Hapus data
    public function destroy($id) {
        $article = Article::find($id);
        $article->delete();
        return redirect('/articles');
    }
}