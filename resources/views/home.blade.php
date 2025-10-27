@extends('layouts.app')

@section('content')
    <h2>Catégories de la bibliothèque</h2>
    <ul>
        @foreach ($categories as $category)
            <li>
                <a href="{{ route('categories.show', $category->id) }}">{{ $category->name }}</a>
            </li>
        @endforeach
    </ul>
@endsection

