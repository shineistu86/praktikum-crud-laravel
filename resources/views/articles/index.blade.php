<!DOCTYPE html>
<html>
<head>
    <title>Daftar Artikel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Daftar Artikel</h1>
        <a href="{{ route('articles.create') }}" class="btn">Tambah Artikel</a>

        @forelse ($articles as $article)
            <div class="article-card">
                <h2 class="article-title">{{ $article->title }}</h2>
                <div class="article-meta">Dibuat pada {{ $article->created_at->format('d M Y') }}</div>
                <p class="article-excerpt">{{ $article->content }}</p>

                <div class="article-actions">
                    <a href="{{ route('articles.edit', $article->id) }}" class="btn-edit">Edit</a>
                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display: inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p>Belum ada artikel</p>
        @endforelse
    </div>
</body>
</html>