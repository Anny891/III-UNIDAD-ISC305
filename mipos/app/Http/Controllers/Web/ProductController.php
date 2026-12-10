<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\IndexProductRequest;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Product;
use App\Queries\ProductQuery;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly ProductQuery $query, private readonly ProductService $service) {}
    public function index(IndexProductRequest $request): View
    {
        $productos = $this->query->paginate($request->filters());
        return $request->ajax() ? view('productos._tabla', compact('productos')) : view('productos.index', compact('productos'));
    }
    public function create(): View { return view('productos.create'); }
    public function store(StoreProductRequest $request): RedirectResponse { $this->service->create($request->validated()); return redirect()->route('productos.index')->with('status', 'Producto creado correctamente.'); }
    public function show(Product $producto): View { return view('productos.show', compact('producto')); }
    public function edit(Product $producto): View { return view('productos.edit', compact('producto')); }
    public function update(UpdateProductRequest $request, Product $producto): RedirectResponse { $this->service->update($producto, $request->validated()); return redirect()->route('productos.index')->with('status', 'Producto actualizado correctamente.'); }
    public function destroy(Product $producto): RedirectResponse { $this->service->delete($producto->id); return redirect()->route('productos.index')->with('status', 'Producto enviado a la papelera.'); }
}
