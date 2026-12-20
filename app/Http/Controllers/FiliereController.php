<?php

namespace App\Http\Controllers;

use App\Models\Filiere;

class FiliereController extends Controller
{
    public function index()
    {
        $filieres = Filiere::withCount('classes')->orderBy('libelle')->get();

        return view('filieres.index', compact('filieres'));
    }
}
