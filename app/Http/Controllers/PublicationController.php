<?php

namespace App\Http\Controllers;

use App\Models\Publication;

class PublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::visible()->ordered()->get();
        return view('publications.index', compact('publications'));
    }
}