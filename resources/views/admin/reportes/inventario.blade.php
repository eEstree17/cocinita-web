@extends('layouts.admin')

@section('title', 'Reporte de Inventario')

@section('content')
<style>
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-slide-up {
        animation: slideInUp 0.6s ease-out forwards;
    }
    
    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    
    .stat-card {
        transition: all 0.3s ease;
        border-radius: 24px;
        background: rgba(17, 24, 39, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #ff8c00;
        box-shadow: 0 20px 30px -10px rgba(255,140,0,0.3);
    }
    
    .badge-stock {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .badge-success {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .badge-warning {
        background: rgba(245, 158, 11, 0.15);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .badge-danger {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    .section-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: white;
        margin-bottom: 1.5rem;
        position: relative;
        display: inline-block;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 70px;
        height: 4px;
        background: linear-gradient(90deg, #ff8c00, #ff0080);
        border-radius: 4px;
    }
    
    .glass-card {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 24px;
    }
    
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Barra de búsqueda */
    .search-input {
        background: rgba(55, 65, 81, 0.5);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 50px;
        padding: 12px 20px;
        color: white;
        width: 100%;
        transition: all 0.3s;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #ff8c00;
        box-shadow: 0 0 0 3px rgba(255,140,0,0.2);
    }
</style>

<div class="min-h-screen bg-gradient-to-b from-gray-900 via-gray-900 to-black pt-20 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header con botón de regresar -->
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 animate-slide-up">
            <div>
                <a href="{{ route('admin.reportes') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-4 transition">
                    <i class="fas fa-arrow-left"></i> Volver a reportes
                </a>
                <h1 class="section-title flex items-center gap-3">
                    <i class="fas fa-boxes text-orange-500 text-2xl"></i>
                    Reporte de Inventario
                </h1>
            </div>
            <div class="flex gap-3">
                <button onclick="window.print()" class="px-4 py-2 bg-gray-800 hover:bg-gray-700 rounded-xl text-gray-300 transition flex items-center gap-2">
                    <i class="fas fa-print text-orange-500"></i>
                    <span>Imprimir</span>
                </button>
                <a href="{{ route('admin.productos.create') }}" class="px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl hover:scale-105 transition flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span>Nuevo producto</span>
                </a>
            </div>
        </div>

        <!-- Tarjetas de resumen -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="stat-card p-6 animate-slide-up delay-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Total de productos</p>
                        <p class="text-3xl font-bold text-white">{{ $totalProductos ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-500/20 rounded-xl flex items-center justify-center text-orange-500 text-2xl">
                        📦
                    </div>
                </div>
            </div>
            
            <div class="stat-card p-6 animate-slide-up delay-2">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Productos bajo stock</p>
                        <p class="text-3xl font-bold text-white">{{ $productosBajoStock ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-red-500/20 rounded-xl flex items-center justify-center text-red-500 text-2xl">
                        ⚠️
                    </div>
                </div>
                @if(($productosBajoStock ?? 0) > 0)
                <div class="mt-3">
                    <a href="{{ route('admin.productos.index') }}" class="text-red-500 text-sm hover:underline">
                        Reabastecer →
                    </a>
                </div>
                @endif
            </div>
            
            <div class="stat-card p-6 animate-slide-up delay-3">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Valor del inventario</p>
                        <p class="text-3xl font-bold text-white">${{ number_format($valorInventario ?? 0, 2) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center text-green-500 text-2xl">
                        💰
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtro de búsqueda (NUEVO) -->
        <div class="mb-6 animate-slide-up delay-2">
            <input type="text" id="searchInput" placeholder="Buscar producto por nombre..." 
                   class="search-input">
        </div>

        <!-- Tabla de inventario -->
        <div class="glass-card p-6 animate-slide-up delay-3">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                <i class="fas fa-list text-orange-500"></i>
                Detalle de productos
            </h2>
            
            @if(isset($productos) && $productos->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full" id="productosTable">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="text-left py-4 px-4 text-gray-400 font-medium cursor-pointer hover:text-orange-500" onclick="ordenarTabla(0)">
                                ID <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th class="text-left py-4 px-4 text-gray-400 font-medium cursor-pointer hover:text-orange-500" onclick="ordenarTabla(1)">
                                Producto <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th class="text-left py-4 px-4 text-gray-400 font-medium">Categoría</th>
                            <th class="text-left py-4 px-4 text-gray-400 font-medium cursor-pointer hover:text-orange-500" onclick="ordenarTabla(3)">
                                Stock <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th class="text-left py-4 px-4 text-gray-400 font-medium">Stock mínimo</th>
                            <th class="text-left py-4 px-4 text-gray-400 font-medium">Estado</th>
                            <th class="text-left py-4 px-4 text-gray-400 font-medium cursor-pointer hover:text-orange-500" onclick="ordenarTabla(6)">
                                Valor <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th class="text-left py-4 px-4 text-gray-400 font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaBody">
                        @foreach($productos as $producto)
                        <tr class="border-b border-gray-700/50 hover:bg-gray-700/20 transition producto-row">
                            <td class="py-4 px-4 text-white">{{ $producto->id }}</td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    @if($producto->imagen_principal)
                                        <img src="{{ $producto->imagen_principal }}" 
                                             class="w-10 h-10 rounded-lg object-cover">
                                    @else
                                        <div class="w-10 h-10 bg-gray-700 rounded-lg flex items-center justify-center text-xl">
                                            🍽️
                                        </div>
                                    @endif
                                    <span class="text-white font-medium producto-nombre">{{ $producto->nombre }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-gray-300">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</td>
                            <td class="py-4 px-4 text-white font-bold stock-valor">{{ $producto->stock }}</td>
                            <td class="py-4 px-4 text-gray-400">{{ $producto->stock_minimo }}</td>
                            <td class="py-4 px-4">
                                @if($producto->stock <= $producto->stock_minimo)
                                    <span class="badge-stock badge-danger">Bajo stock</span>
                                @elseif($producto->stock <= $producto->stock_minimo * 2)
                                    <span class="badge-stock badge-warning">Stock medio</span>
                                @else
                                    <span class="badge-stock badge-success">Stock óptimo</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-orange-500 font-bold valor-producto">
                                ${{ number_format(($producto->costo ?? $producto->precio) * $producto->stock, 2) }}
                            </td>
                            <td class="py-4 px-4">
                                <a href="{{ route('admin.productos.edit', $producto->id) }}" 
                                   class="text-blue-500 hover:text-blue-400 mr-3"
                                   title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('admin.productos.show', $producto->id) }}" 
                                   class="text-green-500 hover:text-green-400"
                                   title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-12">
                <div class="text-7xl mb-6 opacity-30">📦</div>
                <h3 class="text-2xl font-bold text-white mb-3">No hay productos registrados</h3>
                <p class="text-gray-400 text-lg mb-6">Agrega productos para ver el inventario</p>
                <a href="{{ route('admin.productos.create') }}" class="inline-block px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl hover:scale-105 transition">
                    + Nuevo producto
                </a>
            </div>
            @endif
        </div>

        <!-- Gráfica de stock -->
        @if(isset($productos) && $productos->count() > 0)
        <div class="mt-8 grid md:grid-cols-2 gap-6">
            <div class="glass-card p-6 animate-slide-up delay-2">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-pie text-orange-500"></i>
                    Distribución por estado
                </h3>
                @php
                    $optimos = $productos->filter(fn($p) => $p->stock > $p->stock_minimo * 2)->count();
                    $medios = $productos->filter(fn($p) => $p->stock > $p->stock_minimo && $p->stock <= $p->stock_minimo * 2)->count();
                    $bajos = $productos->filter(fn($p) => $p->stock <= $p->stock_minimo)->count();
                    $total = $productos->count();
                @endphp
                <div class="space-y-3">
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-400">Stock óptimo</span>
                            <span class="text-green-500">{{ $optimos }}</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $total > 0 ? ($optimos / $total) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-400">Stock medio</span>
                            <span class="text-yellow-500">{{ $medios }}</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $total > 0 ? ($medios / $total) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-400">Stock bajo</span>
                            <span class="text-red-500">{{ $bajos }}</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="bg-red-500 h-2 rounded-full" style="width: {{ $total > 0 ? ($bajos / $total) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="glass-card p-6 animate-slide-up delay-3">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle text-orange-500"></i>
                    Productos por reabastecer
                </h3>
                @if($bajos > 0)
                    <div class="space-y-3 max-h-60 overflow-y-auto">
                        @foreach($productos->filter(fn($p) => $p->stock <= $p->stock_minimo) as $producto)
                        <div class="flex items-center justify-between p-2 bg-gray-800/30 rounded-lg">
                            <span class="text-gray-300">{{ $producto->nombre }}</span>
                            <span class="text-red-500 font-bold">{{ $producto->stock }} / {{ $producto->stock_minimo }}</span>
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('admin.productos.index') }}" class="block mt-4 text-center text-orange-500 hover:text-orange-400 text-sm">
                        Gestionar inventario →
                    </a>
                @else
                    <div class="text-center py-6">
                        <div class="text-4xl mb-3">✅</div>
                        <p class="text-gray-400">No hay productos por reabastecer</p>
                    </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Búsqueda en tiempo real
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let searchText = this.value.toLowerCase();
        let rows = document.querySelectorAll('.producto-row');
        
        rows.forEach(row => {
            let nombre = row.querySelector('.producto-nombre').textContent.toLowerCase();
            if (nombre.includes(searchText)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Ordenamiento de tabla
    let sortDirection = [true, true, true, true]; // true = ascendente, false = descendente
    
    function ordenarTabla(colIndex) {
        let table = document.getElementById('productosTable');
        let tbody = document.getElementById('tablaBody');
        let rows = Array.from(tbody.querySelectorAll('.producto-row'));
        
        sortDirection[colIndex] = !sortDirection[colIndex];
        
        rows.sort((a, b) => {
            let aVal, bVal;
            
            switch(colIndex) {
                case 0: // ID
                    aVal = parseInt(a.cells[0].textContent);
                    bVal = parseInt(b.cells[0].textContent);
                    break;
                case 1: // Nombre
                    aVal = a.cells[1].querySelector('.producto-nombre').textContent;
                    bVal = b.cells[1].querySelector('.producto-nombre').textContent;
                    break;
                case 3: // Stock
                    aVal = parseInt(a.cells[3].textContent);
                    bVal = parseInt(b.cells[3].textContent);
                    break;
                case 6: // Valor
                    aVal = parseFloat(a.cells[6].textContent.replace('$', '').replace(',', ''));
                    bVal = parseFloat(b.cells[6].textContent.replace('$', '').replace(',', ''));
                    break;
                default:
                    return 0;
            }
            
            if (typeof aVal === 'string') {
                return sortDirection[colIndex] 
                    ? aVal.localeCompare(bVal)
                    : bVal.localeCompare(aVal);
            } else {
                return sortDirection[colIndex] 
                    ? aVal - bVal
                    : bVal - aVal;
            }
        });
        
        tbody.innerHTML = '';
        rows.forEach(row => tbody.appendChild(row));
    }
</script>
@endpush

<style>
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>
@endsection