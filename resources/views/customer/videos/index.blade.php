<h1>Daftar Video</h1>

<table border="1">
    <tr>
        <th>Judul</th>
        <th>Aksi</th>
    </tr>

    @foreach($videos as $video)
        <tr>
            <td>{{ $video->title }}</td>
            <td>

                @php
                    $access = $video->videoAccesses
                        ->where('user_id', auth()->id())
                        ->first();
                @endphp

                @if(!$access)
                    <form action="{{ route('customer.videos.request', $video->id) }}" method="POST">
                        @csrf
                        <button type="submit">Request Akses</button>
                    </form>

                @elseif($access->status === 'pending')
                    <span>Menunggu Persetujuan</span>

                @elseif($access->status === 'approved'
                    && now()->between($access->start_time, $access->end_time))

                    <a href="{{ route('customer.videos.watch', $video->id) }}">
                        Watch
                    </a>

                @else
                    <span>Akses Habis</span>
                @endif

            </td>
        </tr>
    @endforeach
</table>
