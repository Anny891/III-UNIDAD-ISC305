<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array
    {
        return ['nombre' => ['required', 'string', 'max:255'], 'codigo' => ['required', 'string', 'max:255', 'unique:productos,codigo'], 'descripcion' => ['required', 'string', 'max:255'], 'unidad_medida' => ['required', 'string', 'max:255']];
    }
}
