<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiClient extends Model
{
    protected $fillable = ['nombre', 'api_key', 'activo', 'ultimo_uso_at'];

    // El hash de la clave nunca sale en una respuesta
    protected $hidden = ['api_key'];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'ultimo_uso_at' => 'datetime',
        ];
    }
}
