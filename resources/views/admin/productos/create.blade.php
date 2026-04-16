@extends('layouts.admin')

@section('title', 'Crear Producto')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black pt-24 pb-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header con animación -->
        <div class="mb-8 animate-fadeIn">
            <a href="{{ route('admin.productos.index') }}" class="inline-flex items-center gap-2 text-orange-400 hover:text-orange-300 transition-all duration-300 group mb-4">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                <span>Volver a productos</span>
            </a>
            <div class="relative">
                <h1 class="text-4xl md:text-5xl font-bold">
                    <span class="bg-gradient-to-r from-orange-400 via-pink-500 to-purple-600 bg-clip-text text-transparent">
                        Crear Producto
                    </span>
                </h1>
                <div class="absolute -top-6 -right-6 w-20 h-20 bg-orange-500/10 rounded-full blur-2xl"></div>
            </div>
            <p class="text-gray-400 mt-2">Completa los datos para agregar un nuevo producto al menú</p>
        </div>

        <!-- Formulario con efecto glassmorphism mejorado -->
        <div class="relative">
            <div class="absolute -inset-1 bg-gradient-to-r from-orange-500/20 via-pink-500/20 to-purple-600/20 rounded-2xl blur-xl"></div>
            <div class="relative bg-gray-800/40 backdrop-blur-xl rounded-2xl shadow-2xl border border-gray-700/50 p-8">
                <form action="{{ route('admin.productos.store') }}" method="POST" id="productoForm" novalidate>
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nombre - full width -->
                        <div class="col-span-2">
                            <label class="block text-gray-300 mb-2 font-medium">
                                <i class="fas fa-tag text-orange-400 mr-2"></i>
                                Nombre del producto
                            </label>
                            <input type="text" 
                                   name="nombre" 
                                   id="nombre"
                                   value="{{ old('nombre') }}" 
                                   required
                                   class="w-full bg-gray-700/50 border-2 rounded-xl p-3.5 text-white focus:border-orange-500 focus:outline-none transition-all duration-300"
                                   placeholder="Ej: Pizza Margherita">
                            <div id="nombreError" class="text-red-400 text-sm mt-1 hidden">
                                <i class="fas fa-exclamation-circle mr-1"></i> El nombre debe tener al menos 3 caracteres
                            </div>
                            <div id="nombreOk" class="text-green-400 text-sm mt-1 hidden">
                                <i class="fas fa-check-circle mr-1"></i> Nombre válido
                            </div>
                        </div>

                        <!-- Descripción - full width -->
                        <div class="col-span-2">
                            <label class="block text-gray-300 mb-2 font-medium">
                                <i class="fas fa-align-left text-orange-400 mr-2"></i>
                                Descripción
                            </label>
                            <textarea name="descripcion" 
                                      id="descripcion" 
                                      rows="4" 
                                      required
                                      class="w-full bg-gray-700/50 border-2 rounded-xl p-3.5 text-white focus:border-orange-500 focus:outline-none transition-all duration-300 resize-none"
                                      placeholder="Describe los ingredientes y características del producto...">{{ old('descripcion') }}</textarea>
                            <div id="descripcionError" class="text-red-400 text-sm mt-1 hidden">
                                <i class="fas fa-exclamation-circle mr-1"></i> La descripción debe tener al menos 10 caracteres
                            </div>
                            <div id="descripcionOk" class="text-green-400 text-sm mt-1 hidden">
                                <i class="fas fa-check-circle mr-1"></i> Descripción válida
                            </div>
                        </div>

                        <!-- Precio -->
                        <div>
                            <label class="block text-gray-300 mb-2 font-medium">
                                <i class="fas fa-dollar-sign text-orange-400 mr-2"></i>
                                Precio
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-bold">$</span>
                                <input type="number" 
                                       step="0.01" 
                                       name="precio" 
                                       id="precio"
                                       value="{{ old('precio') }}" 
                                       required
                                       class="w-full bg-gray-700/50 border-2 rounded-xl pl-8 p-3.5 text-white focus:border-orange-500 focus:outline-none transition-all duration-300"
                                       placeholder="0.00">
                            </div>
                            <div id="precioError" class="text-red-400 text-sm mt-1 hidden">
                                <i class="fas fa-exclamation-circle mr-1"></i> El precio debe ser mayor a 0
                            </div>
                            <div id="precioOk" class="text-green-400 text-sm mt-1 hidden">
                                <i class="fas fa-check-circle mr-1"></i> Precio válido
                            </div>
                        </div>

                        <!-- Categoría -->
                        <div>
                            <label class="block text-gray-300 mb-2 font-medium">
                                <i class="fas fa-folder text-orange-400 mr-2"></i>
                                Categoría
                            </label>
                            <select name="categoria_id" 
                                    id="categoria_id" 
                                    required 
                                    class="w-full bg-gray-700/50 border-2 rounded-xl p-3.5 text-white focus:border-orange-500 focus:outline-none transition-all duration-300">
                                <option value="" class="bg-gray-800">Seleccionar categoría</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" class="bg-gray-800">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                            <div id="categoriaError" class="text-red-400 text-sm mt-1 hidden">
                                <i class="fas fa-exclamation-circle mr-1"></i> Selecciona una categoría
                            </div>
                            <div id="categoriaOk" class="text-green-400 text-sm mt-1 hidden">
                                <i class="fas fa-check-circle mr-1"></i> Categoría seleccionada
                            </div>
                        </div>

                        <!-- Stock -->
                        <div>
                            <label class="block text-gray-300 mb-2 font-medium">
                                <i class="fas fa-boxes text-orange-400 mr-2"></i>
                                Stock
                            </label>
                            <input type="number" 
                                   name="stock" 
                                   id="stock"
                                   value="{{ old('stock', 0) }}" 
                                   required
                                   class="w-full bg-gray-700/50 border-2 rounded-xl p-3.5 text-white focus:border-orange-500 focus:outline-none transition-all duration-300">
                            <div id="stockError" class="text-red-400 text-sm mt-1 hidden">
                                <i class="fas fa-exclamation-circle mr-1"></i> El stock no puede ser negativo
                            </div>
                            <div id="stockOk" class="text-green-400 text-sm mt-1 hidden">
                                <i class="fas fa-check-circle mr-1"></i> Stock válido
                            </div>
                        </div>

                        <!-- Stock Mínimo -->
                        <div>
                            <label class="block text-gray-300 mb-2 font-medium">
                                <i class="fas fa-exclamation-triangle text-orange-400 mr-2"></i>
                                Stock Mínimo
                            </label>
                            <input type="number" 
                                   name="stock_minimo" 
                                   id="stock_minimo"
                                   value="{{ old('stock_minimo', 5) }}" 
                                   required
                                   class="w-full bg-gray-700/50 border-2 rounded-xl p-3.5 text-white focus:border-orange-500 focus:outline-none transition-all duration-300">
                            <div id="stockMinimoError" class="text-red-400 text-sm mt-1 hidden">
                                <i class="fas fa-exclamation-circle mr-1"></i> El stock mínimo no puede ser negativo
                            </div>
                            <div id="stockMinimoOk" class="text-green-400 text-sm mt-1 hidden">
                                <i class="fas fa-check-circle mr-1"></i> Stock mínimo válido
                            </div>
                        </div>

                        <!-- URL Imagen - full width -->
                        <div class="col-span-2">
                            <label class="block text-gray-300 mb-2 font-medium">
                                <i class="fas fa-image text-orange-400 mr-2"></i>
                                URL de la imagen
                            </label>
                            <input type="url" 
                                   name="imagen_principal" 
                                   id="imagen"
                                   value="{{ old('imagen_principal') }}"
                                   class="w-full bg-gray-700/50 border-2 rounded-xl p-3.5 text-white focus:border-orange-500 focus:outline-none transition-all duration-300"
                                   placeholder="https://ejemplo.com/imagen.jpg">
                            <div id="imagenError" class="text-red-400 text-sm mt-1 hidden">
                                <i class="fas fa-exclamation-circle mr-1"></i> Ingresa una URL válida
                            </div>
                            <div id="imagenOk" class="text-green-400 text-sm mt-1 hidden">
                                <i class="fas fa-check-circle mr-1"></i> URL válida
                            </div>
                            <p class="text-gray-500 text-xs mt-1">Deja en blanco para usar una imagen por defecto</p>
                        </div>

                        <!-- Checkboxes - full width -->
                        <div class="col-span-2 flex flex-wrap gap-6 pt-2">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" name="disponible" id="disponible" checked 
                                       class="w-5 h-5 rounded border-gray-600 bg-gray-700 text-orange-500 focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 focus:ring-offset-gray-800 cursor-pointer">
                                <span class="text-gray-300 group-hover:text-white transition">
                                    <i class="fas fa-check-circle text-green-500 mr-1"></i> Disponible
                                </span>
                            </label>
                            
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" name="destacado" id="destacado"
                                       class="w-5 h-5 rounded border-gray-600 bg-gray-700 text-orange-500 focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 focus:ring-offset-gray-800 cursor-pointer">
                                <span class="text-gray-300 group-hover:text-white transition">
                                    <i class="fas fa-star text-yellow-500 mr-1"></i> Destacado
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Botones mejorados -->
                    <div class="flex flex-col sm:flex-row justify-end gap-4 mt-8 pt-6 border-t border-gray-700">
                        <a href="{{ route('admin.productos.index') }}" 
                           class="px-6 py-3 border-2 border-gray-600 text-gray-300 rounded-xl hover:bg-gray-700 hover:border-gray-500 transition-all duration-300 text-center">
                            <i class="fas fa-times mr-2"></i> Cancelar
                        </a>
                        <button type="submit" 
                                id="submitBtn"
                                disabled
                                class="px-8 py-3 bg-gradient-to-r from-orange-500 via-pink-500 to-purple-600 text-white rounded-xl font-bold transition-all duration-300 shadow-lg shadow-orange-500/30 hover:scale-105 hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100">
                            <i class="fas fa-plus-circle mr-2"></i> Crear Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fadeIn {
        animation: fadeIn 0.6s ease-out;
    }
    
    input:focus, textarea:focus, select:focus {
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
    }
    
    input.valid, textarea.valid, select.valid {
        border-color: #10b981 !important;
        background: rgba(16, 185, 129, 0.05) !important;
    }
    
    input.invalid, textarea.invalid, select.invalid {
        border-color: #ef4444 !important;
        background: rgba(239, 68, 68, 0.05) !important;
    }
