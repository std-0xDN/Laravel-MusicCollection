<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSongRequest;
use App\Http\Requests\UpdateSongRequest;
use App\Jobs\FetchSongLyricsJob;
use App\Models\Album;
use App\Models\BackgroundTask;
use App\Models\Song;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SongController extends Controller
{
    public function show(Album $album, Song $song): View
    {
        $userPlaylists = auth()->user()?->playlists()->orderBy('name')->get() ?? collect();

        return view('songs.show', compact('album', 'song', 'userPlaylists'));
    }

    public function create(Album $album): View
    {
        return view('songs.create', compact('album'));
    }

    public function store(StoreSongRequest $request, Album $album): RedirectResponse
    {
        $song = $album->songs()->create($request->validated());

        if (blank($song->lyrics)) {
            $task = BackgroundTask::create([
                'type' => 'lyrics_search',
                'target' => "{$album->artist} — {$song->title}",
                'status' => 'queued',
                'details' => 'Очікує виконання у черзі...',
            ]);

            FetchSongLyricsJob::dispatch($song, $task);
        }

        return redirect()->route('albums.songs.show', [$album, $song])->with('status', 'Пісню створено!');
    }

    public function edit(Album $album, Song $song): View
    {
        return view('songs.edit', compact('album', 'song'));
    }

    public function update(UpdateSongRequest $request, Album $album, Song $song): RedirectResponse
    {
        $song->update($request->validated());

        return redirect()->route('albums.songs.show', [$album, $song])->with('status', 'Пісню успішно оновлено.');
    }

    public function destroy(Album $album, Song $song): RedirectResponse
    {
        $song->delete();

        return redirect()->route('albums.show', $album)->with('status', 'Пісню успішно видалено.');
    }
}