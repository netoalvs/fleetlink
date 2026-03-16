<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Motorista;
use App\Models\Carro;

class MotoristaCarroSeeder extends Seeder
{
    public function run(): void
    {
        // Cria motoristas
        $joao = Motorista::create([
            'nome'           => 'João Silva',
            'cpf'            => '123.456.789-00',
            'cnh'            => '12345678901',
            'data_nascimento'=> '1990-05-15',
            'validade_cnh'   => '2028-05-15',
            'telefone'       => '(83) 99999-0001',
        ]);

        $maria = Motorista::create([
            'nome'           => 'Maria Oliveira',
            'cpf'            => '987.654.321-00',
            'cnh'            => '98765432100',
            'data_nascimento'=> '1985-11-22',
            'validade_cnh'   => '2026-11-22',
            'telefone'       => '(83) 99999-0002',
        ]);

        // Cria carro com motorista
        Carro::create([
            'modelo'       => 'Civic',
            'marca'        => 'Honda',
            'ano'          => 2022,
            'placa'        => 'ABC-1234',
            'motorista_id' => $joao->id,
        ]);

        Carro::create([
            'modelo'       => 'Corolla',
            'marca'        => 'Toyota',
            'ano'          => 2021,
            'placa'        => 'DEF-5678',
            'motorista_id' => $joao->id, // João tem 2 carros
        ]);
        // Carro sem motorista
        Carro::create([
            'modelo'       => 'Onix',
            'marca'        => 'Chevrolet',
            'ano'          => 2023,
            'placa'        => 'GHI-9012',
            'motorista_id' => null, // Sem motorista vinculado
        ]);

        // Motorista sem carro
        Motorista::create([
            'nome'           => 'Carlos Souza',
            'cpf'            => '111.222.333-44',
            'cnh'            => '11122233344',
            'data_nascimento'=> '1995-03-10',
            'validade_cnh'   => '2030-03-10',
            'telefone'       => '(83) 99999-0003',
        ]);
    }
}
