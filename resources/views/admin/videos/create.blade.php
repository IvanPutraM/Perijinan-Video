<h1>Tambah Video</h1>

<form action="{{ route('admin.videos.store') }}" method="POST">
    @csrf

    <label>Judul:</label>
    <input type="text" name="title"><br><br>

    <label>Deskripsi:</label>
    <textarea name="description"></textarea><br><br>

    <label>Video URL:</label>
    <input type="text" name="video_url"><br><br>

    <button type="submit">Simpan</button>
</form>
