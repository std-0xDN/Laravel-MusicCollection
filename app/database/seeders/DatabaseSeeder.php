<?php

namespace Database\Seeders;

use App\Jobs\FetchAlbumCoverJob;
use App\Jobs\FetchSongLyricsJob;
use App\Models\Album;
use App\Models\BackgroundTask;
use App\Models\Playlist;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@localhost.local'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user@localhost.local'],
            [
                'name' => 'Користувач',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $tagNames = ['Electronic', 'Drum & Bass', 'Pop Rock', 'Alternative', 'Indie'];
        $tags = [];
        foreach ($tagNames as $name) {
            $tags[$name] = Tag::firstOrCreate(['name' => $name]);
        }

        $catalog = [
            [
                'artist' => 'Avicii',
                'title' => 'True',
                'release_year' => 2013,
                'duration' => 47,
                'copies' => 5,
                'tags' => ['Electronic'],
                'songs' => [
                    ['title' => 'Wake Me Up', 'duration' => 4, 'lyrics' => null],
                    ['title' => 'You Make Me', 'duration' => 4, 'lyrics' => null],
                    ['title' => 'Hey Brother', 'duration' => 4, 'lyrics' => null],
                    ['title' => 'Addicted To You', 'duration' => 4, 'lyrics' => null],
                    ['title' => 'Liar Liar', 'duration' => 4, 'lyrics' => null],
                    ['title' => 'Hope There\'s Someone', 'duration' => 4, 'lyrics' => null],
                ],
            ],
            [
                'artist' => 'Avicii',
                'title' => 'Stories',
                'release_year' => 2015,
                'duration' => 55,
                'copies' => 3,
                'tags' => ['Electronic'],
                'songs' => [
                    ['title' => 'True Believer', 'duration' => 4, 'lyrics' => null],
                    ['title' => 'For a Better Day', 'duration' => 3, 'lyrics' => null],
                    ['title' => 'Broken Arrows', 'duration' => 3, 'lyrics' => null],
                    ['title' => 'City Lights', 'duration' => 3, 'lyrics' => null],
                    ['title' => 'Sunset Jesus', 'duration' => 3, 'lyrics' => null],
                ],
            ],
            [
                'artist' => 'Metrik',
                'title' => 'Awake',
                'release_year' => 2020,
                'duration' => 48,
                'copies' => 2,
                'tags' => ['Electronic', 'Drum & Bass'],
                'songs' => [
                    ['title' => 'Awake', 'duration' => 4, 'lyrics' => null],
                    ['title' => 'Setting Sun', 'duration' => 4, 'lyrics' => null],
                    ['title' => 'Synchronise', 'duration' => 5, 'lyrics' => null],
                    ['title' => 'Disconnection', 'duration' => 5, 'lyrics' => null],
                    ['title' => 'Overdrive', 'duration' => 5, 'lyrics' => null],
                ],
            ],
            [
                'artist' => 'Imagine Dragons',
                'title' => 'Night Visions',
                'release_year' => 2012,
                'duration' => 41,
                'copies' => 7,
                'tags' => ['Pop Rock', 'Alternative'],
                'songs' => [
                    ['title' => 'Radioactive', 'duration' => 3, 'lyrics' => null],
                    ['title' => 'Amsterdam', 'duration' => 3, 'lyrics' => null],
                    ['title' => "It\'s Time", 'duration' => 4, 'lyrics' => null],
                    ['title' => "Every Night", 'duration' => 4, 'lyrics' => null],
                ],
            ],
            [
                'artist' => 'Imagine Dragons',
                'title' => 'Evolve',
                'release_year' => 2017,
                'duration' => 39,
                'copies' => 4,
                'tags' => ['Pop Rock'],
                'songs' => [
                    ['title' => 'Believer', 'duration' => 3, 'lyrics' => null],
                    ['title' => 'Thunder', 'duration' => 3, 'lyrics' => null],
                    ['title' => 'Whatever It Takes', 'duration' => 3, 'lyrics' => null],
                ],
            ],
            [
                'artist' => 'OneRepublic',
                'title' => 'Native',
                'release_year' => 2013,
                'duration' => 51,
                'copies' => 6,
                'tags' => ['Pop Rock', 'Indie'],
                'songs' => [
                    ['title' => 'Counting Stars', 'duration' => 4, 'lyrics' => null],
                    ['title' => 'If I Lose Myself', 'duration' => 4, 'lyrics' => null],
                    ['title' => 'Love Runs Out', 'duration' => 4, 'lyrics' => null],
                ],
            ],
        ];

        $createdAlbums = [];

        foreach ($catalog as $item) {
            $album = Album::firstOrCreate(
                [
                    'artist' => $item['artist'],
                    'title' => $item['title'],
                ],
                [
                    'release_year' => $item['release_year'],
                    'duration' => $item['duration'],
                    'copies' => $item['copies'],
                ]
            );

            if ($album->wasRecentlyCreated && !$album->image_path) {
                $coverTask = BackgroundTask::create([
                    'type' => 'cover_search',
                    'target' => "{$album->artist} — {$album->title}",
                    'status' => 'queued',
                    'details' => 'Очікує виконання у черзі...',
                ]);

                FetchAlbumCoverJob::dispatch($album, $coverTask);
            }

            $tagIds = collect($item['tags'])->map(fn ($name) => $tags[$name]->id)->all();
            $album->tags()->syncWithoutDetaching($tagIds);

            foreach ($item['songs'] as $songData) {
                $song = $album->songs()->firstOrCreate(
                    ['title' => $songData['title']],
                    [
                        'duration' => $songData['duration'],
                        'lyrics' => $songData['lyrics'],
                    ]
                );

                if ($song->wasRecentlyCreated && blank($song->lyrics)) {
                    $lyricsTask = BackgroundTask::create([
                        'type' => 'lyrics_search',
                        'target' => "{$album->artist} — {$song->title}",
                        'status' => 'queued',
                        'details' => 'Очікує виконання у черзі...',
                    ]);

                    FetchSongLyricsJob::dispatch($song, $lyricsTask);
                }
            }

            $createdAlbums[] = $album;
        }
    }
}