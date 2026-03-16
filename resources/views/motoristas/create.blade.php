@extends('layouts.app')
@section('content')
<h1>Novo Motorista</h1>
<form action="{{ route('motoristas.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>CPF</label>
        <input type="text" name="cpf" class="form-control"
               placeholder="000.000.000-00" required>
    </div>
    <div class="mb-3">
        <label>CNH</label>
        <input type="text" name="cnh" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Data de Nascimento</label>
        <input type="date" name="data_nascimento" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Validade da CNH</label>
        <input type="date" name="validade_cnh" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Telefone</label>
        <input type="text" name="telefone" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="{{ route('motoristas.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection