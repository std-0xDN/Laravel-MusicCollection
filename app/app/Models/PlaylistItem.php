<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['playlist_id', 'album_id', 'song_id'])]
class PlaylistItem extends Model
{
    public function playlist(): BelongsTo { 
        return $this->belongsTo(Playlist::class);
    }
    public function album(): BelongsTo {
        return $this->belongsTo(Album::class);
    }
    public function song(): BelongsTo {
        return $this->belongsTo(Song::class);
    }
}
