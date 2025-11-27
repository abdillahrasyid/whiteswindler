<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comic extends Model
{
    protected $fillable = ['title', 'slug', 'cover_image', 'pdf_path', 'description', 'published_at'];

    public function pages()
    {
        return $this->hasMany(ComicPage::class);
    }
}
