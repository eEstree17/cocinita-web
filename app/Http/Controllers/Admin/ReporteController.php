<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    /**
     * Muestra la página principal de reportes con DATOS REALES
     */
    public function index()
    {
        // =============================================
        // VENTAS TOTALES (todas las ventas entregadas)
        // =============================================
        $totalVentas = Pedido::where('estado', 'entregado')->sum('total');
        
        // =============================================
        // TOTAL DE PEDIDOS
        // =============================================
        $totalPedidos = Pedido::count();
        
        // =============================================
        // CLIENTES NUEVOS (este mes)
        // =============================================
        $nuevosClientes = User::whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->count();
        
        // =============================================
        // TICKET PROMEDIO
        // =============================================
        $ticketPromedio = Pedido::where('estado', 'entregado')->avg('total') ?? 0;
        
        // =============================================
        // VENTAS POR DÍA (últimos 7 días)
        // =============================================
        $dias = [];
        $ventasPorDia = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $fecha = now()->subDays($i)->format('Y-m-d');
            $dias[] = now()->subDays($i)->format('D');
            
            $total = Pedido::whereDate('created_at', $fecha)
                     ->where('estado', 'entregado')
                     ->sum('total');
            
            $ventasPorDia[] = $total ?: 0;
        }
        
        // =============================================
        // PRODUCTOS MÁS VENDIDOS
        // =============================================
        $productosMasVendidos = DB::table('detalle_pedidos')
                                ->join('productos', 'detalle_pedidos.producto_id', '=', 'productos.id')
                                ->select(
                                    'productos.nombre',
                                    DB::raw('SUM(detalle_pedidos.cantidad) as total_vendido')
                                )
                                ->groupBy('productos.id', 'productos.nombre')
                                ->orderBy('total_vendido', 'desc')
                                ->limit(5)
                                ->get();
        
        // =============================================
        // TOTAL DE PRODUCTOS VENDIDOS
        // =============================================
        $totalProductosVendidos = DB::table('detalle_pedidos')->sum('cantidad');
        
        // =============================================
        // ÚLTIMOS 5 PEDIDOS
        // =============================================
        $ultimosPedidos = Pedido::with('user')
                          ->latest()
                          ->limit(5)
                          ->get();
        
        // =============================================
        // VENTAS POR CATEGORÍA
        // =============================================
        $ventasPorCategoria = DB::table('detalle_pedidos')
                              ->join('productos', 'detalle_pedidos.producto_id', '=', 'productos.id')
                              ->join('categorias', 'productos.categoria_id', '=', 'categorias.id')
                              ->select(
                                  'categorias.nombre',
                                  DB::raw('SUM(detalle_pedidos.cantidad * detalle_pedidos.precio_unitario) as total')
                              )
                              ->groupBy('categorias.id', 'categorias.nombre')
                              ->orderBy('total', 'desc')
                              ->get();
        
        // Calcular porcentajes para el gráfico
        $totalGeneral = $ventasPorCategoria->sum('total');
        $categoriasData = [];
        foreach ($ventasPorCategoria as $cat) {
            $porcentaje = $totalGeneral > 0 ? round(($cat->total / $totalGeneral) * 100) : 0;
            $categoriasData[] = [
                'nombre' => $cat->nombre,
                'porcentaje' => $porcentaje,
                'total' => $cat->total
            ];
        }
        
        return view('admin.reportes.index', compact(
            'totalVentas',
            'totalPedidos',
            'nuevosClientes',
            'ticketPromedio',
            'dias',
            'ventasPorDia',
            'productosMasVendidos',
            'totalProductosVendidos',
            'ultimosPedidos',
            'categoriasData'
        ));
    }

    /**
     * Reporte de ventas con filtros por fecha
     */
    public function ventas(Request $request)
    {
        // Validar fechas
        $fechaInicio = $request->get('fecha_inicio', now()->startOfMonth()->format('Y-m-d'));
        $fechaFin = $request->get('fecha_fin', now()->endOfMonth()->format('Y-m-d'));

        // Obtener ventas del período
        $ventas = Pedido::whereBetween('created_at', [$fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59'])
                    ->where('estado', 'entregado')
                    ->get();

        // Calcular métricas
        $totalVentas = $ventas->sum('total');
        $totalPedidos = $ventas->count();
        $promedioPorPedido = $totalPedidos > 0 ? $totalVentas / $totalPedidos : 0;

        // Ventas agrupadas por día
        $ventasPorDia = Pedido::whereBetween('created_at', [$fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59'])
                        ->where('estado', 'entregado')
                        ->select(
                            DB::raw('DATE(created_at) as fecha'),
                            DB::raw('COUNT(*) as cantidad'),
                            DB::raw('SUM(total) as total')
                        )
                        ->groupBy('fecha')
                        ->orderBy('fecha')
                        ->get();

        return view('admin.reportes.ventas', compact(
            'fechaInicio',
            'fechaFin',
            'totalVentas',
            'totalPedidos',
            'promedioPorPedido',
            'ventasPorDia'
        ));
    }

    /**
     * Reporte de inventario
     */
    public function inventario()
    {
        // Obtener productos con sus categorías
        $productos = Producto::with('categoria')
                    ->orderBy('stock', 'asc')
                    ->get();

        // Calcular métricas
        $totalProductos = $productos->count();
        
        // Productos bajo stock (stock <= stock_minimo)
        $productosBajoStock = $productos->filter(function($p) {
            return $p->stock <= $p->stock_minimo;
        })->count();

        // Calcular valor del inventario (usando precio si no existe costo)
        $valorInventario = $productos->sum(function($p) {
            // Si existe la columna costo, úsala, si no, usa precio
            $valorUnitario = $p->costo ?? $p->precio;
            return $valorUnitario * $p->stock;
        });

        return view('admin.reportes.inventario', compact(
            'productos',
            'totalProductos',
            'productosBajoStock',
            'valorInventario'
        ));
    }
}