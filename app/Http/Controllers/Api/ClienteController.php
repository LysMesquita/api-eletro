<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function index() { return Cliente::orderBy('id','desc')->get(); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome'=>'required|string',
            'email'=>'required|email|unique:clientes,email',
            'telefone'=>'nullable|string',
            'endereco'=>'nullable|string'
        ]);
        return response()->json(Cliente::create($data), 201);
    }

    public function show($id) { return Cliente::findOrFail($id); }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);
        $data = $request->validate([
            'nome'=>'sometimes|required|string',
            'email'=>'sometimes|required|email|unique:clientes,email,'.$id,
            'telefone'=>'nullable|string',
            'endereco'=>'nullable|string'
        ]);
        $cliente->update($data);
        return response()->json($cliente);
    }

    public function destroy($id) { Cliente::findOrFail($id)->delete(); return response()->json(['message'=>'Cliente removido']); }
}
