<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ecole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminEcoleController extends Controller
{
    public function index()
    {
        $ecoles = Ecole::paginate(15);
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
            'etat'           => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'taux_admission' => 'nullable|numeric|min:0|max:100',
            'frais_scolarite'=> 'nullable|numeric',
            'nb_etudiants'   => 'nullable|integer',
            'nb_diplomes'    => 'nullable|numeric|min:0|max:100',
            'site_web'       => 'nullable|url',
            'conditions'     => 'nullable|string',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('ecoles', 'public');
        }

        Ecole::create($data);

        return redirect()->route('admin.ecoles.index')
                         ->with('success', 'École ajoutée avec succès !');
    }

    public function show($id)
    {
        $ecole = Ecole::with('filieres')->findOrFail($id);
        return view('admin.ecoles.show', compact('ecole'));
    }

    public function edit($id)
    {
        $ecole = Ecole::findOrFail($id);
        return view('admin.ecoles.edit', compact('ecole'));
    }

    public function update(Request $request, $id)
    {
        $ecole = Ecole::findOrFail($id);

        $request->validate([
            'nom'            => 'required|string|max:255',
            'ville'          => 'required|string|max:255',
            'pays'           => 'nullable|string|max:255',
            'etat'           => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'taux_admission' => 'nullable|numeric|min:0|max:100',
            'frais_scolarite'=> 'nullable|numeric',
            'nb_etudiants'   => 'nullable|integer',
            'nb_diplomes'    => 'nullable|numeric|min:0|max:100',
            'site_web'       => 'nullable|url',
            'conditions'     => 'nullable|string',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($ecole->image && Storage::disk('public')->exists($ecole->image)) {
                Storage::disk('public')->delete($ecole->image);
            }
            $data['image'] = $request->file('image')->store('ecoles', 'public');
        }

        $ecole->update($data);

        return redirect()->route('admin.ecoles.index')
                         ->with('success', 'Les informations ont été modifiées avec succès !');
    }

    public function destroy($id)
    {
        $ecole = Ecole::findOrFail($id);

        if ($ecole->image && Storage::disk('public')->exists($ecole->image)) {
            Storage::disk('public')->delete($ecole->image);
        }

        $ecole->delete();

        return redirect()->route('admin.ecoles.index')
                         ->with('success', 'École supprimée avec succès !');
    }
}