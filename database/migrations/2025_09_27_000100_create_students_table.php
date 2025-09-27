<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up(): void
{
Schema::create('students', function (Blueprint $table) {
$table->id();
$table->enum('tipo', ['estudiante','docente','egresado','administrativo'])->default('estudiante');
$table->string('carne')->nullable()->unique();
$table->string('nombres');
$table->string('apellidos');
$table->string('dpi')->unique();
$table->string('nit')->nullable();
$table->string('email1');
$table->string('email2')->nullable();
$table->string('telefono1');
$table->string('telefono2')->nullable();
$table->date('fecha')->nullable();
$table->enum('estado', ['pendiente','atendido'])->default('pendiente');
$table->string('dpi_file_path')->nullable(); // almacenamiento del DPI
$table->foreignId('faculty_id')->constrained('faculties')->cascadeOnUpdate()->restrictOnDelete();
$table->timestamps();
});
}


public function down(): void
{
Schema::dropIfExists('students');
}
};