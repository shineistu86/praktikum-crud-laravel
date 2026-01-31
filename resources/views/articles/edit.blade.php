<!DOCTYPE html>
<html>
<head>
    <title>Edit Artikel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Edit Artikel</h1>
        
        <form action="{{ route('articles.update', $article->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Judul Artikel</label>
                <input type="text" id="title" name="title" value="{{ $article->title }}" required>
            </div>

            <div class="form-group">
                <label for="content">Isi Artikel</label>
                <textarea id="content" name="content" rows="6" required>{{ $article->content }}</textarea>
            </div>

            <button type="submit" class="btn">Update</button>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>