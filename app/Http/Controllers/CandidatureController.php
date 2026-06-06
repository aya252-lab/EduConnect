<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Ecole;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    // ==========================================
    // (Etudiant)
    // ==========================================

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

    // Supprimer une candidature
    public function destroy(Candidature $candidature)
    {
        if ($candidature->user_id !== Auth::id()) {
            abort(403);
        }

        $candidature->delete();
        return redirect()->route('candidatures.mes')->with('success', 'Candidature supprimée !');
    }


    // ==========================================
  
    // ==========================================

 
    public function indexAdmin(Request $request)
    {
        $statut = $request->get('statut');
        $query = Candidature::with(['user', 'filiere', 'ecole']);

        if (in_array($statut, ['en_attente', 'acceptee', 'refusee'])) {
            $query->where('statut', $statut);
        }

        
        $candidatures = $query->latest()->paginate(10);

        
        $total = Candidature::count();
        $enAttente = Candidature::where('statut', 'en_attente')->count();
        $acceptees = Candidature::where('statut', 'acceptee')->count();
        $refusees = Candidature::where('statut', 'refusee')->count();

        
        return view('admin.candidatures.index', compact('candidatures', 'total', 'enAttente', 'acceptees', 'refusees'));
    }

    public function accepter($id)
    {
        $candidature = Candidature::findOrFail($id);
        $candidature->update(['statut' => 'acceptee']);

        return back()->with('success', 'La candidature a été acceptée !');
    }

    // رفض الترشيح
    public function refuser(Request $request, $id)
    {
        $request->validate([
            'message_refus' => 'required|string|max:1000'
        ]);

        $candidature = Candidature::findOrFail($id);
        $candidature->update([
            'statut' => 'refusee',
            'message' => $request->message_refus 
        ]);

        return back()->with('success', 'La candidature a été refusée.');
    }

    // وضع في الانتظار
    public function attente($id)
    {
        $candidature = Candidature::findOrFail($id);
        $candidature->update(['statut' => 'en_attente']);

        return back()->with('success', 'La candidature a été mise en attente.');
    }
}