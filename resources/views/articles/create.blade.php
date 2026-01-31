<!DOCTYPE html>
<html>
<head>
    <title>Tambah Artikel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Tambah Artikel Baru</h1>
        
        <form action="{{ route('articles.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="title">Judul Artikel</label>
                <input type="text" id="title" name="title" required>
            </div>

            <div class="form-group">
                <label for="content">Isi Artikel</label>
                <textarea id="content" name="content" rows="6" required></textarea>
            </div>

            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>