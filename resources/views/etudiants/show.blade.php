@extends('layouts.app')

@section('title', 'Détails étudiant')

@section('content')
    <h2>Détails de l'étudiant</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Matricule :</strong> {{ $etudiant->matricule }}</p>
            <p><strong>Nom :</strong> {{ $etudiant->nom }}</p>
            <p><strong>Prénom :</strong> {{ $etudiant->prenom }}</p>
            <p><strong>Email :</strong> {{ $etudiant->email }}</p>
            <p><strong>Téléphone :</strong> {{ $etudiant->telephone }}</p>
            <p><strong>Date de naissance :</strong> {{ $etudiant->date_naissance->format('d/m/Y') }}</p>
            <p><strong>Sexe :</strong> {{ $etudiant->sexe }}</p>
            <p><strong>Adresse :</strong> {{ $etudiant->adresse }}</p>
            <p><strong>Statut :</strong> {{ $etudiant->statut }}</p>

            <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">
                Retour
            </a>
        </div>
    </div>
@endsection