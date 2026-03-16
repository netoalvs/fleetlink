@extends('layouts.app')
@section('content')
<h1>Novo Carro</h1>
<form action="{{ route('carros.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Modelo</label>
        <input type="text" name="modelo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Marca</label>
        <input type="text" name="marca" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Ano</label>
        <input type="number" name="ano" class="form-control"
               min="1900" max="2100" required>
    </div>
    <div class="mb-3">
        <label>Placa</label>
        <input type="text" name="placa" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Motorista (opcional)</label>
        <select name="motorista_id" class="form-control">
            <option value="">-- Sem motorista --</option>
            @foreach($motoristas as $mot)
                <option value="{{ $mot->id }}">{{ $mot->nome }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="{{ route('carros.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
