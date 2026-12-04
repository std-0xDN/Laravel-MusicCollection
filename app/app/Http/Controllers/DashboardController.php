<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\BackgroundTask;
use App\Models\Like;
use App\Models\Playlist;
use App\Models\Song;
use App\Models\Tag;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'stats' => [
                'albums' => Album::count(),
                'songs' => Song::count(),
                'tags' => Tag::count(),
                'playlists' => Playlist::count(),
                'likes' => Like::count(),
                'users' => User::count(),
            ],
            'latestAlbums' => Album::latest()->take(10)->get(),
            'latestTasks' => BackgroundTask::latest()->take(10)->get(),
        ]);
    }
}