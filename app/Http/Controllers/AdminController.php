<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Ecole;
use App\Models\Filiere;
use App\Models\User;
use App\Models\Annonce;
use App\Models\Message;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Dashboard Admin avec statistiques globales
     */
    public function dashboard()
    {
        $stats = [
            'total_etudiants'   => User::where('role', 'etudiant')->count(),
            'total_ecoles'      => Ecole::count(),
            'total_candidatures'=> Candidature::count(),
            'en_attente'        => Candidature::where('statut', 'en_attente')->count(),
            'acceptees'         => Candidature::where('statut', 'acceptee')->count(),
            'refusees'          => Candidature::where('statut', 'refusee')->count(),
        ];

        $recentes = Candidature::with(['user', 'ecole', 'filiere'])
            ->latest()
            ->take(8)
            ->get();

        $annonces = Annonce::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentes', 'annonces'));
    }

    /**
     * Liste de toutes les candidatures (vue simplifiée)
     */
    public function candidatures(Request $request)
    {
        $candidatures = Candidature::with(['user', 'ecole', 'filiere'])
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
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

    /**
     * Liste des écoles (vue simplifiée)
     */
    public function ecoles()
    {
        $ecoles = Ecole::withCount('filieres')->paginate(15);
        return view('admin.ecoles.index', compact('ecoles'));
    }
}