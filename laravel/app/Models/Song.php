<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $fillable = ['title', 'artist', 'spotify_id', 'duration', 'cover_url', 'source'];

    public function queues() {
        return $this->hasMany(QueueItem::class);
    }

    public function playlists() {
        return $this->belongsToMany(Playlist::class, 'playlist_song');
    }
}

