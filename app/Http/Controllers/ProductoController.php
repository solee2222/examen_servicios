<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::query();

        if ($s = $request->query('search')) {
            $query->where('nombre', 'like', "%$s%");
        }

        return ProductoResource::collection($query->orderBy('id', 'desc')->paginate(5));
    }
}
