@csrf

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="code">Code</label>
        <input id="code" name="code" class="form-control @error('code') is-invalid @enderror"
               value="{{ old('code', $classe->code ?? '') }}">
        @error('code')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label class="form-label" for="libelle">Libellé</label>
        <input id="libelle" name="libelle" class="form-control @error('libelle') is-invalid @enderror"
               value="{{ old('libelle', $classe->libelle ?? '') }}">
        @error('libelle')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="filiere_id">Filière</label>
        <select id="filiere_id" name="filiere_id" class="form-select @error('filiere_id') is-invalid @enderror">
            <option value="">-- Choisir une filière --</option>
            @foreach($filieres as $filiere)
                <option value="{{ $filiere->id }}" @selected(old('filiere_id', $classe->filiere_id ?? '') == $filiere->id)>
                    {{ $filiere->libelle }}
                </option>
            @endforeach
        </select>
        @error('filiere_id')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="frais_inscription">Frais d'inscription (FCFA)</label>
        <input type="number" id="frais_inscription" name="frais_inscription" min="0"
               class="form-control @error('frais_inscription') is-invalid @enderror"
               value="{{ old('frais_inscription', $classe->frais_inscription ?? '') }}">
        @error('frais_inscription')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="mensualite">Mensualité (FCFA)</label>
        <input type="number" id="mensualite" name="mensualite" min="0"
               class="form-control @error('mensualite') is-invalid @enderror"
               value="{{ old('mensualite', $classe->mensualite ?? '') }}">
        @error('mensualite')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Enregistrer
    </button>
    <a href="{{ route('classes.index') }}" class="btn btn-secondary">Annuler</a>
</div>