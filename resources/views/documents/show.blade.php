@extends('layouts.app')

@section('content')
    <h2>{{ $document->title }}</h2>

    {{-- <ul>
        @foreach ($category->documents as $document)
            <li>
                <strong>{{ $document->title }}</strong><br>
                <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank">Lire</a> |
                <a href="{{ asset('storage/' . $document->file_path) }}" download>Télécharger</a>
            </li>
        @endforeach
    </ul> --}}
    <div>

        <p><strong>Description :</strong> {{ $document->description ?? 'Aucune description fournie.' }}</p>
        <p><strong>Catégorie :</strong> {{ $document->category->name ?? 'Non classé' }}</p>
        <p><strong>Chemin du fichier :</strong> <code>{{ $document->file_path }}</code></p>

        <p>
            <strong>Actions :</strong>
            @if ($document->file_path)
                <a href="{{ Storage::url($document->file_path) }}" target="_blank">
                    Lire / Voir le document
                </a>

                <a href="{{ Storage::url($document->file_path) }}" download>
                    Télécharger
                </a>
            @else
                Aucun fichier n'est associé à ce document.
            @endif
        </p>
    </div>

    <div>
        <a href="{{ route('documents.index') }}">
            ← Retour à la liste
        </a>

        <a href="{{ route('documents.edit', $document->id) }}">
            Modifier le document
        </a>
    </div>
@endsection
