<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueItem extends Model
{
    protected $fillable = ['song_id', 'requested_by', 'status', 'votes'];

    public function song() {
        return $this->belongsTo(Song::class);
    }
}
