<?php
namespace Database\Seeders;


use App\Models\Item;
use Illuminate\Database\Seeder;


class ItemSeeder extends Seeder
{
public function run(): void
{
$faker = \Faker\Factory::create('es_ES');
for ($i=1; $i<=12; $i++) {
Item::create([
'nombre' => $faker->words(2, true),
'codigo' => 'ITM-'.str_pad((string)$i, 4, '0', STR_PAD_LEFT),
'categoria' => $faker->randomElement(['General','A','B','C']),
'precio' => $faker->randomFloat(2, 5, 5000),
'cantidad' => $faker->numberBetween(0, 200),
'telefono' => $faker->phoneNumber(),
'email' => $faker->safeEmail(),
'fecha' => $faker->dateTimeBetween('-5 years','now'),
'estado' => $faker->randomElement(['activo','inactivo']),
'notas' => $faker->optional()->sentence(10),
]);
}
}
}