<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ecole;
use App\Models\Filiere;
use Illuminate\Http\Request;

class AdminEcoleController extends Controller
{
    public function index()
    {
        $ecoles = Ecole::withCount('filieres')->paginate(15);
        return view('admin.ecoles.index', compact('ecoles'));
    }

    public function create()
    {
        return view('admin.ecoles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'            => 'required|string|max:255',
            'ville'          => 'required|string|max:255',
            'pays'           => 'required|string|max:255',
            'description'    => 'required|string',
            'image'          => 'nullable|url',
            'taux_admission' => 'nullable|numeric|min:0|max:100',
            'frais_scolarite'=> 'nullable|numeric|min:0',
            'nb_etudiants'   => 'nullable|integer|min:0',
            'site_web'       => 'nullable|url',
            'conditions'     => 'nullable|string',
        ]);

        Ecole::create($request->all());

        return redirect()->route('admin.ecoles.index')
            ->with('success', '✅ École ajoutée avec succès !');
    }

    public function edit($id)
    {
        $ecole = Ecole::with('filieres')->findOrFail($id);
        return view('admin.ecoles.edit', compact('ecole'));
    }

    public function update(Request $request, $id)
    {
        $ecole = Ecole::findOrFail($id);

        $request->validate([
            'nom'            => 'required|string|max:255',
            'ville'          => 'required|string|max:255',
            'pays'           => 'required|string|max:255',
            'description'    => 'required|string',
            'taux_admission' => 'nullable|numeric|min:0|max:100',
            'frais_scolarite'=> 'nullable|numeric|min:0',
            'nb_etudiants'   => 'nullable|integer|min:0',
            'site_web'       => 'nullable|url',
            'conditions'     => 'nullable|string',
        ]);

        $ecole->update($request->all());

        return redirect()->route('admin.ecoles.index')
            ->with('success', '✅ École mise à jour avec succès !');
    }

    public function destroy($id)
    {
        $ecole = Ecole::findOrFail($id);
        $ecole->delete();

        return redirect()->route('admin.ecoles.index')
            ->with('success', '🗑️ École supprimée avec succès !');
    }
}