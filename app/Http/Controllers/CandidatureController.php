<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Ecole;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    // Afficher le formulaire de candidature
    public function create($ecole_id)
    {
        $ecole = Ecole::findOrFail($ecole_id);
        $filieres = Filiere::where('ecole_id', $ecole_id)->get();
        return view('candidatures.create', compact('ecole', 'filieres'));
    }

    // Enregistrer la candidature
    public function store(Request $request)
    {
        $request->validate([
            'ecole_id'      => 'required|exists:ecoles,id',
            'filiere_id'    => 'required|exists:filieres,id',
            'niveau_etudes' => 'required|string',
            'message'       => 'nullable|string|max:1000',
        ]);

        $existe = Candidature::where('user_id', Auth::id())
                             ->where('ecole_id', $request->ecole_id)
                             ->where('filiere_id', $request->filiere_id)
                             ->exists();

        if ($existe) {
            return redirect()->back()->with('error', 'Vous avez déjà postulé à cette filière.');
        }

        Candidature::create([
            'user_id'       => Auth::id(),
            'ecole_id'      => $request->ecole_id,
            'filiere_id'    => $request->filiere_id,
            'niveau_etudes' => $request->niveau_etudes,
            'message'       => $request->message,
            'statut'        => 'en_attente',
        ]);

        return redirect()->route('candidatures.mes')->with('success', 'Votre candidature a été envoyée avec succès !');
    }

    // Voir les candidatures de l'étudiant connecté
    public function mes()
    {
        $candidatures = Candidature::with(['ecole', 'filiere'])
                                   ->where('user_id', Auth::id())
                                   ->latest()
                                   ->get();
        return view('candidatures.mes', compact('candidatures'));
    }

    // ✅ Modifier une candidature
    public function edit(Candidature $candidature)
    {
        // Vérifier que c'est bien la candidature de l'étudiant connecté
        if ($candidature->user_id !== Auth::id()) {
            abort(403);
        }

        $ecole = $candidature->ecole;
        $filieres = Filiere::where('ecole_id', $ecole->id)->get();
        return view('candidatures.edit', compact('candidature', 'ecole', 'filieres'));
    }

    // ✅ Mettre à jour une candidature
    public function update(Request $request, Candidature $candidature)
    {
        if ($candidature->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'filiere_id'    => 'required|exists:filieres,id',
            'niveau_etudes' => 'required|string',
            'message'       => 'nullable|string|max:1000',
        ]);

        $candidature->update([
            'filiere_id'    => $request->filiere_id,
            'niveau_etudes' => $request->niveau_etudes,
            'message'       => $request->message,
        ]);

        return redirect()->route('candidatures.mes')
                         ->with('success', 'Candidature modifiée avec succès !');
    }

    // ✅ Supprimer une candidature
    public function destroy(Candidature $candidature)
    {
        if ($candidature->user_id !== Auth::id()) {
            abort(403);
        }

        $candidature->delete();

        return redirect()->route('candidatures.mes')
                         ->with('success', 'Candidature supprimée avec succès !');
    }
}