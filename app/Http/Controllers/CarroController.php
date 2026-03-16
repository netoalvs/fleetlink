<?php
namespace App\Http\Controllers;

use App\Models\Carro;
use App\Models\Motorista;
use Illuminate\Http\Request;

class CarroController extends Controller
{
    public function index()
    {
        $carros = Carro::with('motorista')->get();
        return view('carros.index', compact('carros'));
    }

    public function create()
    {
        // Passa lista de motoristas para o formulário
        $motoristas = Motorista::all();
        return view('carros.create', compact('motoristas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'modelo'       => 'required|string|max:255',
            'marca'        => 'required|string|max:255',
            'ano'          => 'required|integer|min:1900|max:2100',
            'placa'        => 'required|string|unique:carros,placa',
            'motorista_id' => 'nullable|exists:motoristas,id',
        ]);

        Carro::create($request->all());
        return redirect()->route('carros.index')
                         ->with('success', 'Carro cadastrado!');
    }

    public function destroy(Carro $carro)
    {
        $carro->delete();
        return redirect()->route('carros.index')
                         ->with('success', 'Carro removido!');
    }
}
