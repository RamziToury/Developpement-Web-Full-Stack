@extends('layouts.app')

@section('title', 'A propos')

@section('content')

    <h2>A propos de l'application</h2>

    <p>
        Cette application est un catalogue de produits informatiques realise
        dans le cadre de l'Atelier 1 Laravel du module Developpement Web Full Stack.
    </p>

    <p>
        Elle utilise l'architecture MVC de Laravel : les routes appellent le
        CatalogueController, qui transmet les donnees aux vues Blade.
        Les produits sont stockes dans un tableau PHP, sans base de donnees.
    </p>

    <h3>Technologies utilisees</h3>

    <ul>
        @foreach($technologies as $technologie)
            <li>{{ $technologie }}</li>
        @endforeach
    </ul>

@endsection
