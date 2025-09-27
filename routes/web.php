<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StudentController;

Route::get('/', fn() => redirect()->route('items.index'));
Route::resource('items', ItemController::class);
Route::resource('students', StudentController::class);
Route::get('students-export-excel', [StudentController::class,'exportExcel'])->name('students.export.excel');
Route::get('students-export-pdf', [StudentController::class,'exportPdf'])->name('students.export.pdf');


Route::get('/', fn() => redirect()->route('students.index'));