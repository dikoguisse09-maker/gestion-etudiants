@extends('layouts.app')

@section('title', 'Liste des filières')

@section('content')
    {{-- En-tête --}}
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="subtitle">Organisation pédagogique</div>
            <h2>Liste des filières</h2>
            <div class="title-line"></div>
        </div>
    </div>

    {{-- Statistiques --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-diagram-3-fill"></i></div>
                <div>
                    <div class="stat-value">{{ $filieres->count() }}</div>
                    <div class="stat-label">Filières</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-collection-fill"></i></div>
                <div>
                    <div class="stat-value">{{ $filieres->sum('classes_count') }}</div>
                    <div class="stat-label">Classes au total</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th style="width: 100px;">ID</th>
                        <th>Libellé</th>
                        <th class="text-end">Nombre de classes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($filieres as $filiere)
                        <tr>
                            <td>
                                <span class="badge-matricule">#{{ $filiere->id }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar"><i class="bi bi-mortarboard"></i></div>
                                    <span class="fw-semibold">{{ $filiere->libelle }}</span>
                                </div>
                            </td>
                            <td class="text-end">
                                <span class="badge-matricule">{{ $filiere->classes_count }}
                                    {{ $filiere->classes_count > 1 ? 'classes' : 'classe' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5">
                                <i class="bi bi-inbox fs-1" style="color: var(--copper-light)"></i>
                                <p class="mt-2 mb-0 text-muted">Aucune filière.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection