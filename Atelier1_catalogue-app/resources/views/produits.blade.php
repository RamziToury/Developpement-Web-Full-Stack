@extends('layouts.app')

@section('title', 'Produits')

@section('content')

    <h2>Liste des produits</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Categorie</th>
                <th>Prix</th>
                <th>Disponibilite</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($produits as $produit)
                <tr>
                    <td>{{ $produit['id'] }}</td>
                    <td>{{ $produit['nom'] }}</td>
                    <td>{{ $produit['categorie'] }}</td>
                    <td>
                        {{ $produit['prix'] }} MAD
                        @if($produit['prix'] > 5000)
                            <span class="cher">(Produit cher)</span>
                        @endif
                    </td>
                    <td>
                        @if($produit['stock'] > 0)
                            Disponible
                            ({{ $produit['stock'] }})
                        @else
                            <span class="rupture">Rupture de stock</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('produits.detail', ['id' => $produit['id']]) }}">
                            Voir detail
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection
