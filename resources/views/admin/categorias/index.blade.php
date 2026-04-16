@extends('layouts.admin')

@section('title', 'Administrar Categorías')

@section('content')
<style>
    /* Animaciones */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(255,140,0,0.2); }
        50% { box-shadow: 0 0 40px rgba(255,140,0,0.5); }
    }
    
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes shimmer {
        0% { background-position: -1000px 0; }
        100% { background-position: 1000px 0; }
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .animate-pulse-glow {
        animation: pulse-glow 3s ease-in-out infinite;
    }
    
    .animate-slide-up {
        animation: slideInUp 0.6s ease-out forwards;
    }
    
    .animate-slide-left {
        animation: slideInLeft 0.6s ease-out forwards;
    }
    
    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    
    /* Tarjetas de categorías (vista grid) */
    .categoria-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 24px;
    }
    
    .categoria-card {
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 28px;
        padding: 24px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }
    
    .categoria-card:hover {
        transform: translateY(-10px) scale(1.02);
        border-color: #ff8c00;
        box-shadow: 0 20px 40px -15px rgba(255,140,0,0.4);
    }
    
    .categoria-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, transparent, #ff8c00, #ff0080, transparent);
        transition: left 0.6s;
        z-index: 10;
    }
    
    .categoria-card:hover::before {
        left: 100%;
    }
    
    .categoria-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, rgba(255,140,0,0.2), rgba(255,0,128,0.2));
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin-bottom: 16px;
        border: 1px solid rgba(255,140,0,0.3);
        transition: all 0.3s;
    }
    
    .categoria-card:hover .categoria-icon {
        transform: scale(1.1) rotate(5deg);
        background: linear-gradient(135deg, rgba(255,140,0,0.3), rgba(255,0,128,0.3));
        border-color: #ff8c00;
    }
    
    /* Tabla moderna */
    .table-moderna {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
    }
    
    .table-moderna thead tr {
        background: transparent;
    }
    
    .table-moderna thead th {
        padding: 16px 20px;
        text-align: left;
        color: #9ca3af;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .table-moderna tbody tr {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(8px);
        border-radius: 20px;
        transition: all 0.3s;
    }
    
    .table-moderna tbody tr:hover {
        background: rgba(17, 24, 39, 0.8);
        transform: scale(1.01);
        box-shadow: 0 10px 30px -10px rgba(255,140,0,0.3);
    }
    
    .table-moderna tbody td {
        padding: 20px;
        color: white;
    }
    
    .table-moderna tbody td:first-child {
        border-top-left-radius: 20px;
        border-bottom-left-radius: 20px;
    }
    
    .table-moderna tbody td:last-child {
        border-top-right-radius: 20px;
        border-bottom-right-radius: 20px;
    }
    
    /* Badges */
    .badge {
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .badge-activo {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .badge-inactivo {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    /* Botones de acción */
    .btn-accion {
        width: 40px;
        height: 40px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        border: 1px solid transparent;
    }
    
    .btn-accion.editar {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border-color: rgba(59, 130, 246, 0.3);
    }
    
    .btn-accion.editar:hover {
        background: #3b82f6;
        color: white;
        transform: scale(1.1) rotate(360deg);
        box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
    }
    
    .btn-accion.eliminar {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border-color: rgba(239, 68, 68, 0.3);
    }
    
    .btn-accion.eliminar:hover {
        background: #ef4444;
        color: white;
        transform: scale(1.1) rotate(360deg);
        box-shadow: 0 10px 20px -5px rgba(239, 68, 68, 0.4);
    }
    
    .btn-accion.ver {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border-color: rgba(16, 185, 129, 0.3);
    }
    
    .btn-accion.ver:hover {
        background: #10b981;
        color: white;
        transform: scale(1.1) rotate(360deg);
        box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4);
    }
    
    /* Contador de productos */
    .contador-productos {
        background: rgba(255,140,0,0.1);
        border-radius: 50px;
        padding: 4px 16px;
        font-size: 0.9rem;
        font-weight: 600;
        color: #ff8c00;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid rgba(255,140,0,0.3);
    }
    
    /* Header con estadísticas */
    .stats-mini {
        display: flex;
        gap: 16px;
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(8px);
        border-radius: 20px;
        padding: 12px 24px;
        border: 1px solid rgba(255,140,0,0.2);
    }
    
    .stats-mini-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: white;
    }
    
    .stats-mini-divider {
        width: 1px;
        height: 24px;
        background: rgba(255,255,255,0.1);
    }
    
    /* Switch de vista */
    .view-toggle {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(8px);
        border-radius: 50px;
        padding: 4px;
        border: 1px solid rgba(255,140,0,0.2);
        display: inline-flex;
    }
    
    .view-toggle button {
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
        color: #9ca3af;
        border: none;
        background: transparent;
        cursor: pointer;
    }
    
    .view-toggle button.active {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        color: white;
        box-shadow: 0 5px 15px -5px rgba(255,140,0,0.4);
    }
    
    .floating-shape {
        position: absolute;
        background: radial-gradient(circle at 30% 30%, rgba(255,140,0,0.15), transparent 70%);
        border-radius: 50%;
        filter: blur(40px);
        z-index: 0;
        animation: float 15s ease-in-out infinite;
    }
    
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<!-- Formas flotantes de fondo -->
<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="floating-shape" style="top: 10%; left: 5%; width: 300px; height: 300px;"></div>
    <div class="floating-shape" style="bottom: 20%; right: 10%; width: 400px; height: 400px; background: radial-gradient(circle at 30% 30%, rgba(255,0,128,0.15), transparent 70%);"></div>
</div>

<div class="relative z-10 min-h-screen bg-gradient-to-b from-transparent via-transparent to-transparent pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Botón de regresar -->
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition group animate-slide-left">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
            Volver al Dashboard
        </a>

        <!-- Header con estadísticas -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 gap-4 animate-slide-up">
            <div>
                <div class="flex items-center gap-4 mb-2">
                    <h1 class="text-4xl md:text-5xl font-bold text-white">
                        Gestión de <span class="text-gradient">Categorías</span>
                    </h1>
                    <div class="stats-mini">
                        <div class="stats-mini-item">
                            <i class="fas fa-tags text-orange-500"></i>
                            <span class="font-bold">{{ $categorias->total() }}</span>
                        </div>
                        <div class="stats-mini-divider"></div>
                        <div class="stats-mini-item">
                            <i class="fas fa-check-circle text-green-500"></i>
                            <span>{{ $categorias->where('activo', true)->count() }} activas</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-400 text-lg">Organiza los productos del menú por categorías</p>
            </div>
            
            <div class="flex items-center gap-4">
                <!-- Switch de vista (Tabla / Grid) -->
                <div class="view-toggle" id="viewToggle">
                    <button class="active" data-view="table">
                        <i class="fas fa-table mr-2"></i>Tabla
                    </button>
                    <button data-view="grid">
                        <i class="fas fa-th-large mr-2"></i>Grid
                    </button>
                </div>
                
                <a href="{{ route('admin.categorias.create') }}" 
                   class="group relative px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold overflow-hidden hover:scale-105 transition-all duration-300 shadow-lg shadow-orange-500/30">
                    <span class="relative z-10 flex items-center gap-2">
                        <i class="fas fa-plus"></i>
                        Nueva Categoría
                    </span>
                </a>
            </div>
        </div>

        <!-- Vista de Tabla -->
        <div id="table-view" class="animate-slide-up delay-1">
            <div class="bg-gray-800/30 backdrop-blur-sm rounded-3xl border border-gray-700/50 overflow-hidden">
                <table class="table-moderna">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Categoría</th>
                            <th>Descripción</th>
                            <th>Productos</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categorias as $categoria)
                        <tr class="animate-slide-up delay-{{ ($loop->index % 4) + 1 }}">
                            <td>
                                <span class="font-mono font-bold text-orange-500">#{{ $categoria->id }}</span>
                            </td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500/20 to-pink-500/20 rounded-xl flex items-center justify-center text-2xl border border-orange-500/30">
                                        {{ $categoria->icono ?? '🏷️' }}
                                    </div>
                                    <span class="font-bold text-white">{{ $categoria->nombre }}</span>
                                </div>
                            </td>
                            <td class="text-gray-400">
                                {{ Str::limit($categoria->descripcion, 60) }}
                            </td>
                            <td>
                                <span class="contador-productos">
                                    <i class="fas fa-box"></i>
                                    {{ $categoria->productos_count ?? 0 }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $categoria->activo ? 'badge-activo' : 'badge-inactivo' }}">
                                    <i class="fas {{ $categoria->activo ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                                    {{ $categoria->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.categorias.show', $categoria->id) }}" 
                                       class="btn-accion ver"
                                       title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.categorias.edit', $categoria->id) }}" 
                                       class="btn-accion editar"
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.categorias.destroy', $categoria->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('¿Estás seguro de eliminar esta categoría?')"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn-accion eliminar"
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-16">
                                <div class="empty-state">
                                    <div class="text-8xl mb-6 opacity-30 animate-float">🏷️</div>
                                    <h3 class="text-2xl font-bold text-white mb-3">No hay categorías registradas</h3>
                                    <p class="text-gray-400 text-lg mb-6">Crea tu primera categoría para organizar el menú</p>
                                    <a href="{{ route('admin.categorias.create') }}" 
                                       class="inline-block px-8 py-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                                        <i class="fas fa-plus mr-2"></i>
                                        Crear primera categoría
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Vista de Grid (oculta por defecto) -->
        <div id="grid-view" style="display: none;" class="animate-slide-up delay-1">
            <div class="categoria-grid">
                @forelse($categorias as $categoria)
                <div class="categoria-card">
                    <div class="flex justify-between items-start mb-4">
                        <div class="categoria-icon">
                            {{ $categoria->icono ?? '🏷️' }}
                        </div>
                        <span class="badge {{ $categoria->activo ? 'badge-activo' : 'badge-inactivo' }}">
                            <i class="fas {{ $categoria->activo ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                            {{ $categoria->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                    
                    <h3 class="text-xl font-bold text-white mb-2">{{ $categoria->nombre }}</h3>
                    <p class="text-gray-400 text-sm mb-4">{{ Str::limit($categoria->descripcion, 80) }}</p>
                    
                    <div class="flex items-center justify-between mb-4">
                        <span class="contador-productos">
                            <i class="fas fa-box"></i>
                            {{ $categoria->productos_count ?? 0 }} productos
                        </span>
                        <span class="text-gray-500 text-xs">ID: #{{ $categoria->id }}</span>
                    </div>
                    
                    <div class="flex items-center gap-2 pt-4 border-t border-gray-700">
                        <a href="{{ route('admin.categorias.show', $categoria->id) }}" 
                           class="flex-1 btn-accion ver">
                            <i class="fas fa-eye"></i> Ver
                        </a>
                        <a href="{{ route('admin.categorias.edit', $categoria->id) }}" 
                           class="flex-1 btn-accion editar">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <form action="{{ route('admin.categorias.destroy', $categoria->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('¿Eliminar categoría?')"
                              class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full btn-accion eliminar">
                                <i class="fas fa-trash"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-16">
                    <div class="empty-state">
                        <div class="text-8xl mb-6 opacity-30">🏷️</div>
                        <h3 class="text-2xl font-bold text-white mb-3">No hay categorías registradas</h3>
                        <p class="text-gray-400 text-lg mb-6">Crea tu primera categoría para organizar el menú</p>
                        <a href="{{ route('admin.categorias.create') }}" 
                           class="inline-block px-8 py-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                            <i class="fas fa-plus mr-2"></i>
                            Crear primera categoría
                        </a>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Paginación -->
        @if($categorias->hasPages())
        <div class="mt-8 animate-slide-up delay-2">
            {{ $categorias->links('pagination::tailwind') }}
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Cambio de vista (Tabla / Grid)
    const viewToggle = document.getElementById('viewToggle');
    const tableView = document.getElementById('table-view');
    const gridView = document.getElementById('grid-view');
    const viewButtons = viewToggle.querySelectorAll('button');

    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Actualizar clases activas
            viewButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Mostrar vista seleccionada
            if (this.dataset.view === 'table') {
                tableView.style.display = 'block';
                gridView.style.display = 'none';
            } else {
                tableView.style.display = 'none';
                gridView.style.display = 'block';
            }
        });
    });
</script>
@endpush

<style>
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .empty-state {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(12px);
        border: 2px dashed rgba(255,140,0,0.3);
        border-radius: 40px;
        padding: 60px 20px;
        text-align: center;
    }
</style>
@endsection