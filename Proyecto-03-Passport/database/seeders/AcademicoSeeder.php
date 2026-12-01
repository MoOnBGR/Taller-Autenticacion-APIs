<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\Matricula;

class AcademicoSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario de prueba
        User::create([
            'name' => 'Admin Taller',
            'email' => 'admin@taller.cr',
            'password' => Hash::make('Taller2026'),
        ]);

        // Estudiantes
        $estudiantes = [
            ['Ana Lucia','Mora Jimenez','ana.mora@est.utn.ac.cr','118560342','2002-03-15'],
            ['Luis Fernando','Rojas Vega','luis.rojas@est.utn.ac.cr','207890145','2001-07-22'],
            ['Maria Jose','Chaves Soto','maria.chaves@est.utn.ac.cr','402310987','2003-11-05'],
            ['Jose Pablo','Vargas Lopez','jose.vargas@est.utn.ac.cr','115670428','2000-01-30'],
            ['Carla Vanessa','Mendez Ruiz','carla.mendez@est.utn.ac.cr','603450912','2002-09-12'],
            ['Diego Alberto','Castro Mora','diego.castro@est.utn.ac.cr','304560781','2001-04-18'],
            ['Sofia Isabel','Alvarez Diaz','sofia.alvarez@est.utn.ac.cr','207340298','2003-06-25'],
            ['Pablo Esteban','Herrera Cruz','pablo.herrera@est.utn.ac.cr','115890237','2002-12-01'],
            ['Laura Daniela','Torres Rivas','laura.torres@est.utn.ac.cr','503210876','2000-08-09'],
            ['Daniel Eduardo','Solis Mata','daniel.solis@est.utn.ac.cr','118430562','2001-02-14'],
        ];
        foreach ($estudiantes as [$n,$a,$c,$i,$f]) {
            Estudiante::create([
                'nombre'=>$n,'apellidos'=>$a,'correo'=>$c,
                'identificacion'=>$i,'fecha_nacimiento'=>$f,
            ]);
        }

        // Materias
        $materias = [
            ['ITI-621','Tecnologias y Sistemas Web III',4],
            ['ITI-622','Redes y Telematica',4],
            ['ITI-624','Probabilidad y Estadistica',3],
            ['ITI-625','Proyecto Integrador II',4],
            ['ITI-611','Base de Datos II',4],
            ['ITI-612','Programacion Movil',3],
        ];
        foreach ($materias as [$c,$n,$cr]) {
            Materia::create(['codigo'=>$c,'nombre'=>$n,'creditos'=>$cr]);
        }

        // 15 matriculas
        $hoy = now()->toDateString();
        $pares = [
            [1,1],[1,2],[2,1],[2,3],[3,1],[3,4],[4,2],[4,5],
            [5,1],[5,6],[6,3],[7,2],[8,4],[9,5],[10,6],
        ];
        foreach ($pares as [$e,$m]) {
            Matricula::create([
                'estudiante_id'=>$e,'materia_id'=>$m,
                'periodo'=>'2026-3','fecha_matricula'=>$hoy,
            ]);
        }
    }
}