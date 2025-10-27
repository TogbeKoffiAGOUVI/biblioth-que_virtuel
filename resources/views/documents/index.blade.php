@extends('layouts.app')

@section('content')
    <a href="{{ route('documents.create') }}">
        <b>Ajouter un document</b>
    </a>

    @if ($message = Session::get('success'))
        <div class="Sucess-message">
            {{ $message }}
        </div>
    @endif

    @forelse ($documents as $document)
        <div>
            <p><b>Titre :</b> {{ $document->title }}</p>
            <p><b>Description :</b> {{ $document->description }}</p>
            <p><b>Catégorie :</b> {{ $document->category->name ?? 'Non classé' }}</p>

            @if ($document->file)
                <p><b>Fichier :</b>
                    <a href="{{ Storage::url($document->file) }}" target="_blank">
                        Télécharger / Voir
                    </a>
                </p>
            @endif

            <div>
                <a href="{{ route('documents.show', $document->id) }}">
                    Détails
                </a> |
                <a href="{{ route('documents.edit', $document->id) }}">
                    Modifier
                </a> |
                <form action="{{ route('documents.destroy', $document->id) }}" method="post"
                    onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer ce document? Cette action sera irréversible !')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    @empty
        <p>Aucun document n'a été ajouté.</p>
    @endforelse
@endsection
