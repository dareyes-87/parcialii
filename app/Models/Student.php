<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Student extends Model
{
use HasFactory;


protected $fillable = [
'tipo','carne','nombres','apellidos','dpi','nit','email1','email2',
'telefono1','telefono2','fecha','estado','dpi_file_path','faculty_id'
];


protected $casts = [
'fecha' => 'date',
];


public function faculty()
{
return $this->belongsTo(Faculty::class);
}
}