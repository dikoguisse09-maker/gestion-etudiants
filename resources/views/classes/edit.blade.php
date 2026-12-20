@extends('layouts.app')

@section('title', 'Modifier une classe')

@section('content')
<h2>Modifier une classe</h2>

<form action="{{ route('classes.update', $classe) }}" method="POST">
    @method('PUT')
    @include('classes._form')
</form>
@endsection