<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    protected $fillable = ['nombre','apellidos','correo','identificacion','fecha_nacimiento'];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }
}