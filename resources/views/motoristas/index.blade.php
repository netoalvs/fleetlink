@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Motoristas</h1>
    <a href="{{ route('motoristas.create') }}" class="btn btn-primary">
        + Novo Motorista
    </a>
</div>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nome</th><th>CPF</th><th>CNH</th>
            <th>Nascimento</th><th>Val. CNH</th>
            <th>Telefone</th><th>Carros</th><th>Ação</th>
        </tr>
    </thead>
    <tbody>
    @foreach($motoristas as $m)
        <tr>
            <td>{{ $m->nome }}</td>
            <td>{{ $m->cpf }}</td>
            <td>{{ $m->cnh }}</td>
            <td>{{ $m->data_nascimento }}</td>
            <td>{{ $m->validade_cnh }}</td>
            <td>{{ $m->telefone }}</td>
            <td>{{ $m->carros->count() }}</td>
            <td>
                <form action="{{ route('motoristas.destroy', $m) }}"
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
