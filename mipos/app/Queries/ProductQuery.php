<?php

namespace App\Queries;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductQuery
{
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = Product::query()->orderBy('id');
        if (! empty($filters['q'])) {
            $term = $filters['q'];
            $query->where(fn ($q) => $q->where('nombre', 'like', "%{$term}%")
                ->orWhere('codigo', 'like', "%{$term}%")
                ->orWhere('descripcion', 'like', "%{$term}%"));
        }
        if (! empty($filters['unidad_medida'])) {
            $query->where('unidad_medida', $filters['unidad_medida']);
        }
        return $query->paginate(10)->withQueryString();
    }
}
