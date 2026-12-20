@extends('layouts.app')

@section('title', 'Liste des classes')

@section('content')
    {{-- En-tête --}}
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="subtitle">Organisation pédagogique</div>
            <h2>Liste des classes</h2>
            <div class="title-line"></div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('classes.recherche') }}" class="btn btn-outline-primary">
                <i class="bi bi-search"></i> Rechercher
            </a>
            <a href="{{ route('classes.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Ajouter une classe
            </a>
        </div>
    </div>

    {{-- Statistiques --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-collection-fill"></i></div>
                <div>
                    <div class="stat-value">{{ $classes->count() }}</div>
                    <div class="stat-label">Classes affichées</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-diagram-3-fill"></i></div>
                <div>
                    <div class="stat-value">{{ $filieres->count() }}</div>
                    <div class="stat-label">Filières</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtre --}}
    <form method="GET" action="{{ route('classes.index') }}" class="card-form py-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <select name="filiere_id" class="form-select">
                    <option value="">Toutes les filières</option>
                    @foreach($filieres as $filiere)
                        <option value="{{ $filiere->id }}" @selected(($filiereId ?? '') == $filiere->id)>
                            {{ $filiere->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel"></i> Filtrer
                </button>
                <a href="{{ route('classes.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i> Réinitialiser
                </a>
            </div>
        </div>
    </form>

    {{-- Tableau --}}
    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Libellé</th>
                        <th>Filière</th>
                        <th>Frais d'inscription</th>
                        <th>Mensualité</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($classes as $classe)
                        <tr>
                            <td><span class="badge-matricule">{{ $classe->code }}</span></td>
                            <td class="fw-semibold">{{ $classe->libelle }}</td>
                            <td><span class="text-email">{{ $classe->filiere->libelle }}</span></td>
                            <td>{{ number_format($classe->frais_inscription, 0, ',', ' ') }} <small class="text-email">FCFA</small></td>
                            <td>{{ number_format($classe->mensualite, 0, ',', ' ') }} <small class="text-email">FCFA</small></td>
                            <td>
                                <div class="action-btn-group">
                                    <a href="{{ route('classes.show', $classe) }}" class="action-btn btn-action-view">
                                        <i class="bi bi-eye"></i> <span>Voir</span>
                                    </a>

                                    <a href="{{ route('classes.edit', $classe) }}" class="action-btn btn-action-edit">
                                        <i class="bi bi-pencil"></i> <span>Modifier</span>
                                    </a>

                                    <form action="{{ route('classes.destroy', $classe) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn btn-action-delete"
                                                onclick="return confirm('Confirmer la suppression ?')">
                                            <i class="bi bi-trash"></i> <span>Supprimer</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox fs-1" style="color: var(--copper-light)"></i>
                                <p class="mt-2 mb-0 text-muted">Aucune classe enregistrée.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection