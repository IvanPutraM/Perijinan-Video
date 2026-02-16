<h1>Daftar Video</h1>

<a href="{{ route('admin.videos.create') }}">Tambah Video</a>

<table border="1">
    <tr>
        <th>Judul</th>
        <th>URL</th>
    </tr>

    @foreach($videos as $video)
        <tr>
            <td>{{ $video->title }}</td>
            <td>{{ $video->video_url }}</td>
        </tr>
    @endforeach
</table>
