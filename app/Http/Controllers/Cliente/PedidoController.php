<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::where('user_id', Auth::id())
                    ->withCount('detalles')
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
        
        return view('cliente.pedidos.index', compact('pedidos'));
    }

    public function show($id)
    {
        $pedido = Pedido::where('user_id', Auth::id())
                    ->with(['detalles.producto', 'mesa'])
                    ->findOrFail($id);
        
        return view('cliente.pedidos.show', compact('pedido'));
    }

    public function cancelar($id)
    {
        $pedido = Pedido::where('user_id', Auth::id())
                    ->whereIn('estado', ['pendiente'])
                    ->findOrFail($id);
        
        $pedido->update(['estado' => 'cancelado']);

        return back()->with('success', 'Pedido cancelado exitosamente');
    }

    public function pagar(Request $request, $id)
{
    $pedido = Pedido::where('user_id', Auth::id())->findOrFail($id);
    
    if ($pedido->estado !== 'pendiente') {
        return redirect()->back()->with('error', 'Este pedido ya no puede ser pagado');
    }
    
    $request->validate([
        'metodo_pago' => 'required|in:efectivo,tarjeta,transferencia'
    ]);
    
    $datosActualizacion = [
        'metodo_pago' => $request->metodo_pago,
        'estado_pago' => 'pagado',
    ];
    
    // Según el método de pago, se maneja diferente
    if ($request->metodo_pago === 'efectivo') {
        $datosActualizacion['estado'] = 'preparando';
        $mensaje = 'Pedido confirmado. Pagarás en efectivo al recibir.';
        
    } elseif ($request->metodo_pago === 'transferencia') {
        $datosActualizacion['estado'] = 'pendiente_pago';
        $datosActualizacion['referencia_transferencia'] = $request->referencia;
        $datosActualizacion['estado_pago'] = 'pendiente_confirmacion';
        $mensaje = 'Registramos tu solicitud de pago por transferencia. Comenzaremos a preparar tu pedido una vez confirmado el pago.';
        
    } elseif ($request->metodo_pago === 'tarjeta') {
        // Aquí iría la integración con Stripe
        // Por ahora, simulamos pago exitoso
        $datosActualizacion['estado'] = 'preparando';
        $datosActualizacion['ultimos_digitos'] = substr($request->numero_tarjeta ?? '****', -4);
        $mensaje = 'Pago con tarjeta procesado exitosamente. Tu pedido está en preparación.';
    }
    
    $pedido->update($datosActualizacion);
    
    return redirect()->route('cliente.pedidos.show', $pedido->id)
        ->with('success', $mensaje);
}
}