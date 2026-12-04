<?php

namespace App\Jobs;

use App\Models\BackgroundTask;
use App\Models\Song;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FetchSongLyricsJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 1;

    /**
     * Create a new job instance.
     */
    public function __construct(public Song $song, public BackgroundTask $task)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->song->loadMissing('album');

        $this->task->update([
            'status' => 'processing',
            'details' => 'Пошук тексту пісні...',
        ]);

        try {
            $response = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'MusicCollectionApp/1.0'])
                ->get('https://lrclib.net/api/search', [
                    'artist_name' => $this->song->album->artist,
                    'track_name' => $this->song->title,
                ]);

            $results = $response->successful() ? $response->json() : [];
            $match = collect($results)->first(fn ($item) => !empty($item['plainLyrics']));

            if (!$match) {
                $this->task->update([
                    'status' => 'not_found',
                    'details' => 'Текст пісні не знайдено.',
                ]);
                return;
            }

            $this->song->update([
                'lyrics' => $match['plainLyrics'],
            ]);

            $this->task->update([
                'status' => 'completed',
                'details' => 'Текст пісні знайдено та додано.',
            ]);
        } catch (\Throwable $e) {
            $this->task->update([
                'status' => 'failed',
                'details' => 'Помилка запиту: ' . Str::limit($e->getMessage(), 120),
            ]);
        }
    }
}
