@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Carros</h1>
    <a href="{{ route('carros.create') }}" class="btn btn-primary">+ Novo Carro</a>
</div>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Modelo</th><th>Marca</th><th>Ano</th>
            <th>Placa</th><th>Motorista</th><th>Ação</th>
        </tr>
    </thead>
    <tbody>
    @foreach($carros as $c)
        <tr>
            <td>{{ $c->modelo }}</td>
            <td>{{ $c->marca }}</td>
            <td>{{ $c->ano }}</td>
            <td>{{ $c->placa }}</td>
            <td>{{ $c->motorista?->nome ?? 'Sem motorista' }}</td>
            <td>
                <form action="{{ route('carros.destroy', $c) }}"
                      method="POST"
                      onsubmit="return confirm('Remover?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Excluir</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
