<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use Illuminate\Http\Request;

class EcoleController extends Controller
{
    public function index(Request $request)
    {
        $query = Ecole::query();

        if ($request->filled('search')) {
            $term = $request->input('search');
            $query->where(function ($q) use ($term) {
                $q->where('nom',  'like', '%' . $term . '%')
                  ->orWhere('ville', 'like', '%' . $term . '%');
            });
        }

        if ($request->filled('frais_max')) {
            $query->where('frais_scolarite', '<=', $request->input('frais_max'));
        }

        if ($request->filled('taux_min')) {
            $query->where('taux_admission', '>=', $request->input('taux_min'));
        }

        switch ($request->input('tri')) {
            case 'taux_asc':   $query->orderBy('taux_admission', 'asc');  break;
            case 'taux_desc':  $query->orderBy('taux_admission', 'desc'); break;
            case 'frais_asc':  $query->orderBy('frais_scolarite', 'asc'); break;
            case 'frais_desc': $query->orderBy('frais_scolarite', 'desc'); break;
            case 'nom_asc':    $query->orderBy('nom', 'asc');             break;
            default:           $query->orderBy('id', 'asc');              break;
        }

        $ecoles = $query->paginate(12);
        return view('ecoles.index', compact('ecoles'));
    }

    public function show(Ecole $ecole)
    {
        return view('ecoles.show', compact('ecole'));
    }
}