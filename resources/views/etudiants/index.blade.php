@extends('layouts.app')

@section('title', 'Liste des étudiants')

@section('content')
    {{-- En-tête --}}
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="subtitle">Scolarité &amp; dossiers</div>
            <h2>Liste des étudiants</h2>
            <div class="title-line"></div>
        </div>

        <a href="{{ route('etudiants.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill"></i> Ajouter un étudiant
        </a>
    </div>

    {{-- Statistiques --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="stat-value">{{ $etudiants->count() }}</div>
                    <div class="stat-label">Étudiants inscrits</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-telephone-fill"></i></div>
                <div>
                    <div class="stat-value">{{ $etudiants->whereNotNull('telephone')->count() }}</div>
                    <div class="stat-label">Avec téléphone</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-envelope-fill"></i></div>
                <div>
                    <div class="stat-value">{{ $etudiants->whereNotNull('email')->count() }}</div>
                    <div class="stat-label">Avec email</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="search" class="form-control" placeholder="Rechercher un étudiant...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle" id="etudiants-table">
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Étudiant</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($etudiants as $etudiant)
                        <tr>
                            <td>
                                <span class="badge-matricule">{{ $etudiant->matricule }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar">
                                        {{ mb_strtoupper(mb_substr($etudiant->prenom, 0, 1) . mb_substr($etudiant->nom, 0, 1)) }}                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $etudiant->nom }}</div>
                                        <div class="text-email">{{ $etudiant->prenom }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="text-email">{{ $etudiant->email }}</span></td>
                            <td>{{ $etudiant->telephone ?: '—' }}</td>
                            <td>
                                <div class="action-btn-group">
                                    <a href="{{ route('etudiants.show', $etudiant) }}" class="action-btn btn-action-view">
                                        <i class="bi bi-eye"></i> <span>Voir</span>
                                    </a>

                                    <a href="{{ route('etudiants.edit', $etudiant) }}" class="action-btn btn-action-edit">
                                        <i class="bi bi-pencil"></i> <span>Modifier</span>
                                    </a>

                                    <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" class="d-inline">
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
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-inbox fs-1" style="color: var(--copper-light)"></i>
                                <p class="mt-2 mb-0 text-muted">Aucun étudiant enregistré.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Si vous utilisez paginate() dans le contrôleur --}}
    @if(method_exists($etudiants, 'links'))
        <div class="mt-4 d-flex justify-content-center">
            {{ $etudiants->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection

@push('scripts')
<script>
    // Recherche instantanée dans le tableau
    document.getElementById('search').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#etudiants-table tbody tr').forEach(tr => {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>
@endpush