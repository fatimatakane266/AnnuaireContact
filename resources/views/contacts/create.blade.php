@extends('layouts.app')

@section('title', 'Ajouter un contact')

@section('content')
    <h1>Ajouter un contact</h1>

    @if($errors->any())
        <div class="errors">
            <ul style="margin:0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contacts.store') }}"    method="POST">
        @csrf
        <label for="prenom">Prénom</label>
        <input type="text" name="prenom" id="prenom" value="{{ old('prenom') }}">

        <label for="nom">Nom</label>
        <input type="text" name="nom" id="nom" value="{{ old('nom') }}">

        <label for="email">Adresse e-mail</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}">

        <label for="telephone">Numéro de téléphone</label>
        <input type="text" name="telephone" id="telephone" value="{{ old('telephone') }}">

        <div class="actions">
            <button type="submit">Enregistrer</button>
            <a href="{{ route('contacts.index') }}" class="button secondary">Annuler</a>
        </div>
    </form>
@endsection
