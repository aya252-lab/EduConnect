<?php

namespace App\Http\Controllers;

use App\Models\Ecole; 
use Illuminate\Http\Request;

class EcoleController extends Controller
{
    /**
     * Affiche la page d'accueil (Welcome) avec un aperçu limité
     */
    public function home()
    {
        // Kan-jibou ghir 3 dyal les écoles l-lowlin bach n-khlliw l-accueil nqiya
        $ecoles = Ecole::take(3)->get();
        
        return view('welcome', compact('ecoles'));
    }

    /**
     * Affiche la liste complète de toutes les écoles avec Pagination
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Ecole::query();

        if ($search) {
            $query->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('ville', 'LIKE', "%{$search}%"); 
        }

        // Slah: Dabba l-écoles ghadi i-welli i-bān lik fihom l-arqaam 1, 2, 3... l-teht
        $ecoles = $query->paginate(12);

        return view('ecoles.index', compact('ecoles'));
    }

    /**
     * Affiche les détails d'une école
     */
    public function show(Ecole $ecole)
    {
        return view('ecoles.show', compact('ecole'));
    }
}