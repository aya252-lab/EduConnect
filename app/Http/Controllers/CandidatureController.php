<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Ecole;
use App\Models\Filiere;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    /**
     * Dashboard étudiant
     */
    public function dashboard()
    {
        $candidatures = Candidature::where('user_id', Auth::id())
            ->with(['ecole', 'filiere'])
            ->latest()
            ->get();

        return view('dashboard', compact('candidatures'));
    }

    /**
     * Mes candidatures (route: candidatures.mes)
     */
    public function mes()
    {
        $candidatures = Candidature::where('user_id', Auth::id())
            ->with(['ecole', 'filiere'])
            ->latest()
            ->get();

        return view('candidatures.mes', compact('candidatures'));
    }

    /**
     * Formulaire de création (route: candidatures.create)
     */
    public function create($ecole_id)
    {
        $ecole    = Ecole::findOrFail($ecole_id);
        $filieres = Filiere::where('ecole_id', $ecole_id)->where('active', true)->get();

        return view('candidatures.create', compact('ecole', 'filieres'));
    }

    /**
     * Enregistrer une nouvelle candidature (route: candidatures.store)
     */
    public function store(Request $request)
    {
        $request->validate([
            'ecole_id'          => 'required|exists:ecoles,id',
            'filiere_id'        => 'required|exists:filieres,id',
            'message'           => 'nullable|string|max:2000',
            'test_langue'       => 'nullable|string|max:50',
            'score_langue'      => 'nullable|string|max:50',
            'source_financement'=> 'nullable|string|max:100',
            'budget_annuel'     => 'nullable|string|max:100',
            'besoin_bourse'     => 'nullable|in:oui,non',
            'document'          => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $data = $request->only([
            'ecole_id', 'filiere_id', 'message', 'test_langue',
            'score_langue', 'source_financement', 'budget_annuel', 'besoin_bourse',
        ]);

        $data['user_id'] = Auth::id();
        $data['statut']  = 'en_attente';

        if ($request->hasFile('document')) {
            $data['document'] = $request->file('document')->store('documents', 'public');
        }

        Candidature::create($data);

        return redirect()->route('candidatures.mes')
            ->with('success', '✅ Candidature envoyée avec succès !');
    }

    /**
     * Formulaire de modification (route: candidatures.edit)
     */
    public function edit($id)
    {
        $candidature = Candidature::with(['ecole', 'filiere'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $ecole   = $candidature->ecole;
        $filiere = $candidature->filiere;

        return view('candidatures.edit', compact('candidature', 'ecole', 'filiere'));
    }

    /**
     * Mettre à jour une candidature (route: candidatures.update)
     */
    public function update(Request $request, $id)
    {
        $candidature = Candidature::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'message'           => 'nullable|string|max:2000',
            'test_langue'       => 'nullable|string|max:50',
            'score_langue'      => 'nullable|string|max:50',
            'source_financement'=> 'nullable|string|max:100',
            'budget_annuel'     => 'nullable|string|max:100',
            'besoin_bourse'     => 'nullable|in:oui,non',
        ]);

        $candidature->update($request->only([
            'message', 'test_langue', 'score_langue',
            'source_financement', 'budget_annuel', 'besoin_bourse',
        ]));

        return redirect()->route('candidatures.mes')
            ->with('success', '✅ Candidature mise à jour avec succès !');
    }

    /**
     * Supprimer une candidature (route: candidatures.destroy)
     */
    public function destroy($id)
    {
        $candidature = Candidature::where('user_id', Auth::id())->findOrFail($id);

        if ($candidature->document) {
            Storage::disk('public')->delete($candidature->document);
        }

        $candidature->delete();

        return redirect()->route('candidatures.mes')
            ->with('success', '🗑️ Candidature supprimée.');
    }

    /**
     * Télécharger le document PDF
     */
    public function downloadDocument(Candidature $candidature)
    {
        if (!$candidature->document || !Storage::disk('public')->exists($candidature->document)) {
            return back()->with('error', 'Document introuvable.');
        }

        return Storage::disk('public')->download($candidature->document);
    }
}