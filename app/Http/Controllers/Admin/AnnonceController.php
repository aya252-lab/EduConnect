<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnonceController extends Controller
{
    // Liste des annonces
    public function index()
    {
        $annonces = Annonce::latest()->paginate(10);
        return view('admin.annonces.index', compact('annonces'));
    }

    // Formulaire création
    public function create()
    {
        return view('admin.annonces.create');
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'titre'   => 'required|string|max:255',
            'contenu' => 'required|string',
            'type'    => 'required|in:info,urgent,evenement',
        ]);

        Annonce::create([
            'user_id' => Auth::id(),
            'titre'   => $request->titre,
            'contenu' => $request->contenu,
            'type'    => $request->type,
            'active'  => true,
        ]);

        return redirect()->route('admin.annonces.index')
                         ->with('success', '✅ Annonce publiée !');
    }

    // Activer / Désactiver
    public function toggle(Annonce $annonce)
    {
        $annonce->update(['active' => !$annonce->active]);
        return back()->with('success', 'Statut modifié !');
    }

    // Supprimer
    public function destroy(Annonce $annonce)
    {
        $annonce->delete();
        return back()->with('success', '🗑️ Annonce supprimée !');
    }
}