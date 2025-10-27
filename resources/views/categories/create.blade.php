@extends('layouts.app')

@section('content')
    <h2>Creer une rebrique</h2>

    <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <label for="name"><b>Nom de la rebrique :</b></label>
        <input type="string" placeholder="Veuillez saisir votre nom de la rebrique..." id="name" name="name" />

        <button type="submit">Ajouter la rebrique</button>
    </form>
@endsection
