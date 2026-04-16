<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Carrito;
use App\Models\CarritoItem;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\DetallePedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class CarritoController extends Controller
{
    /**
     * Muestra el carrito de compras
     */
    public function index()
    {
        $carrito = $this->getCarrito();
        return view('cliente.carrito', compact('carrito'));
    }

    /**
     * Agrega un producto al carrito
     */
    public function agregar(Request $request, $productoId)
    {
        // Verificar si el usuario está logueado
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'no_auth',
                'message' => 'Debes iniciar sesión para agregar productos al carrito'
            ], 401);
        }

        // Buscar el producto
        $producto = Producto::findOrFail($productoId);
        
        // Validar stock
        $cantidad = $request->cantidad ?? 1;
        
        if ($cantidad < 1) {
            return response()->json([
                'success' => false,
                'error' => 'cantidad_invalida',
                'message' => 'La cantidad debe ser al menos 1'
            ], 400);
        }
        
        // Validar stock disponible
        if ($producto->stock < $cantidad) {
            return response()->json([
                'success' => false,
                'error' => 'sin_stock',
                'message' => "Stock insuficiente. Solo hay {$producto->stock} unidades disponibles.",
                'stock_disponible' => $producto->stock
            ], 400);
        }
        
        // Verificar si el producto está disponible
        if (!$producto->disponible) {
            return response()->json([
                'success' => false,
                'error' => 'no_disponible',
                'message' => 'Este producto no está disponible actualmente.'
            ], 400);
        }
        
        // Obtener o crear carrito
        $carrito = $this->getCarrito();
        
        // Buscar si el producto ya está en el carrito
        $item = $carrito->items()->where('producto_id', $productoId)->first();
        
        if ($item) {
            // Verificar que la nueva cantidad no exceda el stock
            $nuevaCantidad = $item->cantidad + $cantidad;
            if ($producto->stock < $nuevaCantidad) {
                return response()->json([
                    'success' => false,
                    'error' => 'stock_excedido',
                    'message' => "No puedes agregar más. Ya tienes {$item->cantidad} en tu carrito. Stock disponible: {$producto->stock}",
                    'cantidad_actual' => $item->cantidad,
                    'stock_maximo' => $producto->stock
                ], 400);
            }
            $item->update(['cantidad' => $nuevaCantidad]);
        } else {
            $carrito->items()->create([
                'producto_id' => $productoId,
                'cantidad' => $cantidad,
                'notas' => $request->notas,
                'modificadores' => $request->modificadores,
                'precio_unitario' => $producto->precio
            ]);
        }
        
        // Recalcular total del carrito
        $carrito->total = $carrito->items->sum('subtotal');
        $carrito->save();
        
        $carrito->load('items.producto');
        
        return response()->json([
            'success' => true,
            'message' => 'Producto agregado al carrito',
            'producto' => $producto->nombre,
            'cantidad' => $carrito->items->sum('cantidad'),
            'total_items' => $carrito->items->sum('cantidad'),
            'total' => '$' . number_format($carrito->total, 2),
            'stock_restante' => $producto->stock - ($item ? $item->cantidad : $cantidad)
        ]);
    }

    /**
     * Actualiza la cantidad de un item en el carrito
     */
    public function actualizar(Request $request, $itemId)
    {
        try {
            $item = CarritoItem::findOrFail($itemId);
            
            // Verificar que el item pertenece al carrito del usuario
            if ($item->carrito->user_id != Auth::id()) {
                return response()->json([
                    'success' => false,
                    'error' => 'unauthorized',
                    'message' => 'No autorizado'
                ], 403);
            }
            
            $request->validate([
                'cantidad' => 'required|integer|min:1'
            ]);
            
            $nuevaCantidad = $request->cantidad;
            $producto = $item->producto;
            
            // Validar stock disponible
            if ($nuevaCantidad > $producto->stock) {
                return response()->json([
                    'success' => false,
                    'error' => 'sin_stock',
                    'message' => "No hay suficiente stock. Solo hay {$producto->stock} unidades disponibles.",
                    'stock_maximo' => $producto->stock,
                    'cantidad_actual' => $item->cantidad
                ], 400);
            }
            
            $item->update(['cantidad' => $nuevaCantidad]);
            
            // Recalcular total del carrito
            $carrito = $item->carrito;
            $carrito->total = $carrito->items->sum('subtotal');
            $carrito->save();
            
            return response()->json([
                'success' => true,
                'subtotal' => '$' . number_format($item->subtotal, 2),
                'total' => '$' . number_format($carrito->total, 2),
                'total_items' => $carrito->items->sum('cantidad'),
                'stock_restante' => $producto->stock - $nuevaCantidad,
                'cantidad' => $nuevaCantidad
            ]);
            
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'not_found',
                'message' => 'El producto ya no está en tu carrito'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'server_error',
                'message' => 'Error del servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Elimina un item del carrito
     */
    public function eliminar($itemId)
    {
        try {
            $item = CarritoItem::findOrFail($itemId);
            
            // Verificar que el item pertenece al carrito del usuario
            if ($item->carrito->user_id != Auth::id()) {
                return response()->json([
                    'success' => false,
                    'error' => 'unauthorized',
                    'message' => 'No autorizado'
                ], 403);
            }
            
            $item->delete();
            
            // Actualizar total del carrito
            $carrito = $item->carrito;
            $carrito->total = $carrito->items->sum('subtotal');
            $carrito->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Producto eliminado del carrito',
                'total_items' => $carrito->items->sum('cantidad'),
                'total' => '$' . number_format($carrito->total, 2),
                'carrito_vacio' => $carrito->items->isEmpty()
            ]);
            
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'not_found',
                'message' => 'El producto ya no estaba en tu carrito'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'server_error',
                'message' => 'Error del servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Procesa el checkout del carrito
     */
    public function checkout(Request $request)
    {
        try {
            // Verificar si el usuario está logueado
            if (!Auth::check()) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Debes iniciar sesión para realizar el pedido'
                    ], 401);
                }
                return redirect()->route('login')->with('error', 'Debes iniciar sesión para realizar el pedido');
            }
            
            $carrito = $this->getCarrito();
            
            if ($carrito->items->isEmpty()) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'El carrito está vacío'
                    ], 400);
                }
                return redirect()->route('cliente.carrito.index')->with('error', 'El carrito está vacío');
            }
            
            // VALIDAR STOCK DE TODOS LOS PRODUCTOS ANTES DE PROCESAR
            foreach ($carrito->items as $item) {
                $producto = $item->producto;
                
                if ($producto->stock < $item->cantidad) {
                    $mensaje = "Stock insuficiente para '{$producto->nombre}'. Disponible: {$producto->stock}";
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => $mensaje
                        ], 400);
                    }
                    return redirect()->route('cliente.carrito.index')->with('error', $mensaje);
                }
                
                if (!$producto->disponible) {
                    $mensaje = "El producto '{$producto->nombre}' ya no está disponible";
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => $mensaje
                        ], 400);
                    }
                    return redirect()->route('cliente.carrito.index')->with('error', $mensaje);
                }
            }
            
            // Validar tipo de pedido
            $rules = [
                'tipo' => 'required|in:local,domicilio,para_llevar',
                'notas' => 'nullable|string|max:500'
            ];
            
            // Solo validar dirección si el tipo es domicilio
            if ($request->tipo === 'domicilio') {
                $rules['direccion_entrega'] = 'required|string|max:500';
            }
            
            try {
                $validated = $request->validate($rules);
            } catch (ValidationException $e) {
                if ($request->ajax() || $request->wantsJson()) {
                    $errors = $e->errors();
                    $firstError = reset($errors);
                    return response()->json([
                        'success' => false,
                        'message' => is_array($firstError) ? $firstError[0] : 'Error de validación'
                    ], 422);
                }
                return redirect()->back()->withErrors($e->errors())->withInput();
            }
            
            // Crear pedido
            $pedido = Pedido::create([
                'user_id' => Auth::id(),
                'tipo' => $request->tipo,
                'estado' => 'pendiente',
                'subtotal' => $carrito->total,
                'impuesto' => $carrito->total * 0.16,
                'total' => $carrito->total * 1.16,
                'notas' => $request->notas,
                'direccion_entrega' => $request->tipo === 'domicilio' ? $request->direccion_entrega : null,
            ]);
            
            // Crear detalles y ACTUALIZAR STOCK
            foreach ($carrito->items as $item) {
                DetallePedido::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $item->producto_id,
                    'cantidad' => $item->cantidad,
                    'precio_unitario' => $item->producto->precio,
                    'subtotal' => $item->producto->precio * $item->cantidad,
                    'notas' => $item->notas,
                    'modificadores' => $item->modificadores,
                ]);
                
                // ACTUALIZAR STOCK (restar cantidad)
                $item->producto->decrement('stock', $item->cantidad);
            }
            
            // Vaciar carrito
            $carrito->items()->delete();
            $carrito->total = 0;
            $carrito->save();
            
            // Obtener la ruta para redirigir
            $redirectUrl = route('cliente.pedidos.show', $pedido->id);
            
            // Si es una petición AJAX, devolver JSON con los datos del pedido
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pedido realizado exitosamente',
                    'pedido' => [
                        'id' => $pedido->id,
                        'total' => '$' . number_format($pedido->total, 2),
                        'tipo' => $pedido->tipo,
                        'estado' => $pedido->estado,
                        'subtotal' => '$' . number_format($pedido->subtotal, 2),
                        'fecha' => $pedido->created_at->format('d/m/Y H:i')
                    ],
                    'redirect_url' => $redirectUrl
                ]);
            }
            
            // Si es una petición normal, redirigir
            return redirect()->to($redirectUrl)->with('success', 'Pedido realizado exitosamente');
                
        } catch (\Exception $e) {
            // Registrar el error en el log
            \Log::error('Error en checkout: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al procesar el pedido. Por favor, intenta de nuevo.'
                ], 500);
            }
            
            return redirect()->route('cliente.carrito.index')
                ->with('error', 'Error al procesar el pedido. Por favor, intenta de nuevo.');
        }
    }
    
    /**
     * Obtiene el carrito del usuario actual
     */
    private function getCarrito()
    {
        if (Auth::check()) {
            $carrito = Carrito::firstOrCreate(
                ['user_id' => Auth::id()],
                ['session_id' => session()->getId(), 'total' => 0]
            );
        } else {
            $carrito = Carrito::firstOrCreate(
                ['session_id' => session()->getId()],
                ['user_id' => null, 'total' => 0]
            );
        }
        
        $carrito->load('items.producto');
        return $carrito;
    }
    
    /**
     * Obtiene los totales del carrito (para actualizar después de eliminar)
     */
    public function getTotales()
    {
        $carrito = $this->getCarrito();
        
        return response()->json([
            'subtotal' => '$' . number_format($carrito->total, 2),
            'impuesto' => '$' . number_format($carrito->total * 0.16, 2),
            'total' => '$' . number_format($carrito->total * 1.16, 2),
            'total_items' => $carrito->items->sum('cantidad')
        ]);
    }
}