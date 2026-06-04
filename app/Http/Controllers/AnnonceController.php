<?php

namespace App\Http\Controllers;

use App\Models\Annonce;

class AnnonceController extends Controller
{
    public function index()
    {
        $annonces = Annonce::where('active', true)
                          ->latest()
                          ->paginate(10);

        return view('annonces.index', compact('annonces'));
    }
}