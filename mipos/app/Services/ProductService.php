<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function create(array $data): Product
    {
        return DB::transaction(fn () => Product::create($data));
    }

    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $product->fill($data);
            $product->save();
            return $product->refresh();
        });
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {
            $product = Product::lockForUpdate()->findOrFail($id);
            if ($product->delete() === false) {
                throw new \RuntimeException('No se pudo eliminar el producto.');
            }
        });
    }

    public function restore(int $id): Product
    {
        return DB::transaction(function () use ($id) {
            $product = Product::onlyTrashed()->lockForUpdate()->findOrFail($id);
            if ($product->restore() === false) {
                throw new \RuntimeException('No se pudo restaurar el producto.');
            }
            return $product->refresh();
        });
    }
}
