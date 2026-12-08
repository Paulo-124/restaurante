<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;

class ProductoController extends Controller
{
    /**
     * Mostrar productos con búsqueda, filtros y paginación.
     */
    public function index()
    {
        $consulta = Producto::with('categoria');

        if (request('buscar')) {
            $consulta->where('nombre', 'ilike', '%' . request('buscar') . '%');
        }

        if (request('categoria_id')) {
            $consulta->where('categoria_id', request('categoria_id'));
        }

        if (request('estado') === 'activos') {
            $consulta->where('activo', true);
        } elseif (request('estado') === 'agotados') {
            $consulta->where('activo', false);
        }

        $productos = $consulta
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.index', compact('productos', 'categorias'));
    }

    /**
     * Mostrar formulario de registro.
     */
    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.create', compact('categorias'));
    }

    /**
     * Guardar un producto.
     */
    public function store(StoreProductoRequest $request)
    {
        Producto::create($request->validated());

        return redirect()
            ->route('productos.index')
            ->with('ok', 'Producto registrado correctamente.');
    }

    /**
     * Mostrar ficha del producto.
     */
    public function show(Producto $producto)
    {
        $producto->load('categoria');

        return view('productos.show', compact('producto'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(Producto $producto)
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.edit', compact('producto', 'categorias'));
    }

    /**
     * Actualizar un producto.
     */
    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $producto->update($request->validated());

        return redirect()
            ->route('productos.show', $producto)
            ->with('ok', 'Producto actualizado correctamente.');
    }

    /**
     * Cambiar el estado de un producto.
     */
    public function cambiarEstado(Producto $producto)
    {
        $producto->update([
            'activo' => !$producto->activo,
        ]);

        return redirect()
            ->route('productos.index')
            ->with('ok', 'Estado del producto actualizado correctamente.');
    }

    /**
     * Eliminar un producto.
     */
    public function destroy(Producto $producto)
    {
        if ($producto->pedidoItems()->exists()) {
            return redirect()
                ->route('productos.index')
                ->with('error', 'No se puede eliminar un producto que tiene pedidos asociados.');
        }

        $producto->delete();

        return redirect()
            ->route('productos.index')
            ->with('ok', 'Producto eliminado correctamente.');
    }
}
