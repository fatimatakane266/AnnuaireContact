@extends('layouts.app')

@section('title', 'Détail du contact')

@section('content')
    <h1>{{ $contact->prenom }} {{ $contact->nom }}</h1>

    <table>
        <tr><th>Prénom</th><td>{{ $contact->prenom }}</td></tr>
        <tr><th>Nom</th><td>{{ $contact->nom }}</td></tr>
        <tr><th>Adresse e-mail</th><td>{{ $contact->email }}</td></tr>
        <tr><th>Téléphone</th><td>{{ $contact->telephone ?? '—' }}</td></tr>
    </table>

    <div class="actions">
        <a href="{{ route('contacts.edit', $contact) }}" class="button">Modifier</a>
        <a href="{{ route('contacts.index') }}" class="button secondary">Retour à la liste</a>
    </div>
@endsection
