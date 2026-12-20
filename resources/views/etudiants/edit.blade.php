@extends('layouts.app')

@section('title', 'Modifier un étudiant')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="subtitle">Scolarité &amp; dossiers</div>
            <h2>Modifier l'étudiant</h2>
            <div class="title-line"></div>
        </div>
        <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <form action="{{ route('etudiants.update', $etudiant) }}" method="POST" class="card-form">
        @method('PUT')
        @include('etudiants._form')
    </form>
@endsection