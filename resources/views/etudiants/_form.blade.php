@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="matricule">Matricule</label>
        <input id="matricule" name="matricule" class="form-control @error('matricule') is-invalid @enderror"
               value="{{ old('matricule', $etudiant->matricule ?? '') }}">
        @error('matricule')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $etudiant->email ?? '') }}">
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="nom">Nom</label>
        <input id="nom" name="nom" class="form-control @error('nom') is-invalid @enderror"
               value="{{ old('nom', $etudiant->nom ?? '') }}">
        @error('nom')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="prenom">Prénom</label>
        <input id="prenom" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
               value="{{ old('prenom', $etudiant->prenom ?? '') }}">
        @error('prenom')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="telephone">Téléphone</label>
        <input id="telephone" name="telephone" class="form-control @error('telephone') is-invalid @enderror"
               value="{{ old('telephone', $etudiant->telephone ?? '') }}">
        @error('telephone')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="date_naissance">Date de naissance</label>
        <input type="date" id="date_naissance" name="date_naissance"
               class="form-control @error('date_naissance') is-invalid @enderror"
               value="{{ old('date_naissance', isset($etudiant) ? $etudiant->date_naissance->format('Y-m-d') : '') }}">
        @error('date_naissance')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="sexe">Sexe</label>
        <select id="sexe" name="sexe" class="form-select @error('sexe') is-invalid @enderror">
            <option value="M" @selected(old('sexe', $etudiant->sexe ?? '') === 'M')>Masculin</option>
            <option value="F" @selected(old('sexe', $etudiant->sexe ?? '') === 'F')>Féminin</option>
        </select>
        @error('sexe')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="classe_id">Classe</label>
        <select id="classe_id" name="classe_id" class="form-select @error('classe_id') is-invalid @enderror">
            <option value="">-- Aucune classe --</option>
            @foreach($classes as $classe)
                <option value="{{ $classe->id }}" @selected(old('classe_id', $etudiant->classe_id ?? '') == $classe->id)>
                    {{ $classe->code }} - {{ $classe->libelle }}
                </option>
            @endforeach
        </select>
        @error('classe_id')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="adresse">Adresse</label>
        <textarea id="adresse" name="adresse" rows="3"
                  class="form-control @error('adresse') is-invalid @enderror">{{ old('adresse', $etudiant->adresse ?? '') }}</textarea>
        @error('adresse')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Enregistrer
    </button>
    <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Annuler</a>
</div>