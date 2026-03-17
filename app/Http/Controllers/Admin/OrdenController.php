<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdenController extends Controller
{
    /**
     * Muestra el listado de órdenes con filtros
     */
    public function index(Request $request)
    {
        $query = Pedido::with(['user', 'mesa']);

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Filtro por fecha
        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }

        // Filtro por cliente
        if ($request->filled('cliente')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->cliente . '%');
            });
        }

        $ordenes = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Estadísticas para el header
        $estadisticas = [
            'total' => Pedido::count(),
            'pendientes' => Pedido::whereIn('estado', ['pendiente', 'preparando'])->count(),
            'completados' => Pedido::where('estado', 'entregado')->count(),
            'cancelados' => Pedido::where('estado', 'cancelado')->count(),
        ];

        $estados = ['pendiente', 'preparando', 'listo', 'entregado', 'cancelado'];

        return view('admin.ordenes.index', compact('ordenes', 'estadisticas', 'estados'));
    }

    /**
     * Muestra los detalles de una orden específica
     */
    public function show($id)
    {
        $orden = Pedido::with(['user', 'mesa', 'detalles.producto'])->findOrFail($id);
        
        // Calcular estadísticas de la orden
        $totalProductos = $orden->detalles->sum('cantidad');
        $productosUnicos = $orden->detalles->count();
        
        return view('admin.ordenes.show', compact('orden', 'totalProductos', 'productosUnicos'));
    }

    /**
     * Actualiza el estado de una orden
     */
    public function cambiarEstado(Request $request, $id)
    {
        $orden = Pedido::findOrFail($id);

        $request->validate([
            'estado' => 'required|in:pendiente,preparando,listo,entregado,cancelado',
        ]);

        $orden->update(['estado' => $request->estado]);

        if ($request->estado == 'entregado') {
            $orden->update(['fecha_entrega' => now()]);
        }

        // Si la orden se cancela o entrega, liberar la mesa
        if (in_array($request->estado, ['entregado', 'cancelado']) && $orden->mesa_id) {
            $orden->mesa->update(['estado' => 'libre']);
        }

        return response()->json(['success' => true, 'nuevo_estado' => $orden->estado]);
    }

    /**
     * Obtiene estadísticas generales para gráficos
     */
    public function estadisticas()
    {
        $ventasPorDia = Pedido::where('estado', 'entregado')
                        ->select(
                            DB::raw('DATE(created_at) as fecha'),
                            DB::raw('COUNT(*) as total_ordenes'),
                            DB::raw('SUM(total) as total_ventas')
                        )
                        ->groupBy('fecha')
                        ->orderBy('fecha', 'desc')
                        ->limit(7)
                        ->get();

        $ventasPorEstado = Pedido::select('estado', DB::raw('COUNT(*) as total'))
                            ->groupBy('estado')
                            ->get();

        return response()->json([
            'ventasPorDia' => $ventasPorDia,
            'ventasPorEstado' => $ventasPorEstado
        ]);
    }
}