</style>

<script>
    // Elementos del formulario
    const nombre = document.getElementById('nombre');
    const descripcion = document.getElementById('descripcion');
    const precio = document.getElementById('precio');
    const categoria = document.getElementById('categoria_id');
    const stock = document.getElementById('stock');
    const stockMinimo = document.getElementById('stock_minimo');
    const imagen = document.getElementById('imagen');
    const submitBtn = document.getElementById('submitBtn');
    
    // Elementos de feedback
    const nombreError = document.getElementById('nombreError');
    const nombreOk = document.getElementById('nombreOk');
    const descripcionError = document.getElementById('descripcionError');
    const descripcionOk = document.getElementById('descripcionOk');
    const precioError = document.getElementById('precioError');
    const precioOk = document.getElementById('precioOk');
    const categoriaError = document.getElementById('categoriaError');
    const categoriaOk = document.getElementById('categoriaOk');
    const stockError = document.getElementById('stockError');
    const stockOk = document.getElementById('stockOk');
    const stockMinimoError = document.getElementById('stockMinimoError');
    const stockMinimoOk = document.getElementById('stockMinimoOk');
    const imagenError = document.getElementById('imagenError');
    const imagenOk = document.getElementById('imagenOk');
    
    // Función para validar nombre
    function validarNombre() {
        const valor = nombre.value.trim();
        if (valor.length === 0) {
            nombreError.classList.add('hidden');
            nombreOk.classList.add('hidden');
            nombre.classList.remove('valid', 'invalid');
            return false;
        } else if (valor.length < 3) {
            nombreError.classList.remove('hidden');
            nombreOk.classList.add('hidden');
            nombre.classList.add('invalid');
            nombre.classList.remove('valid');
            return false;
        } else {
            nombreError.classList.add('hidden');
            nombreOk.classList.remove('hidden');
            nombre.classList.add('valid');
            nombre.classList.remove('invalid');
            return true;
        }
    }
    
    // Función para validar descripción
    function validarDescripcion() {
        const valor = descripcion.value.trim();
        if (valor.length === 0) {
            descripcionError.classList.add('hidden');
            descripcionOk.classList.add('hidden');
            descripcion.classList.remove('valid', 'invalid');
            return false;
        } else if (valor.length < 10) {
            descripcionError.classList.remove('hidden');
            descripcionOk.classList.add('hidden');
            descripcion.classList.add('invalid');
            descripcion.classList.remove('valid');
            return false;
        } else {
            descripcionError.classList.add('hidden');
            descripcionOk.classList.remove('hidden');
            descripcion.classList.add('valid');
            descripcion.classList.remove('invalid');
            return true;
        }
    }
    
    // Función para validar precio
    function validarPrecio() {
        const valor = parseFloat(precio.value);
        if (isNaN(valor) || precio.value === '') {
            precioError.classList.add('hidden');
            precioOk.classList.add('hidden');
            precio.classList.remove('valid', 'invalid');
            return false;
        } else if (valor <= 0) {
            precioError.classList.remove('hidden');
            precioOk.classList.add('hidden');
            precio.classList.add('invalid');
            precio.classList.remove('valid');
            return false;
        } else {
            precioError.classList.add('hidden');
            precioOk.classList.remove('hidden');
            precio.classList.add('valid');
            precio.classList.remove('invalid');
            return true;
        }
    }
    
    // Función para validar categoría
    function validarCategoria() {
        const valor = categoria.value;
        if (valor === '') {
            categoriaError.classList.remove('hidden');
            categoriaOk.classList.add('hidden');
            categoria.classList.add('invalid');
            categoria.classList.remove('valid');
            return false;
        } else {
            categoriaError.classList.add('hidden');
            categoriaOk.classList.remove('hidden');
            categoria.classList.add('valid');
            categoria.classList.remove('invalid');
            return true;
        }
    }
    
    // Función para validar stock
    function validarStock() {
        const valor = parseInt(stock.value);
        if (isNaN(valor) || stock.value === '') {
            stockError.classList.add('hidden');
            stockOk.classList.add('hidden');
            stock.classList.remove('valid', 'invalid');
            return false;
        } else if (valor < 0) {
            stockError.classList.remove('hidden');
            stockOk.classList.add('hidden');
            stock.classList.add('invalid');
            stock.classList.remove('valid');
            return false;
        } else {
            stockError.classList.add('hidden');
            stockOk.classList.remove('hidden');
            stock.classList.add('valid');
            stock.classList.remove('invalid');
            return true;
        }
    }
    
    // Función para validar stock mínimo
    function validarStockMinimo() {
        const valor = parseInt(stockMinimo.value);
        if (isNaN(valor) || stockMinimo.value === '') {
            stockMinimoError.classList.add('hidden');
            stockMinimoOk.classList.add('hidden');
            stockMinimo.classList.remove('valid', 'invalid');
            return false;
        } else if (valor < 0) {
            stockMinimoError.classList.remove('hidden');
            stockMinimoOk.classList.add('hidden');
            stockMinimo.classList.add('invalid');
            stockMinimo.classList.remove('valid');
            return false;
        } else {
            stockMinimoError.classList.add('hidden');
            stockMinimoOk.classList.remove('hidden');
            stockMinimo.classList.add('valid');
            stockMinimo.classList.remove('invalid');
            return true;
        }
    }
    
    // Función para validar imagen (opcional)
    function validarImagen() {
        const valor = imagen.value.trim();
        if (valor === '') {
            imagenError.classList.add('hidden');
            imagenOk.classList.add('hidden');
            imagen.classList.remove('valid', 'invalid');
            return true; // Campo opcional
        }
        
        const urlRegex = /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/;
        if (!urlRegex.test(valor)) {
            imagenError.classList.remove('hidden');
            imagenOk.classList.add('hidden');
            imagen.classList.add('invalid');
            imagen.classList.remove('valid');
            return false;
        } else {
            imagenError.classList.add('hidden');
            imagenOk.classList.remove('hidden');
            imagen.classList.add('valid');
            imagen.classList.remove('invalid');
            return true;
        }
    }
    
    // Validar todo el formulario
    function validarFormulario() {
        const nombreValido = validarNombre();
        const descripcionValida = validarDescripcion();
        const precioValido = validarPrecio();
        const categoriaValida = validarCategoria();
        const stockValido = validarStock();
        const stockMinimoValido = validarStockMinimo();
        const imagenValida = validarImagen();
        
        if (nombreValido && descripcionValida && precioValido && categoriaValida && stockValido && stockMinimoValido && imagenValida) {
            submitBtn.disabled = false;
            return true;
        } else {
            submitBtn.disabled = true;
            return false;
        }
    }
    
    // Eventos en tiempo real
    nombre.addEventListener('input', () => {
        validarNombre();
        validarFormulario();
    });
    
    descripcion.addEventListener('input', () => {
        validarDescripcion();
        validarFormulario();
    });
    
    precio.addEventListener('input', () => {
        validarPrecio();
        validarFormulario();
    });
    
    categoria.addEventListener('change', () => {
        validarCategoria();
        validarFormulario();
    });
    
    stock.addEventListener('input', () => {
        validarStock();
        validarFormulario();
    });
    
    stockMinimo.addEventListener('input', () => {
        validarStockMinimo();
        validarFormulario();
    });
    
    imagen.addEventListener('input', () => {
        validarImagen();
        validarFormulario();
    });
    
    // Validar al cargar
    document.addEventListener('DOMContentLoaded', () => {
        validarFormulario();
    });
</script>
@endsection