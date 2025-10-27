@extends('layouts.app')

@section('content')
    <h2>Modifier un document</h2>

    @if (session('success'))
        <div class="Sucess-message">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error-message">
            <p>Veuillez corriger les erreurs suivantes :</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('documents.update', $document->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Titre</label>
            <input type="text" name="title" id="title" value="{{ old('title', $document->title) }}" required>
        </div>

        <div>
            <label for="description">Description</label>
            <textarea name="description" id="description">{{ old('description', $document->description) }}</textarea>
        </div>

        <div>
            <label for="category_id">Catégorie</label>
            <select name="category_id" id="category_id" required>

                @forelse ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $document->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @empty
                    <option value="">Pas de Catégorie.</option>
                @endforelse
            </select>

        </div>
        <div>
            <label for="file">Remplacer le fichier (Optionnel)</label>
            <input type="file" name="file" id="file">
        </div>
        
        @if ($document->file_path)
            <p>Fichier actuel : <a href="{{ Storage::url($document->file_path) }}" target="_blank">Voir le document</a></p>
        @endif

        <button type="submit">Modifier</button>
    </form>
@endsection
