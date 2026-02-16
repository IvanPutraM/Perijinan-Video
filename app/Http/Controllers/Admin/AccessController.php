<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoAccess;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AccessController extends Controller
{
    public function index()
    {
        $requests = VideoAccess::with(['user','video'])
            ->where('status', 'pending')
            ->get();

        return view('admin.access.index', compact('requests'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'duration' => 'required|integer|min:1'
        ]);

        $access = VideoAccess::findOrFail($id);

        $start = now();
        $hours = (int) $request->duration;
        $end = now()->addHours($hours);

        $access->update([
            'status' => 'approved',
            'start_time' => $start,
            'end_time' => $end
        ]);

        return back();
    }
}
