
@extends('layouts.app')

@section('content')
    <h1>Modifier une rubrique</h1>
    
    <form action="{{ route('categories.update', $category->id) }}" method="post"> 
        
        @csrf
        @method('PUT') 

        <div>
            <label for="name"><b>Nom de la rubrique :</b></label>
            <input type="text" placeholder="Veuillez saisir le nom de la rubrique.." id="name" name="name" value="{{ old('name', $category->name) }}" />
        </div>

        @error('name')
            <div class="text-red-500">{{ $message }}</div>
        @enderror

        <button type="submit">Mettre à jour la rubrique</button>
    </form>
@endsection

