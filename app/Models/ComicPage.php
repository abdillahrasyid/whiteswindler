<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComicPage extends Model
{
    protected $fillable = ['comic_id', 'image_path', 'page_number'];

    public function comic()
    {
        return $this->belongsTo(Comic::class);
    }
}
