<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Proveedor;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller  // ← Cambiar Controllers por Controller
{
    public function inicio()
    {
        try {
            $stats = [
                'total_productos' => Producto::count(),
                'total_clientes' => Cliente::count(),
                'total_proveedores' => Proveedor::count(),
                'total_ventas' => Venta::count(),
                'ventas_hoy' => Venta::whereDate('created_at', today())->count()
            ];

            return view('inicio', compact('stats'));
        } catch (\Exception $e) {
            $stats = [
                'total_productos' => 0,
                'total_clientes' => 0,
                'total_proveedores' => 0,
                'total_ventas' => 0,
                'ventas_hoy' => 0
            ];
            return view('inicio', compact('stats'));
        }
    }
}