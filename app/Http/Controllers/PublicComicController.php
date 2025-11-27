<?php

namespace App\Http\Controllers;

use App\Models\Comic;
use Illuminate\Http\Request;

class PublicComicController extends Controller
{
    public function show(Comic $comic)
    {
        return view('comics.show', compact('comic'));
    }
}
