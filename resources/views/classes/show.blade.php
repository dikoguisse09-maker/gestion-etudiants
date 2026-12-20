@extends('layouts.app')

@section('title', 'Détails de la classe')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>{{ $classe->code }} — {{ $classe->libelle }}</h2>
    <a href="{{ route('classes.index') }}" class="btn btn-secondary">Retour</a>
</div>

<div class="card bg-white">
    <div class="card-body">
        <p><strong>Filière :</strong> {{ $classe->filiere->libelle }}</p>
        <p><strong>Frais d'inscription :</strong> {{ number_format($classe->frais_inscription, 0, ',', ' ') }} FCFA</p>
        <p><strong>Mensualité :</strong> {{ number_format($classe->mensualite, 0, ',', ' ') }} FCFA</p>
    </div>
</div>
@endsection