<h1>Admin Dashboard</h1>

<p>Selamat datang, {{ auth()->user()->name }}</p>

<hr>

<a href="{{ route('admin.videos.index') }}">Kelola Video</a><br><br>
<a href="{{ route('admin.access.index') }}">Lihat Request Akses</a>
