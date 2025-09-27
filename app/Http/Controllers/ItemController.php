<?php
namespace App\Http\Controllers;


use App\Models\Item;
use Illuminate\Http\Request;


class ItemController extends Controller
{
public function index()
{
$q = request('q');
$items = Item::when($q, function ($qry) use ($q) {
$qry->where('nombre','like',"%$q%");
$qry->orWhere('codigo','like',"%$q%");
$qry->orWhere('categoria','like',"%$q%");
})
->orderByDesc('id')
->paginate(10)
->withQueryString();


return view('items.index', compact('items','q'));
}


public function create()
{
return view('items.create');
}


public function store(Request $request)
{
$data = $request->validate([
'nombre' => 'required|string|max:255',
'codigo' => 'nullable|string|max:50|unique:items,codigo',
'categoria' => 'nullable|string|max:100',
'precio' => 'nullable|numeric|min:0',
'cantidad' => 'nullable|integer|min:0',
'telefono' => 'nullable|string|max:30',
'email' => 'nullable|email|max:255',
'fecha' => 'nullable|date',
'estado' => 'required|in:activo,inactivo',
'notas' => 'nullable|string|max:2000',
]);


Item::create($data);
return redirect()->route('items.index')->with('success','Registro creado');
}


public function show(Item $item)
{
return view('items.show', compact('item'));
}


public function edit(Item $item)
{
return view('items.edit', compact('item'));
}


public function update(Request $request, Item $item)
{
$data = $request->validate([
'nombre' => 'required|string|max:255',
'codigo' => 'nullable|string|max:50|unique:items,codigo,' . $item->id,
'categoria' => 'nullable|string|max:100',
'precio' => 'nullable|numeric|min:0',
'cantidad' => 'nullable|integer|min:0',
'telefono' => 'nullable|string|max:30',
'email' => 'nullable|email|max:255',
'fecha' => 'nullable|date',
'estado' => 'required|in:activo,inactivo',
'notas' => 'nullable|string|max:2000',
]);


$item->update($data);
return redirect()->route('items.index')->with('success','Registro actualizado');
}


public function destroy(Item $item)
{
$item->delete();
return redirect()->route('items.index')->with('success','Registro eliminado');
}
}