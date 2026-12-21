@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Productes</h1>
    </div>
    <a href="{{ route('productes.create') }}" class="btn btn-success">Nou producte</a>
    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>SKU</th>
            <th>Nom</th>
            <th>Plataforma</th>
            <th>Preu venda</th>
            <th>Categoria</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($productes as $producte)
            <tr>
                <td>{{ $producte->sku }}</td>
                <td>{{ $producte->nom }}</td>
                <td>{{ $producte->plataforma->value }}</td>
                <td>{{ number_format($producte->preu_venda, 2, ',','.')}}€</td>
                <td>{{ $producte->categoria?->nom ?? 'Sense categoria' }}</td>
                <td class="text-end">
                    <a href="{{ route('productes.show', $producte) }}" class="btn btn-sm btn-outline-primary">Veure</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-muted">No hi ha cap element.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
@extends('layouts.app')
