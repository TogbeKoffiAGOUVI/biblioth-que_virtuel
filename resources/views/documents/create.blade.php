@extends('layouts.app')

@section('content')
    <h2>Ajouter un document</h2>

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

    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="title">Titre</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" required>
        </div>
        <div>
            <label for="description">Description</label>
            <textarea name="description" id="description">{{ old('description') }}</textarea>
        </div>
        <div>
            <label for="category_id">Catégorie</label>
            <select name="category_id" id="category_id" required>

                @forelse ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $category_id ?? null) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @empty
                    <option value="">Pas de Catégorie.</option>
                @endforelse
            </select>
        </div>
        <div>
            <label for="file">Fichier</label>
            <input type="file" name="file" id="file" required>
        </div>

        <button type="submit">Ajouter</button>
    </form>
@endsection
