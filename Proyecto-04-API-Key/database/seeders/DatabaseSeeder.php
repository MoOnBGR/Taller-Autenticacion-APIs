<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\Matricula;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create(['name' => 'Usuario Prueba', 'email' => 'test@example.com']);

        $materias = collect([
            ['IC-101', 'Introducción a la Programación', 4],
            ['IC-102', 'Bases de Datos', 4],
            ['IC-103', 'Redes de Computadoras', 3],
            ['IC-104', 'Sistemas Operativos', 3],
            ['IC-105', 'Tecnologías Web', 4],
            ['IC-106', 'Probabilidad y Estadística', 3],
        ])->map(fn ($m) => Materia::create(['codigo' => $m[0], 'nombre' => $m[1], 'creditos' => $m[2]]));

        $estudiantes = Estudiante::factory(10)->create();

        $pares = collect();
        while ($pares->count() < 15) {
            $e = $estudiantes->random();
            $m = $materias->random();
            $pares->put($e->id.'-'.$m->id, [
                'estudiante_id' => $e->id,
                'materia_id' => $m->id,
                'periodo' => '2026-II',
                'fecha_matricula' => now()->toDateString(),
            ]);
        }
        $pares->each(fn ($p) => Matricula::create($p));
    }
}
