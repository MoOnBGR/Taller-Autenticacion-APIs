<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estudiante extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'apellidos', 'correo', 'identificacion', 'fecha_nacimiento'];

    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class);
    }
}
