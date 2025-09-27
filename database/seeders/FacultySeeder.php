<?php
namespace Database\Seeders;


use App\Models\Faculty;
use Illuminate\Database\Seeder;


class FacultySeeder extends Seeder
{
public function run(): void
{
$data = [
['nombre' => 'Ingeniería en Sistemas', 'codigo' => 'FIS'],
['nombre' => 'Derecho', 'codigo' => 'FDER'],
['nombre' => 'Arquitectura', 'codigo' => 'FARQ'],
['nombre' => 'Administración', 'codigo' => 'FADM'],
];
foreach ($data as $f) { Faculty::firstOrCreate(['nombre'=>$f['nombre']], $f); }
}
}