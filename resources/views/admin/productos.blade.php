@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-end mb-8">
    <div>
        <h2 class="text-4xl font-bold text-white">Inventario</h2>
        <p class="text-orange-400">Control de insumos y platillos</p>
    </div>
    <button class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-2xl font-bold transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Agregar Producto
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-[#1e120c] p-6 rounded-3xl border border-orange-900/20">
        <p class="text-gray-400 text-sm">Total Productos</p>
        <h3 class="text-3xl font-bold text-orange-500">{{ count($productos) }}</h3>
    </div>
    <div class="bg-[#1e120c] p-6 rounded-3xl border border-orange-900/20">
        <p class="text-gray-400 text-sm">Stock Crítico</p>
        <h3 class="text-3xl font-bold text-red-500">2</h3>
    </div>
</div>
<div class="bg-[#1e120c] p-6 rounded-3xl border border-orange-500/20 mb-8">
    <h3 class="text-white font-bold mb-4 italic">Nuevo Ingreso a Cocina</h3>
    <form action="{{ route('productos.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @csrf
        <input type="text" name="nombre" placeholder="Nombre del platillo" class="bg-black/20 border border-orange-900/30 rounded-xl p-3 text-white focus:border-orange-500 outline-none" required>
        <input type="number" name="precio" placeholder="Precio ($)" step="0.01" class="bg-black/20 border border-orange-900/30 rounded-xl p-3 text-white focus:border-orange-500 outline-none" required>
        <input type="number" name="stock" placeholder="Cantidad" class="bg-black/20 border border-orange-900/30 rounded-xl p-3 text-white focus:border-orange-500 outline-none" required>
        <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white font-bold rounded-xl transition">
            Guardar en Base de Datos
        </button>
    </form>
</div>
<div class="bg-[#1a0f0a] rounded-3xl border border-orange-900/20 overflow-hidden shadow-2xl">
    <table class="w-full text-left">
        <thead class="bg-orange-600/10 text-orange-500 uppercase text-xs tracking-widest">
            <tr>
                <th class="p-5">Producto</th>
                <th class="p-5">Categoría</th>
                <th class="p-5">Precio</th>
                <th class="p-5">Stock</th>
                <th class="p-5 text-center">Acciones</th>
            </tr>
        </thead>
    <form action="{{ route('productos.destroy', $producto->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit" class="text-red-500 hover:text-red-400">
        <i class="fas fa-trash"></i>
    </button>
</form>
        <tbody class="divide-y divide-orange-900/10">
            @foreach($productos as $producto)
            <tr class="hover:bg-white/5 transition">
                <td class="p-5">
                    <div class="font-bold text-white">{{ $producto->nombre }}</div>
                    <div class="text-xs text-gray-500">{{ $producto->descripcion }}</div>
                </td>
                <td class="p-5 text-sm">Platillo</td>
                <td class="p-5 font-mono text-orange-400 font-bold">${{ number_format($producto->precio, 2) }}</td>
                <td class="p-5">
                    <span class="bg-orange-500/10 text-orange-500 px-3 py-1 rounded-full text-xs font-bold border border-orange-500/20">
                        {{ $producto->stock }} unidades
                    </span>
                </td>
                <td class="p-5">
                    <div class="flex justify-center gap-3">
                        <button class="text-blue-400 hover:text-blue-300"><i class="fas fa-edit"></i></button>
                        <button class="text-red-500 hover:text-red-400"><i class="fas fa-trash"></i></button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection