<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Ecole;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    public function index(Request $request)
    {
        $filieres = Filiere::with('ecole')
            ->when($request->search, fn($q) =>
                $q->where('nom_filiere', 'like', "%{$request->search}%")
                  ->orWhereHas('ecole', fn($q) =>
                    $q->where('nom', 'like', "%{$request->search}%")))
            ->paginate(15)
            ->withQueryString();

        return view('admin.filieres.index', compact('filieres'));
    }

    public function create()
    {
        $ecoles = Ecole::all();
        return view('admin.filieres.create', compact('ecoles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_filiere' => 'required|string|max:255',
            'ecole_id'    => 'required|exists:ecoles,id',
            'duree_etudes'=> 'required|integer',
        ]);

        Filiere::create($request->all());

        return redirect()->route('admin.filieres.index')
                         ->with('success', 'Filière ajoutée avec succès !');
    }

    public function edit(Filiere $filiere)
    {
        $ecoles = Ecole::all();
        return view('admin.filieres.edit', compact('filiere', 'ecoles'));
    }

    public function update(Request $request, Filiere $filiere)
    {
        $request->validate([
            'nom_filiere' => 'required|string|max:255',
            'ecole_id'    => 'required|exists:ecoles,id',
            'duree_etudes'=> 'required|integer',
        ]);

        $filiere->update($request->all());

        return redirect()->route('admin.filieres.index')
                         ->with('success', 'Filière modifiée avec succès !');
    }

    public function destroy(Filiere $filiere)
    {
        $filiere->delete();
        return redirect()->route('admin.filieres.index')
                         ->with('success', 'FiliÃ¨re t-mhat!');
    }
}
