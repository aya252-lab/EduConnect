<?php

namespace App\Http\Controllers;

use App\Models\Sauvegarde;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SauvegardeController extends Controller
{
    /**
     * Ajouter ou retirer une filière des favoris
     */
    public function toggle($filiere_id)
    {
        $filiere = Filiere::findOrFail($filiere_id);

        $existant = Sauvegarde::where('user_id', Auth::id())
            ->where('filiere_id', $filiere_id)
            ->first();

        if ($existant) {
            $existant->delete();
            $message = '💔 Filière retirée de vos favoris.';
        } else {
            Sauvegarde::create([
                'user_id'    => Auth::id(),
                'filiere_id' => $filiere_id,
            ]);
            $message = '❤️ Filière ajoutée à vos favoris !';
        }

        return back()->with('success', $message);
    }

    /**
     * Afficher les favoris de l'étudiant
     */
    public function index()
    {
        $sauvegardes = Sauvegarde::with(['filiere.ecole'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('sauvegardes.index', compact('sauvegardes'));
    }
}