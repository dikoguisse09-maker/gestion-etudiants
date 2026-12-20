<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClasseController extends Controller
{
    // READ : afficher la liste des classes
    public function index(Request $request)
    {
    $filieres = Filiere::orderBy('libelle')->get();
    $filiereId = $request->input('filiere_id');

    $classes = Classe::with('filiere')
        ->when($filiereId, fn ($q) => $q->where('filiere_id', $filiereId))
        ->latest()
        ->get();

    return view('classes.index', compact('classes', 'filieres', 'filiereId'));
    }
    // RECHERCHE : trouver des classes par code ou par libellé
public function recherche(Request $request)
{
    $request->validate([
        'recherche' => ['nullable', 'string', 'max:100'],
    ]);

    $recherche = trim((string) $request->input('recherche', ''));

    $classes = Classe::with('filiere')
        ->when($recherche !== '', function ($requete) use ($recherche) {
            $requete->where(function ($condition) use ($recherche) {
                $condition->where('code', 'like', "%{$recherche}%")
                    ->orWhere('libelle', 'like', "%{$recherche}%");
            });
        })
        ->orderBy('code')
        ->get();

    return view('classes.recherche', compact('classes', 'recherche'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $filieres = Filiere::orderBy('libelle')->get();

        return view('classes.create', compact('filieres'));
    }

    // CREATE : enregistrer une classe
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:classes,code'],
            'libelle' => ['required', 'string', 'max:100'],
            'frais_inscription' => ['required', 'integer', 'min:0'],
            'mensualite' => ['required', 'integer', 'min:0'],
            'filiere_id' => ['required', 'exists:filieres,id'],
        ]);

        Classe::create($donnees);

        return redirect()
            ->route('classes.index')
            ->with('success', 'Classe ajoutée avec succès.');
    }

    // Afficher le formulaire de modification
    public function edit(Classe $classe)
    {
        $filieres = Filiere::orderBy('libelle')->get();

        return view('classes.edit', compact('classe', 'filieres'));
    }

    // UPDATE : modifier une classe
    public function update(Request $request, Classe $classe)
    {
        $donnees = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('classes', 'code')->ignore($classe->id),
            ],
            'libelle' => ['required', 'string', 'max:100'],
            'frais_inscription' => ['required', 'integer', 'min:0'],
            'mensualite' => ['required', 'integer', 'min:0'],
            'filiere_id' => ['required', 'exists:filieres,id'],
        ]);

        $classe->update($donnees);

        return redirect()
            ->route('classes.index')
            ->with('success', 'Classe modifiée avec succès.');
    }

    // DELETE : supprimer une classe
    public function destroy(Classe $classe)
    {
    if ($classe->etudiants()->exists()) {
        return redirect()
            ->route('classes.index')
            ->with('error', 'Impossible de supprimer cette classe : des étudiants y sont inscrits.');
    }

    $classe->delete();

    return redirect()
        ->route('classes.index')
        ->with('success', 'Classe supprimée avec succès.');
    }

    public function show(Classe $classe)
    {
    $classe->load('filiere');

    return view('classes.show', compact('classe'));
    }
}