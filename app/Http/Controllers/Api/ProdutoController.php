<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produto;

class ProdutoController extends Controller
{
    public function index()
    {
        return Produto::orderBy('id','desc')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string',
            'preco' => 'required|numeric',
            'descricao' => 'nullable|string',
            'estoque' => 'nullable|integer'
        ]);

        $produto = Produto::create($data);
        return response()->json($produto, 201);
    }

    public function show($id)
    {
        return Produto::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $produto = Produto::findOrFail($id);
        $data = $request->validate([
            'nome' => 'sometimes|required|string',
            'preco' => 'sometimes|required|numeric',
            'descricao' => 'nullable|string',
            'estoque' => 'nullable|integer'
        ]);
        $produto->update($data);
        return response()->json($produto);
    }

    public function destroy($id)
    {
        $produto = Produto::findOrFail($id);
        $produto->delete();
        return response()->json(['message'=>'Produto removido']);
    }
}
