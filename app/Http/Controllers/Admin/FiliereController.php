<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ecole;
use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    public function index()
    {
        $filieres = Filiere::with('ecole')->paginate(20);
        return view('admin.filieres.index', compact('filieres'));
    }

    public function create()
    {
        $ecoles = Ecole::orderBy('nom')->get();
        return view('admin.filieres.create', compact('ecoles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_filiere'  => 'required|string|max:255',
            'description'  => 'nullable|string',
            'duree_etudes' => 'required|integer|min:1|max:10',
            'ecole_id'     => 'required|exists:ecoles,id',
            'domaine'      => 'nullable|string|max:255',
            'frais_scolarite' => 'nullable|numeric|min:0',
        ]);

        Filiere::create($request->all());

        return redirect()->route('admin.filieres.index')
            ->with('success', '✅ Filière ajoutée avec succès !');
    }

    public function edit($id)
    {
        $filiere = Filiere::findOrFail($id);
        $ecoles  = Ecole::orderBy('nom')->get();
        return view('admin.filieres.edit', compact('filiere', 'ecoles'));
    }

    public function update(Request $request, $id)
    {
        $filiere = Filiere::findOrFail($id);

        $request->validate([
            'nom_filiere'  => 'required|string|max:255',
            'description'  => 'nullable|string',
            'duree_etudes' => 'required|integer|min:1|max:10',
            'ecole_id'     => 'required|exists:ecoles,id',
            'domaine'      => 'nullable|string|max:255',
            'frais_scolarite' => 'nullable|numeric|min:0',
        ]);

        $filiere->update($request->all());

        return redirect()->route('admin.filieres.index')
            ->with('success', '✅ Filière mise à jour !');
    }

    public function destroy($id)
    {
        $filiere = Filiere::findOrFail($id);
        $filiere->delete();

        return redirect()->route('admin.filieres.index')
            ->with('success', '🗑️ Filière supprimée !');
    }

    public function toggleActive($id)
    {
        $filiere = Filiere::findOrFail($id);
        $filiere->update(['is_active' => !$filiere->is_active]);

        return back()->with('success', 'Statut de la filière modifié.');
    }
}