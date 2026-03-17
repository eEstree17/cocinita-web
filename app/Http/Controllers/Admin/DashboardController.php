<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // =============================================
        // 1. VENTAS DE HOY
        // =============================================
        $totalVentasHoy = Pedido::whereDate('created_at', today())
                            ->where('estado', 'entregado')
                            ->sum('total');
        
        // Si no hay ventas hoy, dejar en 0
        if (!$totalVentasHoy) {
            $totalVentasHoy = 0;
        }

        // =============================================
        // 2. PEDIDOS PENDIENTES
        // =============================================
        $pedidosPendientes = Pedido::whereIn('estado', ['pendiente', 'preparando'])
                               ->count();

        // =============================================
        // 3. PRODUCTOS BAJO STOCK
        // =============================================
        // Verificar si las columnas existen antes de usar whereRaw
        try {
            $productosBajoStock = Producto::whereRaw('stock <= stock_minimo')->count();
        } catch (\Exception $e) {
            $productosBajoStock = 0; // Si hay error, mostrar 0
        }

        // =============================================
        // 4. USUARIOS REGISTRADOS
        // =============================================
        $usuariosRegistrados = User::count();

        // =============================================
        // 5. NUEVOS USUARIOS ESTA SEMANA
        // =============================================
        $nuevosUsuarios = User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                          ->count();

        // =============================================
        // 6. VENTAS DE LOS ÚLTIMOS 7 DÍAS (para la gráfica)
        // =============================================
        $ventasSemanales = [];
        for ($i = 6; $i >= 0; $i--) {
            $fecha = now()->subDays($i)->toDateString();
            $total = Pedido::whereDate('created_at', $fecha)
                     ->where('estado', 'entregado')
                     ->sum('total');
            
            // Si no hay ventas ese día, poner 0
            $ventasSemanales[] = $total ?: 0;
        }

        // =============================================
        // 7. PRODUCTOS MÁS VENDIDOS
        // =============================================
        try {
            $productosMasVendidos = DB::table('detalle_pedidos')
                                    ->join('productos', 'detalle_pedidos.producto_id', '=', 'productos.id')
                                    ->select('productos.nombre', DB::raw('SUM(detalle_pedidos.cantidad) as total_vendido'))
                                    ->groupBy('productos.id', 'productos.nombre')
                                    ->orderBy('total_vendido', 'desc')
                                    ->limit(5)
                                    ->get();
        } catch (\Exception $e) {
            $productosMasVendidos = collect([]); // Vacío si hay error
        }

        // =============================================
        // 8. PEDIDOS RECIENTES
        // =============================================
        try {
            $pedidosRecientes = Pedido::with('user')
                                ->orderBy('created_at', 'desc')
                                ->limit(5)
                                ->get();
        } catch (\Exception $e) {
            $pedidosRecientes = collect([]); // Vacío si hay error
        }

        // =============================================
        // ENVIAR TODAS LAS VARIABLES A LA VISTA
        // =============================================
        return view('admin.dashboard', compact(
            'totalVentasHoy',
            'pedidosPendientes',
            'productosBajoStock',
            'usuariosRegistrados',
            'nuevosUsuarios',
            'ventasSemanales',
            'productosMasVendidos',
            'pedidosRecientes'
        ));
    }
}