@extends('layouts.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">


@section('title', 'Liste des contacts')

@section('content')


<div class="d-flex align-items-center justify-content-between w-100 ">

    <h1 class="mb-0 text-secondary">
        Annuaire de contacts
    </h1>

    <a href="{{ route('contacts.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i>
        Ajouter un contact
    </a>

</div>

    @if($contacts->isEmpty())
        <p>Aucun contact enregistré pour le moment.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                    <tr>
                        <td>{{ $contact->prenom }}</td>
                        <td>{{ $contact->nom }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->telephone ?? '—' }}</td>
                        <td>
                            <a href="{{ route('contacts.show', $contact) }}" class="button secondary"><i class="fa-regular fa-eye"></i></a>
                            <a href="{{ route('contacts.edit', $contact) }}" class="button secondary"><i class="fa-regular fa-pen-to-square"></i></a>

                            <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="inline"
                                onsubmit="return confirm('Supprimer ce contact ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="danger"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
