<?php

namespace App\Http\Controllers;

use App\Models\Ecole; 
use Illuminate\Http\Request;

class EcoleController extends Controller
{
    /**
     * Affiche la page d'accueil (Welcome) avec un aperçu limité (Image 3)
     */
    public function home()
    {
        // Kan-jibou ghir 6 aw 9 dyal les écoles l-lowlin (f l-image 3 3ndek 9)
        $ecoles = Ecole::take(9)->get();
        
        return view('welcome', compact('ecoles'));
    }

    /**
     * Affiche la liste complète des écoles (Image 2 - Bla hero section)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Ecole::query();

        if ($search) {
            $query->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('ville', 'LIKE', "%{$search}%"); 
        }

        // Kat-affichi 12 école par page b la pagination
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