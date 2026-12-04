<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlbumRequest;
use App\Http\Requests\UpdateAlbumRequest;
use App\Jobs\FetchAlbumCoverJob;
use App\Models\Album;
use App\Models\Tag;
use App\Models\BackgroundTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function index(Request $request): View
    {
        $allowedSorts = ['id', 'artist', 'release_year', 'duration'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'id';
        $direction = in_array($request->query('direction'), ['asc', 'desc'], true) ? $request->query('direction') : 'desc';

        $albums = Album::with('tags')
            ->withCount('songs')
            ->search($request->query('q'))
            ->orderBy($sort, $direction)
            ->get();

        $tags = Tag::withCount('albums')->orderBy('name')->get();

        return view('albums.index', compact('albums', 'tags'));
    }

    public function create(): View
    {
        return view('albums.create');
    }

    public function store(StoreAlbumRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('albums', 'public');
        }

        $album = Album::create($data);

        if (!$album->image_path) {
            $task = BackgroundTask::create([
                'type' => 'cover_search',
                'target' => "{$album->artist} — {$album->title}",
                'status' => 'queued',
                'details' => 'Очікує виконання у черзі...',
            ]);

            FetchAlbumCoverJob::dispatch($album, $task);
        }

        return redirect()->route('albums.show', $album)->with('status', 'Альбом створено!');
    }

    public function show(Album $album, Request $request): View
    {
        $album->load('tags');
        $songs = $album->songs()->search($request->query('q'))->get();
        $allTags = Tag::orderBy('name')->get();
        $userPlaylists = auth()->user()?->playlists()->orderBy('name')->get() ?? collect();

        return view('albums.show', compact('album', 'songs', 'allTags', 'userPlaylists'));
    }

    public function edit(Album $album): View
    {
        return view('albums.edit', compact('album'));
    }

    public function update(UpdateAlbumRequest $request, Album $album): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($album->image_path) {
                Storage::disk('public')->delete($album->image_path);
            }
            $data['image_path'] = $request->file('image')->store('albums', 'public');
        }

        $album->update($data);

        return redirect()->route('albums.show', $album)->with('status', 'Альбом успішно оновлено!');
    }

    public function destroy(Album $album): RedirectResponse
    {
        if ($album->image_path) {
            Storage::disk('public')->delete($album->image_path);
        }

        $album->delete();

        return redirect()->route('albums.index')->with('status', 'Альбом успішно видалено!');
    }

    public function random(): RedirectResponse
    {
        $album = Album::inRandomOrder()->first();

        if (!$album) {
            return redirect()->route('home')->with('error', 'Альбоми відсутні!');
        }

        return redirect()->route('albums.show', $album);
    }

    public function addTag(Request $request, Album $album): RedirectResponse
    {
        $request->validate(['tag_id' => ['required', 'exists:tags,id']]);

        if ($album->tags()->where('tag_id', $request->tag_id)->exists()) {
            return back()->with('error', 'Цей тег вже існує в цьому альбомі!');
        }

        $album->tags()->attach($request->tag_id);

        return back()->with('status', 'Тег успішно додано до альбому!');
    }

    public function removeTag(Album $album, Tag $tag): RedirectResponse
    {
        $album->tags()->detach($tag->id);

        return back()->with('status', 'Тег успішно видалено з альбому!');
    }
}