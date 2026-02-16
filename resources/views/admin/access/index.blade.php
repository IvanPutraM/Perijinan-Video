<h1>Daftar Request Akses</h1>

<table border="1">
    <tr>
        <th>User</th>
        <th>Video</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($requests as $request)
        <tr>
            <td>{{ $request->user->name }}</td>
            <td>{{ $request->video->title }}</td>
            <td>{{ $request->status }}</td>
            <td>
                <form action="{{ route('admin.access.approve', $request->id) }}" method="POST">
                    @csrf
                    <input type="number" name="duration" placeholder="Durasi (jam)" required>
                    <button type="submit">Approve</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
