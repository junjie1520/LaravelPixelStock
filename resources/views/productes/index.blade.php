@foreach ($productes as $producte)
    <tr>
        <td>{{ $producte->sku }}</td>
        <td>{{ $producte->nom }}</td>
        <td>{{ $producte->plataforma->value }}</td>
        <td>{{ number_format($producte->preu,2,',','.')}}</td>
    </tr>
    <br>
@endforeach
