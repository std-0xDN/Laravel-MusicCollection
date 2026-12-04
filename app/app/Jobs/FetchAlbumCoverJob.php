<?php

namespace App\Jobs;

use App\Models\Album;
use App\Models\BackgroundTask;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FetchAlbumCoverJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 1;

    /**
     * Create a new job instance.
     */
    public function __construct(public Album $album, public BackgroundTask $task)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->task->update([
            'status' => 'processing',
            'details' => 'Пошук обкладинки...',
        ]);

        try {
            $response = Http::timeout(10)->get('https://itunes.apple.com/search', [
                'term' => "{$this->album->artist} {$this->album->title}",
                'entity' => 'album',
                'limit' => 1,
            ]);

            $artworkUrl = $response->successful()
                ? $response->json('results.0.artworkUrl100')
                : null;

            if (!$artworkUrl) {
                $this->task->update([
                    'status' => 'not_found',
                    'details' => 'Обкладинку в каталозі iTunes не знайдено.',
                ]);
                return;
            }

            $highResUrl = str_replace('100x100bb', '600x600bb', $artworkUrl);
            $imageResponse = Http::timeout(15)->get($highResUrl);

            if ($imageResponse->successful()) {
                $path = 'albums/' . Str::random(20) . '.jpg';
                Storage::disk('public')->put($path, $imageResponse->body());

                $this->album->update(['image_path' => $path]);

                $this->task->update([
                    'status' => 'completed',
                    'details' => 'Обкладинку успішно завантажено та збережено.',
                ]);
            } else {
                $this->task->update([
                    'status' => 'failed',
                    'details' => 'Не вдалося завантажити файл зображення.',
                ]);
            }
        } catch (\Throwable $e) {
            $this->task->update([
                'status' => 'failed',
                'details' => 'Помилка запиту: ' . Str::limit($e->getMessage(), 120),
            ]);
        }
    }
}
