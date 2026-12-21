{{-- PLANTILLA DE FORMULARI: crear o editar --}}
{{-- Per editar: canvia l'action i posa el valor actual a old('camp', $element->camp) --}}
@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Confirmar desactivació</h1>

    <form method="POST" action="{{ route('productes.update',$producte) }}" class="card card-body">
        @csrf
        @method('PUT')
        <div>
            <button type="submit" class="btn btn-danger">Confirmar</button>
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Cancel·lar</a>
        </div>
    </form>
@endsection
