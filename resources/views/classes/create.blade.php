@extends('layouts.app')

@section('title', 'Ajouter une classe')

@section('content')
<h2>Ajouter une classe</h2>

<form action="{{ route('classes.store') }}" method="POST">
    @include('classes._form')
</form>
@endsection