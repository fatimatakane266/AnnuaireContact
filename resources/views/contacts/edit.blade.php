@extends('layouts.app')

@section('title', 'Modifier un contact')

@section('content')
    <h1>Modifier le contact</h1>

    @if($errors->any())
        <div class="errors">
            <ul style="margin:0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contacts.update', $contact) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="prenom">Prénom</label>
        <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $contact->prenom) }}">

        <label for="nom">Nom</label>
        <input type="text" name="nom" id="nom" value="{{ old('nom', $contact->nom) }}">

        <label for="email">Adresse e-mail</label>
        <input type="email" name="email" id="email" value="{{ old('email', $contact->email) }}">

        <label for="telephone">Numéro de téléphone</label>
        <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $contact->telephone) }}">

        <div class="actions">
            <button type="submit">Mettre à jour</button>
            <a href="{{ route('contacts.index') }}" class="button secondary">Annuler</a>
        </div>
    </form>
@endsection
