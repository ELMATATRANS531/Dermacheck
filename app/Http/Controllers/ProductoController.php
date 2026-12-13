<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProductoController extends Controller
{
    private function obtenerOCrearCategoria(?string $nombreCategoria): int
    {
        $nombre = trim($nombreCategoria ?: 'Limpieza');

        $catId = DB::table('product_categories')
            ->where('name', $nombre)
            ->value('category_id');

        if (!$catId) {
            $catId = DB::table('product_categories')->insertGetId([
                'name'        => $nombre,
                'description' => 'Categoría ' . $nombre . ' - DermaCheck',
                'status'      => 1,
            ]);
        }

        return (int) $catId;
    }

    private function guardarImagenProducto(Request $request, int $productId): void
    {
        if (!$request->hasFile('image')) {
            return;
        }

        $archivo = $request->file('image');
        if (!$archivo->isValid()) {
            return;
        }

        $carpeta = public_path('img/productos');
        if (!File::exists($carpeta)) {
            File::makeDirectory($carpeta, 0755, true);
        }

        $nombreArchivo = 'prod_' . $productId . '_' . time() . '.' . $archivo->getClientOriginalExtension();
        $archivo->move($carpeta, $nombreArchivo);
        $rutaUrl = 'img/productos/' . $nombreArchivo;

        DB::table('product_images')->where('product_id', $productId)->update(['is_primary' => 0]);

        DB::table('product_images')->insert([
            'product_id'    => $productId,
            'url'           => $rutaUrl,
            'is_primary'    => 1,
            'display_order' => 1,
        ]);
    }

    public function index()
    {
        $productos = DB::table('products')
            ->leftJoin('product_categories', 'products.category_id', '=', 'product_categories.category_id')
            ->leftJoin('product_images', function ($join) {
                $join->on('products.product_id', '=', 'product_images.product_id')
                     ->where('product_images.is_primary', '=', 1);
            })
            ->select(
                'products.*',
                'product_categories.name as category_name',
                'product_images.url as image_url'
            )
            ->orderBy('products.product_id')
            ->get();

        return response()->json(['ok' => true, 'productos' => $productos]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name'          => ['required', 'string', 'max:120'],
            'description'   => ['nullable', 'string'],
            'price'         => ['required', 'numeric', 'min:0'],
            'stock'         => ['required', 'integer', 'min:0'],
            'category_name' => ['nullable', 'string', 'max:80'],
            'image'         => ['nullable', 'image', 'max:4096'],
        ]);

        $catId = $this->obtenerOCrearCategoria($datos['category_name'] ?? 'Limpieza');

        $id = DB::table('products')->insertGetId([
            'category_id'           => $catId,
            'name'                  => $datos['name'],
            'description'           => $datos['description'] ?: 'Producto dermatológico DermaCheck',
            'product_type'          => 'medication',
            'laboratory'            => 'DermaCheck Lab',
            'invima_registration'   => 'NSOC-00000-CO',
            'active_ingredient'     => 'Fórmula dermatológica',
            'presentation'          => 'Frasco x 100 ml',
            'concentration'         => 'Estándar',
            'price'                 => $datos['price'],
            'stock'                 => $datos['stock'],
            'requires_prescription' => 0,
            'status'                => 1,
        ]);

        $this->guardarImagenProducto($request, (int) $id);

        return response()->json(['ok' => true, 'product_id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'name'          => ['required', 'string', 'max:120'],
            'description'   => ['nullable', 'string'],
            'price'         => ['required', 'numeric', 'min:0'],
            'stock'         => ['required', 'integer', 'min:0'],
            'category_name' => ['nullable', 'string', 'max:80'],
            'image'         => ['nullable', 'image', 'max:4096'],
        ]);

        $catId = $this->obtenerOCrearCategoria($datos['category_name'] ?? 'Limpieza');

        DB::table('products')->where('product_id', $id)->update([
            'category_id' => $catId,
            'name'        => $datos['name'],
            'description' => $datos['description'] ?: 'Producto dermatológico DermaCheck',
            'price'       => $datos['price'],
            'stock'       => $datos['stock'],
        ]);

        $this->guardarImagenProducto($request, (int) $id);

        return response()->json(['ok' => true]);
    }

    public function destroy($id)
    {
        DB::table('product_images')->where('product_id', $id)->delete();
        DB::table('products')->where('product_id', $id)->delete();
        return response()->json(['ok' => true]);
    }
}
