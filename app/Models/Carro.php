<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Carro extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'modelo', 'marca', 'ano', 'placa', 'motorista_id'
    ];

    // Um carro pertence a um motorista (pode ser nulo)
    public function motorista()
    {
        return $this->belongsTo(Motorista::class);
    }
}
