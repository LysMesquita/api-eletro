<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Produto;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function index()
    {
        return Pedido::with('cliente','produtos')->orderBy('id','desc')->get();
    }

    public function store(Request $request)
    {
        // payload esperado:
        // { "cliente_id":1, "status":"pendente", "itens":[{"produto_id":1,"quantidade":2},{"produto_id":2,"quantidade":1}] }

        $data = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'status' => 'nullable|string',
            'itens' => 'required|array|min:1'
        ]);

        DB::beginTransaction();
        try {
            $pedido = Pedido::create([
                'cliente_id' => $data['cliente_id'],
                'valor_total' => 0,
                'status' => $data['status'] ?? 'pendente'
            ]);

            $total = 0;
            foreach($data['itens'] as $it){
                $produto = Produto::findOrFail($it['produto_id']);
                $quant = intval($it['quantidade']);
                $preco_unit = $produto->preco;
                $subtotal = $preco_unit * $quant;

                $pedido->produtos()->attach($produto->id, [
                    'quantidade' => $quant,
                    'preco_unitario' => $preco_unit,
                    'subtotal' => $subtotal
                ]);

                $total += $subtotal;
            }

            $pedido->valor_total = $total;
            $pedido->save();

            DB::commit();
            return response()->json($pedido->load('cliente','produtos'), 201);
        } catch(\Exception $e){
            DB::rollBack();
            return response()->json(['message'=>'Erro ao criar pedido','error'=>$e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        return Pedido::with('cliente','produtos')->findOrFail($id);
    }

    public function destroy($id)
    {
        Pedido::findOrFail($id)->delete();
        return response()->json(['message'=>'Pedido removido']);
    }
}
