<?php
namespace App\Http\Controllers;


use App\Models\Student;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; 
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;



class StudentController extends Controller
{
public function index()
{
$q = request('q');
$tipo = request('tipo');
$fac = request('fac');
$estado = request('estado');


$students = Student::with('faculty')
->when($q, fn($qry)=> $qry->where(function($q2) use($q){
$q2->where('nombres','like',"%$q%")
->orWhere('apellidos','like',"%$q%")
->orWhere('carne','like',"%$q%")
->orWhere('dpi','like',"%$q%");
}))
->when($tipo, fn($qry)=> $qry->where('tipo',$tipo))
->when($fac, fn($qry)=> $qry->where('faculty_id',$fac))
->when($estado, fn($qry)=> $qry->where('estado',$estado))
->orderByDesc('id')
->paginate(10)
->withQueryString();


$faculties = Faculty::orderBy('nombre')->get();
return view('students.index', compact('students','faculties','q','tipo','fac','estado'));
}

public function destroy(Student $student)
{
    if ($student->dpi_file_path && Storage::disk('public')->exists($student->dpi_file_path)) {
        Storage::disk('public')->delete($student->dpi_file_path);
    }
    $student->delete();
    return redirect()->route('students.index')->with('success','Eliminado');
}


public function create()
{
$faculties = Faculty::orderBy('nombre')->get();
return view('students.create', compact('faculties'));
}

public function edit(Student $student)
{
    $faculties = Faculty::orderBy('nombre')->get();
    return view('students.edit', compact('student','faculties'));
}

public function update(Request $request, Student $student)
{
    $data = $request->validate([
        'tipo'      => 'required|in:estudiante,docente,egresado,administrativo',
        'carne'     => 'nullable|string|max:30|unique:students,carne,' . $student->id,
        'nombres'   => 'required|string|max:120',
        'apellidos' => 'required|string|max:120',
        'dpi'       => 'required|string|max:25|unique:students,dpi,' . $student->id,
        'nit'       => 'nullable|string|max:25',
        'email1'    => 'required|email|max:255',
        'email2'    => 'nullable|email|max:255',
        'telefono1' => 'required|string|max:30',
        'telefono2' => 'nullable|string|max:30',
        'fecha'     => 'nullable|date',
        'estado'    => 'required|in:pendiente,atendido',
        'faculty_id'=> 'required|exists:faculties,id',
        'dpi_file'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('dpi_file')) {
        $data['dpi_file_path'] = $request->file('dpi_file')->store('dpi','public');
    }

    $student->update($data);
    return redirect()->route('students.index')->with('success','Registro actualizado');
}

public function store(Request $request)
{
$data = $request->validate([
'tipo' => 'required|in:estudiante,docente,egresado,administrativo',
'carne' => 'nullable|string|max:30|unique:students,carne',
'nombres' => 'required|string|max:120',
'apellidos' => 'required|string|max:120',
'dpi' => 'required|string|max:25|unique:students,dpi',
'nit' => 'nullable|string|max:25',
'email1' => 'required|email|max:255',
'email2' => 'nullable|email|max:255',
'telefono1' => 'required|string|max:30',
'telefono2' => 'nullable|string|max:30',
'fecha' => 'nullable|date',
'estado' => 'required|in:pendiente,atendido',
'faculty_id'=> 'required|exists:faculties,id',
'dpi_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
]);


if ($request->hasFile('dpi_file')) {
$data['dpi_file_path'] = $request->file('dpi_file')->store('dpi','public');
}


Student::create($data);
return redirect()->route('students.index')->with('success','Solicitud registrada');
}


public function show(Student $student)
{
$student->load('faculty');
return view('students.show', compact('student'));
}
}