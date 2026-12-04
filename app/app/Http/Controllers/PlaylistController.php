<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlaylistRequest;
use App\Http\Requests\UpdatePlaylistRequest;
use App\Models\Album;
use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PlaylistController extends Controller
{
    public function index(): View
    {
        $playlists = Playlist::with('user')->withCount('likes')->latest()->get();
        $likedIds = auth()->user()?->likes()->pluck('playlist_id')->all() ?? [];

        return view('playlists.index', compact('playlists', 'likedIds'));
    }

    public function create(): View
    {
        return view('playlists.create');
    }

    public function store(StorePlaylistRequest $request): RedirectResponse
    {
        $playlist = $request->user()->playlists()->create($request->validated());

        return redirect()->route('playlists.show', $playlist)->with('status', 'Плейлист успішно створено.');
    }

    public function show(Playlist $playlist): View
    {
        $playlist->load(['user', 'playlistItems.album', 'playlistItems.song.album']);
        $albumItems = $playlist->playlistItems->whereNotNull('album_id');
        $songItems = $playlist->playlistItems->whereNotNull('song_id');

        return view('playlists.show', compact('playlist', 'albumItems', 'songItems'));
    }

    public function edit(Playlist $playlist): View
    {
        Gate::authorize('manage-playlist', $playlist);

        return view('playlists.edit', compact('playlist'));
    }

    public function update(UpdatePlaylistRequest $request, Playlist $playlist): RedirectResponse
    {
        $playlist->update($request->validated());

        return redirect()->route('playlists.show', $playlist)->with('status', 'Плейлист успішно оновлено.');
    }

    public function destroy(Playlist $playlist): RedirectResponse
    {
        Gate::authorize('manage-playlist', $playlist);
        $playlist->delete();

        return redirect()->route('playlists.index')->with('status', 'Плейлист успішно видалено.');
    }

    public function toggleLike(Playlist $playlist): RedirectResponse
    {
        $like = $playlist->likes()->where('user_id', auth()->id())->first();

        if ($like) {
            $like->delete();
            return back()->with('status', 'Вподобання прибрано.');
        }

        $playlist->likes()->create(['user_id' => auth()->id()]);
        return back()->with('status', 'Плейлист вподобано!');
    }

    public function addAlbum(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'playlist_id' => ['required', 'exists:playlists,id'],
            'album_id' => ['required', 'exists:albums,id'],
        ]);

        $playlist = Playlist::findOrFail($data['playlist_id']);
        Gate::authorize('manage-playlist', $playlist);

        if ($playlist->playlistItems()->where('album_id', $data['album_id'])->exists()) {
            return back()->with('error', 'Цей альбом вже є в плейлисті!');
        }

        $playlist->playlistItems()->create(['album_id' => $data['album_id']]);
        return back()->with('status', 'Альбом додано до плейлисту!');
    }

    public function removeAlbum(Playlist $playlist, Album $album): RedirectResponse
    {
        Gate::authorize('manage-playlist', $playlist);
        $playlist->playlistItems()->where('album_id', $album->id)->delete();

        return back()->with('status', 'Альбом видалено з плейлисту!');
    }

    public function addSong(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'playlist_id' => ['required', 'exists:playlists,id'],
            'song_id' => ['required', 'exists:songs,id'],
        ]);

        $playlist = Playlist::findOrFail($data['playlist_id']);
        Gate::authorize('manage-playlist', $playlist);

        if ($playlist->playlistItems()->where('song_id', $data['song_id'])->exists()) {
            return back()->with('error', 'Ця пісня вже є в плейлисті!');
        }

        $playlist->playlistItems()->create(['song_id' => $data['song_id']]);
        return back()->with('status', 'Пісню додано до плейлисту!');
    }

    public function removeSong(Playlist $playlist, Song $song): RedirectResponse
    {
        Gate::authorize('manage-playlist', $playlist);
        $playlist->playlistItems()->where('song_id', $song->id)->delete();

        return back()->with('status', 'Пісню видалено з плейлисту!');
    }

    public function liked(): View
    {
        $playlists = auth()->user()
            ->likedPlaylists()
            ->with('user')
            ->withCount(['likes', 'playlistItems'])
            ->orderByPivot('created_at', 'desc')
            ->get();

        return view('playlists.liked', compact('playlists'));
    }
}