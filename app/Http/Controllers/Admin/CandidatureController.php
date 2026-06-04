<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use Illuminate\Http\Request;

class CandidatureController extends Controller
{
    // ✅ INDEX - Liste de toutes les candidatures
    public function index(Request $request)
    {
        $candidatures = Candidature::with(['user', 'filiere.ecole'])
            ->when($request->statut, fn($q) =>
                $q->where('statut', $request->statut))
            ->latest()
            ->paginate(15);

        $stats = [
            'total'      => Candidature::count(),
            'en_attente' => Candidature::where('statut', 'en_attente')->count(),
            'acceptees'  => Candidature::where('statut', 'acceptee')->count(),
            'refusees'   => Candidature::where('statut', 'refusee')->count(),
        ];

        return view('admin.candidatures.index', compact('candidatures', 'stats'));
    }

    // ✅ ACCEPTER
    public function accepter(Candidature $candidature)
    {
        $candidature->update(['statut' => 'acceptee']);

        return back()->with('success', '✅ Candidature acceptée !');
    }

    // ✅ REFUSER
    public function refuser(Request $request, Candidature $candidature)
    {
        $request->validate([
            'message' => 'required|string|max:500'
        ]);

        $candidature->update([
            'statut'  => 'refusee',
            'message' => $request->message
        ]);

        return back()->with('success', '❌ Candidature refusée.');
    }

    // ✅ EN ATTENTE
    public function attente(Candidature $candidature)
    {
        $candidature->update(['statut' => 'en_attente']);

        return back()->with('success', '⏳ Candidature mise en attente.');
    }
}