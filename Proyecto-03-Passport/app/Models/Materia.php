<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $table = 'materias';
    protected $fillable = ['codigo','nombre','creditos'];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }
}