<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ReelController extends Controller
{
    public function index()
    {
        return view('dashboard.settings.reels', [
            'reels' => Reel::latest('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:100',
            'video' => 'required|file|mimetypes:video/mp4,video/webm|max:' . Reel::MAX_SIZE_KB,
        ]);

        // Lock so that two uploads at the same moment cannot both pass the count check.
        return Cache::lock('reel-upload', 60)->block(10, function () use ($request) {
            if (Reel::count() >= Reel::MAX_REELS) {
                return back()->with('error', 'Limit of ' . Reel::MAX_REELS . ' videos reached. Delete one first.');
            }

            $path = $request->file('video')->store('reels', 'public');

            if ($path === false) {
                return back()->with('error', 'The video could not be saved. Please try again.');
            }

            Reel::create(['title' => $request->input('title'), 'video_path' => $path]);

            return back()->with('success', 'Video uploaded.');
        });
    }

    public function destroy(Reel $reel)
    {
        Storage::disk('public')->delete($reel->video_path);
        $reel->delete();

        return back()->with('success', 'Video deleted.');
    }
}
