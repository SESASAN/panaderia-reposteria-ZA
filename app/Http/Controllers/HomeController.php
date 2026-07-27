<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class HomeController extends Controller
{
    public function __invoke()
    {
        $productosPanaderia = Producto::where('categoria_id', 1)
            ->select(['id', 'nombre', 'slug', 'precio', 'imagen'])
            ->get();

        return view('home', compact('productosPanaderia'));
    }
}
