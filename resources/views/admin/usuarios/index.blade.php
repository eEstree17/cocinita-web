@extends('layouts.admin')

@section('title', 'Administrar Usuarios')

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
    .delay-4 { animation-delay: 0.4s; opacity: 0; }
    
    /* Tarjetas de estadísticas */
    .stat-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        padding: 20px;
    }
    
    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: #ff8c00;
        box-shadow: 0 20px 40px -15px rgba(255,140,0,0.4);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
        transition: left 0.8s;
    }
    
    .stat-card:hover::before {
        left: 100%;
    }
    
    /* Tarjetas de usuarios (para vista grid) */
    .user-card {
        transition: all 0.3s ease;
        background: rgba(31, 41, 55, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,140,0,0.1);
        border-radius: 24px;
        padding: 24px;
        position: relative;
        overflow: hidden;
    }
    
    .user-card:hover {
        transform: translateY(-8px);
        border-color: #ff8c00;
        box-shadow: 0 20px 30px -10px rgba(255,140,0,0.3);
        background: rgba(31, 41, 55, 0.8);
    }
    
    .user-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, transparent, #ff8c00, #ff0080, transparent);
        transition: left 0.6s;
    }
    
    .user-card:hover::before {
        left: 100%;
    }
    
    .user-avatar {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: bold;
        color: white;
        margin-bottom: 16px;
        transition: all 0.3s;
        box-shadow: 0 10px 20px -5px rgba(255,140,0,0.4);
    }
    
    .user-card:hover .user-avatar {
        transform: scale(1.1) rotate(5deg);
    }
    
    /* Badges de roles */
    .role-badge {
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid transparent;
    }
    
    .role-admin {
        background: rgba(139, 92, 246, 0.15);
        color: #8b5cf6;
        border-color: rgba(139, 92, 246, 0.3);
    }
    
    .role-empleado {
        background: rgba(59, 130, 246, 0.15);
        color: #3b82f6;
        border-color: rgba(59, 130, 246, 0.3);
    }
    
    .role-cliente {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border-color: rgba(16, 185, 129, 0.3);
    }
    
    /* Botones de acción */
    .action-btn {
        width: 40px;
        height: 40px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        border: 1px solid transparent;
    }
    
    .action-btn.edit {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border-color: rgba(59, 130, 246, 0.3);
    }
    
    .action-btn.edit:hover {
        background: #3b82f6;
        color: white;
        transform: scale(1.1) rotate(360deg);
        box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
    }
    
    .action-btn.view {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border-color: rgba(16, 185, 129, 0.3);
    }
    
    .action-btn.view:hover {
        background: #10b981;
        color: white;
        transform: scale(1.1) rotate(360deg);
        box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4);
    }
    
    .action-btn.delete {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border-color: rgba(239, 68, 68, 0.3);
    }
    
    .action-btn.delete:hover {
        background: #ef4444;
        color: white;
        transform: scale(1.1) rotate(360deg);
        box-shadow: 0 10px 20px -5px rgba(239, 68, 68, 0.4);
    }
    
    /* Tabla moderna */
    .table-moderna {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 12px;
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
        padding: 18px 20px;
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
        padding: 10px 24px;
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
    
    /* Filtro de búsqueda */
    .search-input {
        background: rgba(55, 65, 81, 0.5);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 50px;
        padding: 12px 24px;
        color: white;
        width: 100%;
        transition: all 0.3s;
        padding-left: 45px;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #ff8c00;
        box-shadow: 0 0 0 3px rgba(255,140,0,0.2);
    }
    
    .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }
    
    .glass-card {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 28px;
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

        <!-- Header con estadísticas y vista toggle -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 gap-4 animate-slide-up">
            <div>
                <div class="flex items-center gap-4 mb-2">
                    <h1 class="text-4xl md:text-5xl font-bold text-white">
                        Gestión de <span class="text-gradient">Usuarios</span>
                    </h1>
                    
                    <!-- Estadísticas rápidas -->
                    <div class="flex gap-2 bg-gray-800/50 rounded-full p-1 border border-gray-700">
                        <div class="px-4 py-2 text-sm">
                            <span class="text-purple-500 font-bold">{{ $usuarios->where('role', 1)->count() }}</span>
                            <span class="text-gray-400 ml-1">Admins</span>
                        </div>
                        <div class="px-4 py-2 text-sm">
                            <span class="text-blue-500 font-bold">{{ $usuarios->where('role', 2)->count() }}</span>
                            <span class="text-gray-400 ml-1">Empleados</span>
                        </div>
                        <div class="px-4 py-2 text-sm">
                            <span class="text-green-500 font-bold">{{ $usuarios->where('role', 3)->count() }}</span>
                            <span class="text-gray-400 ml-1">Clientes</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-400 text-lg">Administra todos los usuarios del sistema</p>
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
                
                <a href="{{ route('admin.usuarios.create') }}" 
                   class="group relative px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold overflow-hidden hover:scale-105 transition-all duration-300 shadow-lg shadow-orange-500/30">
                    <span class="relative z-10 flex items-center gap-2">
                        <i class="fas fa-plus"></i>
                        Nuevo Usuario
                    </span>
                </a>
            </div>
        </div>

        <!-- Barra de búsqueda -->
        <div class="relative mb-6 animate-slide-up delay-1">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="searchInput" placeholder="Buscar usuario por nombre o email..." 
                   class="search-input">
        </div>

        <!-- VISTA DE TABLA -->
        <div id="table-view" class="animate-slide-up delay-2">
            <div class="glass-card overflow-hidden">
                <table class="table-moderna" id="usuariosTable">
                    <thead>
                        <tr>
                            <th class="cursor-pointer hover:text-orange-500" onclick="ordenarTabla(0)">
                                ID <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th class="cursor-pointer hover:text-orange-500" onclick="ordenarTabla(1)">
                                Usuario <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Teléfono</th>
                            <th class="cursor-pointer hover:text-orange-500" onclick="ordenarTabla(5)">
                                Registro <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaBody">
                        @forelse($usuarios as $usuario)
                        <tr class="usuario-row">
                            <td class="font-mono text-orange-500">#{{ $usuario->id }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-500 to-pink-500 flex items-center justify-center text-white font-bold shadow-lg">
                                        {{ substr($usuario->name, 0, 1) }}
                                    </div>
                                    <span class="text-white font-medium usuario-nombre">{{ $usuario->name }}</span>
                                </div>
                            </td>
                            <td class="text-gray-300 usuario-email">{{ $usuario->email }}</td>
                            <td>
                                <span class="role-badge 
                                    {{ $usuario->role == 1 ? 'role-admin' : 
                                       ($usuario->role == 2 ? 'role-empleado' : 'role-cliente') }}">
                                    <i class="fas 
                                        {{ $usuario->role == 1 ? 'fa-crown' : 
                                           ($usuario->role == 2 ? 'fa-utensils' : 'fa-user') }} mr-1"></i>
                                    {{ $usuario->role == 1 ? 'Administrador' : 
                                       ($usuario->role == 2 ? 'Empleado' : 'Cliente') }}
                                </span>
                            </td>
                            <td class="text-gray-300">{{ $usuario->telefono ?? '—' }}</td>
                            <td class="text-gray-400">{{ $usuario->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" 
                                       class="action-btn edit"
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.usuarios.show', $usuario->id) }}" 
                                       class="action-btn view"
                                       title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($usuario->id != auth()->id())
                                    <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('¿Eliminar este usuario?')"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="action-btn delete"
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-16">
                                <div class="empty-state">
                                    <div class="text-8xl mb-6 opacity-30 animate-float">👥</div>
                                    <h3 class="text-2xl font-bold text-white mb-3">No hay usuarios registrados</h3>
                                    <p class="text-gray-400 text-lg mb-6">Crea el primer usuario para comenzar</p>
                                    <a href="{{ route('admin.usuarios.create') }}" 
                                       class="inline-block px-8 py-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                                        <i class="fas fa-plus mr-2"></i>
                                        Crear primer usuario
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- VISTA DE GRID (oculta por defecto) -->
        <div id="grid-view" style="display: none;" class="animate-slide-up delay-2">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($usuarios as $usuario)
                <div class="user-card usuario-card" data-nombre="{{ strtolower($usuario->name) }}" data-email="{{ strtolower($usuario->email) }}">
                    <div class="user-avatar">
                        {{ substr($usuario->name, 0, 1) }}
                    </div>
                    
                    <h3 class="text-xl font-bold text-white mb-1">{{ $usuario->name }}</h3>
                    <p class="text-gray-400 text-sm mb-3">{{ $usuario->email }}</p>
                    
                    <div class="mb-4">
                        <span class="role-badge 
                            {{ $usuario->role == 1 ? 'role-admin' : 
                               ($usuario->role == 2 ? 'role-empleado' : 'role-cliente') }}">
                            <i class="fas 
                                {{ $usuario->role == 1 ? 'fa-crown' : 
                                   ($usuario->role == 2 ? 'fa-utensils' : 'fa-user') }} mr-1"></i>
                            {{ $usuario->role == 1 ? 'Administrador' : 
                               ($usuario->role == 2 ? 'Empleado' : 'Cliente') }}
                        </span>
                    </div>
                    
                    <div class="space-y-2 text-sm mb-4">
                        <div class="flex items-center gap-2 text-gray-400">
                            <i class="fas fa-phone-alt w-4 text-orange-500"></i>
                            <span>{{ $usuario->telefono ?? 'No especificado' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-gray-400">
                            <i class="fas fa-calendar-alt w-4 text-orange-500"></i>
                            <span>{{ $usuario->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-700">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" 
                               class="action-btn edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('admin.usuarios.show', $usuario->id) }}" 
                               class="action-btn view">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                        
                        @if($usuario->id != auth()->id())
                        <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('¿Eliminar este usuario?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-16">
                    <div class="text-8xl mb-6 opacity-30">👥</div>
                    <h3 class="text-2xl font-bold text-white mb-3">No hay usuarios registrados</h3>
                    <p class="text-gray-400 text-lg mb-6">Crea el primer usuario para comenzar</p>
                    <a href="{{ route('admin.usuarios.create') }}" 
                       class="inline-block px-8 py-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                        <i class="fas fa-plus mr-2"></i>
                        Crear primer usuario
                    </a>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Paginación -->
        <div class="mt-8 animate-slide-up delay-3">
            {{ $usuarios->links() }}
        </div>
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
            viewButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            if (this.dataset.view === 'table') {
                tableView.style.display = 'block';
                gridView.style.display = 'none';
            } else {
                tableView.style.display = 'none';
                gridView.style.display = 'block';
            }
        });
    });

    // Búsqueda en tiempo real
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let searchText = this.value.toLowerCase();
        
        // Buscar en tabla
        document.querySelectorAll('#tablaBody .usuario-row').forEach(row => {
            let nombre = row.querySelector('.usuario-nombre').textContent.toLowerCase();
            let email = row.querySelector('.usuario-email').textContent.toLowerCase();
            if (nombre.includes(searchText) || email.includes(searchText)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        
        // Buscar en grid
        document.querySelectorAll('.usuario-card').forEach(card => {
            let nombre = card.dataset.nombre;
            let email = card.dataset.email;
            if (nombre.includes(searchText) || email.includes(searchText)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Ordenamiento de tabla
    let sortDirection = [true, true, true, true, true, true];
    
    function ordenarTabla(colIndex) {
        let tbody = document.getElementById('tablaBody');
        let rows = Array.from(tbody.querySelectorAll('.usuario-row'));
        
        sortDirection[colIndex] = !sortDirection[colIndex];
        
        rows.sort((a, b) => {
            let aVal, bVal;
            
            switch(colIndex) {
                case 0: // ID
                    aVal = parseInt(a.cells[0].textContent.replace('#', ''));
                    bVal = parseInt(b.cells[0].textContent.replace('#', ''));
                    break;
                case 1: // Nombre
                    aVal = a.cells[1].querySelector('.usuario-nombre').textContent;
                    bVal = b.cells[1].querySelector('.usuario-nombre').textContent;
                    break;
                case 5: // Fecha
                    aVal = a.cells[5].textContent.split('/').reverse().join('');
                    bVal = b.cells[5].textContent.split('/').reverse().join('');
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
    .empty-state {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(12px);
        border: 2px dashed rgba(255,140,0,0.3);
        border-radius: 40px;
        padding: 60px 20px;
        text-align: center;
    }
    
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>
@endsection