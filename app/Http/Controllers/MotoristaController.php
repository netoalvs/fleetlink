<?php
namespace App\Http\Controllers;

use App\Models\Motorista;
use Illuminate\Http\Request;

class MotoristaController extends Controller
{
    // Lista todos os motoristas
    public function index()
    {
        $motoristas = Motorista::with('carros')->get();
        return view('motoristas.index', compact('motoristas'));
    }

    // Exibe formulário de criação
    public function create()
    {
        return view('motoristas.create');
    }

    // Salva novo motorista
    public function store(Request $request)
    {
        $request->validate([
            'nome'            => 'required|string|max:255',
            'cpf'             => 'required|string|unique:motoristas,cpf',
            'cnh'             => 'required|string|unique:motoristas,cnh',
            'data_nascimento' => 'required|date',
            'validade_cnh'    => 'required|date',
            'telefone'        => 'required|string|max:20',
        ]);

        Motorista::create($request->all());
        return redirect()->route('motoristas.index')
                         ->with('success', 'Motorista cadastrado!');
    }

    // Soft delete
    public function destroy(Motorista $motorista)
    {
        $motorista->delete(); // Soft delete — apenas preenche deleted_at
        return redirect()->route('motoristas.index')
                         ->with('success', 'Motorista removido!');
    }
}