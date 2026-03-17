<?php
namespace App\Http\Controllers; // Asegúrate que diga SOLO esto

use App\Models\User;
use App\Models\Producto;
use Illuminate\Http\Request;

class AdminController extends Controller {
    public function index() {
        $totalClientes = User::where('role', 'cliente')->count();
        $totalProductos = Producto::count();
        $clientes = User::where('role', 'cliente')->get();
        return view('admin.dashboard', compact('totalClientes', 'totalProductos', 'clientes'));
    }
}