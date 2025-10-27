@extends('layouts.app')

@section('content')
    <h1>Liste des Catégories</h1>

    <!-- Bouton Créer -->
    <a href="{{ route('categories.create') }}">
        + Créer une Rubrique
    </a>
    <br><br>

    <!-- Message de Succès -->
    @if ($message = Session::get('success'))
        <div>
            <p><strong>Succès!</strong></p>
            <p>{{ $message }}</p>
        </div>
        <br>
    @endif

    <!-- Liste des Catégories -->
    @forelse ($categories as $category)
        <div>

            <!-- Nom de la Catégorie -->
            <strong>Rubrique :</strong> {{ $category->name }}<br>

            <!-- Actions -->
            <a href="{{ route('categories.show', $category->id) }}">
                Voir les documents
            </a>
            |
            <a href="{{ route('categories.edit', $category->id) }}">
                Modifier
            </a>
            |
            <!-- Formulaire Supprimer -->
            <form action="{{ route('categories.destroy', $category->id) }}" method="post"
                onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer cette rubrique? Cette action sera irréversible !')"
                style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit">
                    Supprimer
                </button>
            </form>
            <hr>
        </div>
    @empty
        <!-- Message si la liste est vide -->
        <p>Aucune rubrique n'a encore été ajoutée. Veuillez en créer une pour commencer.</p>
    @endforelse
@endsection
