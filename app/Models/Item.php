<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Item extends Model
{
use HasFactory;


protected $fillable = [
'nombre','codigo','categoria','precio','cantidad',
'telefono','email','fecha','estado','notas'
];


protected $casts = [
'precio' => 'decimal:2',
'fecha' => 'date',
];
}