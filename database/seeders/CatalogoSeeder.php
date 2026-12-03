<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $entradas = Categoria::create([
            'nombre' => 'Entradas',
            'descripcion' => 'Platos para iniciar la comida',
        ]);

        $fondo = Categoria::create([
            'nombre' => 'Platos de fondo',
            'descripcion' => 'Platos principales del restaurante',
        ]);

        $bebidas = Categoria::create([
            'nombre' => 'Bebidas',
            'descripcion' => 'Bebidas frías y refrescantes',
        ]);

        $postres = Categoria::create([
            'nombre' => 'Postres',
            'descripcion' => 'Postres tradicionales',
        ]);

        $productos = [
            [$entradas, 'Causa limeña', 18, true],
            [$entradas, 'Papa a la huancaína', 16, true],
            [$entradas, 'Anticuchos', 22, true],

            [$fondo, 'Lomo saltado', 34, true],
            [$fondo, 'Ají de gallina', 28, true],
            [$fondo, 'Ceviche mixto', 38, true],
            [$fondo, 'Arroz con pollo', 26, true],
            [$fondo, 'Trucha frita', 30, false],

            [$bebidas, 'Chicha morada', 9, true],
            [$bebidas, 'Limonada', 8, true],
            [$bebidas, 'Gaseosa personal', 6, true],
            [$bebidas, 'Cerveza Cusqueña', 12, true],

            [$postres, 'Suspiro limeño', 12, true],
            [$postres, 'Mazamorra morada', 10, true],
        ];

        foreach ($productos as [$categoria, $nombre, $precio, $activo]) {
            Producto::create([
                'categoria_id' => $categoria->id,
                'nombre' => $nombre,
                'precio' => $precio,
                'activo' => $activo,
            ]);
        }
    }
}