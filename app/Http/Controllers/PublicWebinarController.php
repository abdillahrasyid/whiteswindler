<?php

namespace App\Http\Controllers;

use App\Models\Webinar;
use Illuminate\Http\Request;

class PublicWebinarController extends Controller
{
    public function show(Webinar $webinar)
    {
        return view('webinars.show', compact('webinar'));
    }
}
