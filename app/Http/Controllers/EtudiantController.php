<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EtudiantController extends Controller
{
    // READ : afficher la liste
    public function index()
    {
        $etudiants = Etudiant::with('classe')->latest()->get();

        return view('etudiants.index', compact('etudiants'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $classes = Classe::orderBy('libelle')->get();

        return view('etudiants.create', compact('classes'));
    }

    // CREATE : enregistrer un étudiant
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'matricule' => ['required', 'string', 'max:50', 'unique:etudiants,matricule'],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:etudiants,email'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'date_naissance' => ['required', 'date', 'before:today'],
            'sexe' => ['required', Rule::in(['M', 'F'])],
            'adresse' => ['nullable', 'string'],
            'classe_id' => ['nullable', 'exists:classes,id'],
        ]);

        Etudiant::create($donnees);

        return redirect()
            ->route('etudiants.index')
            ->with('success', 'Étudiant ajouté avec succès.');
    }

    // Afficher les détails
    public function show(Etudiant $etudiant)
    {
        $etudiant->load('classe');

        return view('etudiants.show', compact('etudiant'));
    }

    // Afficher le formulaire de modification
    public function edit(Etudiant $etudiant)
    {
        $classes = Classe::orderBy('libelle')->get();

        return view('etudiants.edit', compact('etudiant', 'classes'));
    }

    // UPDATE : modifier un étudiant
    public function update(Request $request, Etudiant $etudiant)
    {
        $donnees = $request->validate([
            'matricule' => [
                'required', 'string', 'max:50',
                Rule::unique('etudiants', 'matricule')->ignore($etudiant->id),
            ],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email',
                Rule::unique('etudiants', 'email')->ignore($etudiant->id),
            ],
            'telephone' => ['nullable', 'string', 'max:20'],
            'date_naissance' => ['required', 'date', 'before:today'],
            'sexe' => ['required', Rule::in(['M', 'F'])],
            'adresse' => ['nullable', 'string'],
            'classe_id' => ['nullable', 'exists:classes,id'],
        ]);

        $etudiant->update($donnees);

        return redirect()
            ->route('etudiants.index')
            ->with('success', 'Étudiant modifié avec succès.');
    }

    // DELETE : supprimer un étudiant
    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();

        return redirect()
            ->route('etudiants.index')
            ->with('success', 'Étudiant supprimé avec succès.');
    }
}