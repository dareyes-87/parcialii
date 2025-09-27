<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up(): void
{
Schema::create('items', function (Blueprint $table) {
$table->id();
$table->string('nombre'); // ej: Producto/Alumno/Paciente
$table->string('codigo')->nullable()->unique(); // ej: SKU/Carnet/Historia
$table->string('categoria')->nullable(); // ej: Grado/Depto/Área
$table->decimal('precio',10,2)->nullable(); // ej: Precio/Salario/Costo
$table->integer('cantidad')->nullable(); // ej: Stock/Cupo/Unidades
$table->string('telefono')->nullable();
$table->string('email')->nullable();
$table->date('fecha')->nullable(); // ej: Nacimiento/Ingreso
$table->enum('estado', ['activo','inactivo'])->default('activo');
$table->text('notas')->nullable();
$table->timestamps();
});
}


public function down(): void
{
Schema::dropIfExists('items');
}
};