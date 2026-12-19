<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reel extends Model
{
    /** The server cannot hold more videos than this. */
    public const MAX_REELS = 10;

    /** Per-video limit in kilobytes (20 MB). */
    public const MAX_SIZE_KB = 20480;

    protected $fillable = ['title', 'video_path'];
}
