@extends('layouts.app')

@section('content')

    <div class="d-flex justify-content-between mb-3">

        <h2>Liste des produits</h2>

        <a href="{{ route('products.create') }}"
           class="btn btn-primary">
            Ajouter un produit
        </a>

    </div>

    {{-- Activité 3 : statistiques --}}
    <div class="row mb-3">

        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="card-title">Nombre de produits</h6>
                    <p class="fs-4 mb-0">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="card-title">Quantite totale</h6>
                    <p class="fs-4 mb-0">{{ $totalQuantity }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="card-title">Valeur du stock</h6>
                    <p class="fs-4 mb-0">{{ number_format($stockValue, 2, ',', ' ') }} DH</p>
                </div>
            </div>
        </div>

    </div>

    {{-- Activité 1 : recherche par nom --}}
    <form action="{{ route('products.index') }}"
          method="GET"
          class="row g-2 mb-3">

        <div class="col">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Rechercher un produit par son nom"
                value="{{ $search }}">
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">
                Rechercher
            </button>

            @if($search !== '')
                <a href="{{ route('products.index') }}"
                   class="btn btn-outline-secondary">
                    Reinitialiser
                </a>
            @endif
        </div>

    </form>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantite</th>
                <th>Etat du stock</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($products as $product)

                <tr>
                    <td>{{ $product->id }}</td>

                    <td>{{ $product->name }}</td>

                    <td>{{ $product->price }} DH</td>

                    <td>{{ $product->quantity }}</td>

                    {{-- Activité 2 : état du stock --}}
                    <td>
                        @if($product->quantity == 0)
                            <span class="badge bg-danger">Rupture de stock</span>
                        @elseif($product->quantity <= 5)
                            <span class="badge bg-warning text-dark">Stock faible</span>
                        @else
                            <span class="badge bg-success">Disponible</span>
                        @endif
                    </td>

                    <td>

                        <a href="{{ route('products.show', $product) }}"
                           class="btn btn-info btn-sm">
                            Voir
                        </a>

                        <a href="{{ route('products.edit', $product) }}"
                           class="btn btn-warning btn-sm">
                            Modifier
                        </a>

                        <form
                            action="{{ route('products.destroy', $product) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Supprimer ?')">
                                Supprimer
                            </button>
                        </form>

                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" class="text-center">
                        Aucun produit disponible
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>

@endsection
