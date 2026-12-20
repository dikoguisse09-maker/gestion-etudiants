@extends('layouts.app')

@section('title', 'Rechercher une classe')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="subtitle">Organisation pédagogique</div>
            <h2>Rechercher une classe</h2>
            <div class="title-line"></div>
        </div>
        <a href="{{ route('classes.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <form action="{{ route('classes.recherche') }}" method="GET" class="card-form py-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="search-box" style="max-width: none;">
                    <i class="bi bi-search"></i>
                    <input type="text" name="recherche" class="form-control"
                           placeholder="Code ou libellé de la classe" value="{{ $recherche }}">
                </div>
                @error('recherche')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Rechercher
                </button>
                @if($recherche)
                    <a href="{{ route('classes.recherche') }}" class="btn btn-secondary">
                        <i class="bi bi-x-lg"></i> Effacer
                    </a>
                @endif
            </div>
        </div>
    </form>

    @if($recherche)
        <p class="text-email mb-3">
            <span class="badge-matricule">{{ $classes->count() }}</span>
            classe(s) trouvée(s) pour « {{ $recherche }} ».
        </p>
    @endif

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
                                    <a href="{{ route('classes.edit', $classe) }}" class="action-btn btn-action-edit">
                                        <i class="bi bi-pencil"></i> <span>Modifier</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox fs-1" style="color: var(--copper-light)"></i>
                                <p class="mt-2 mb-0 text-muted">
                                    @if($recherche)
                                        Aucune classe ne correspond à « {{ $recherche }} ».
                                    @else
                                        Aucune classe enregistrée.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection