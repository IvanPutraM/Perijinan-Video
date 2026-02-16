<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\VideoAccess;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::with('videoAccesses')->get();

        return view('customer.videos.index', compact('videos'));
    }

    public function requestAccess(Request $request, Video $video)
    {
        $existing = VideoAccess::where('user_id', $request->user()->id)
            ->where('video_id', $video->id)
            ->whereIn('status', ['pending','approved'])
            ->first();

        if ($existing) {
            return back();
        }

        VideoAccess::create([
            'user_id' => $request->user()->id,
            'video_id' => $video->id,
            'status' => 'pending'
        ]);

        return back();
    }

    public function watch(Request $request, Video $video)
    {
        $access = VideoAccess::where('user_id', $request->user()->id)
            ->where('video_id', $video->id)
            ->where('status', 'approved')
            ->first();

        if (!$access) {
            return 'Akses belum disetujui.';
        }

        if (now()->lt($access->start_time) || now()->gt($access->end_time)) {
            return 'Waktu akses sudah habis.';
        }

        return view('customer.videos.watch', compact('video'));
    }
}
