@extends('layouts.app')

@section('content')
    <h1>Documents de la Catégorie : {{ $category->name }}</h1>

    <a href="{{ route('categories.index') }}">
        &larr; Retour à la liste des catégories
    </a>

    <br><br>

    @if ($documents->isEmpty())
        <div>
            <p><strong>Aucun document trouvé</strong></p>
            <p>Il n'y a actuellement aucun document associé à cette catégorie.</p>
        </div>
    @else
        @foreach ($documents as $document)
            <div>
                <h2>Titre : {{ $document->title }}</h2>

                <p>
                    Description : {{ $document->description ?? 'Aucune description fournie.' }}
                </p>

                <p>
                    Ajouté le: {{ $document->created_at->format('d/m/Y') }}
                </p>

                <!-- Lien pour télécharger/voir le document -->
                <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank">
                    Voir le Fichier
                </a>
                <!-- Lien pour télécharger le document avec l'attribut 'download' -->
                <a href="{{ asset('storage/' . $document->file_path) }}"
                    download="{{ $document->title . '.' . pathinfo($document->file_path, PATHINFO_EXTENSION) }}">
                    Télécharger le Fichier
                </a>

                <hr>
            </div>
        @endforeach
    @endif
@endsection
