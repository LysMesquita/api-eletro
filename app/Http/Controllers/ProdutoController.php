<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    // Listar todos os produtos
    public function index()
    {
        return Produto::all();
    }

    // Criar novo produto
    public function store(Request $request)
    {
        $produto = Produto::create($request->all());
        return response()->json($produto, 201);
    }

    // Mostrar produto por ID
    public function show($id)
    {
        return Produto::findOrFail($id);
    }

    // Atualizar produto
    public function update(Request $request, $id)
    {
        $produto = Produto::findOrFail($id);
        $produto->update($request->all());
        return $produto;
    }

    // Excluir produto
    public function destroy($id)
    {
        Produto::destroy($id);
        return response()->json(['mensagem' => 'Produto apagado']);
    }
}
