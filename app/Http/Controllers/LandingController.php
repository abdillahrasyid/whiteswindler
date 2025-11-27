<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Comic;
use App\Models\Webinar;
use App\Models\Article;

class LandingController extends Controller
{
    public function index()
    {
        $comics = Comic::latest()->take(3)->get();
        $webinars = Webinar::where('scheduled_at', '>', now())->orderBy('scheduled_at')->take(1)->get();
        $articles = Article::latest()->take(4)->get();

        return view('landing', compact('comics', 'webinars', 'articles'));
    }
}
