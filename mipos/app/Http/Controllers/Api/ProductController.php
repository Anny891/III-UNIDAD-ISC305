<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\IndexProductRequest;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Queries\ProductQuery;
use App\Services\ProductService;

class ProductController extends Controller
{
    public function __construct(private readonly ProductQuery $query, private readonly ProductService $service) {}
    public function index(IndexProductRequest $request) { return ProductResource::collection($this->query->paginate($request->filters())); }
    public function show(Product $producto) { return new ProductResource($producto); }
    public function store(StoreProductRequest $request) { return (new ProductResource($this->service->create($request->validated())))->response()->setStatusCode(201); }
    public function update(UpdateProductRequest $request, Product $producto) { return new ProductResource($this->service->update($producto, $request->validated())); }
    public function destroy(Product $producto) { $this->service->delete($producto->id); return response()->noContent(); }
    public function trash(IndexProductRequest $request)
    {
        $filters = $request->filters();
        $query = Product::onlyTrashed()->orderBy('id');
        if (! empty($filters['q'])) {
            $term = $filters['q'];
            $query->where(fn ($q) => $q->where('nombre', 'like', "%{$term}%")
                ->orWhere('codigo', 'like', "%{$term}%")
                ->orWhere('descripcion', 'like', "%{$term}%"));
        }
        if (! empty($filters['unidad_medida'])) {
            $query->where('unidad_medida', $filters['unidad_medida']);
        }
        return ProductResource::collection(
            $query->paginate(10)->withQueryString()
        );
    }
    public function restore(int $producto) { return new ProductResource($this->service->restore($producto)); }
}
