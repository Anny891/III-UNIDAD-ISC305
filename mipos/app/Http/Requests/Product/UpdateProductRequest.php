<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array
    {
        $product = $this->route('producto');
        return ['nombre' => ['required', 'string', 'max:255'], 'codigo' => ['required', 'string', 'max:255', Rule::unique('productos', 'codigo')->ignore($product)], 'descripcion' => ['required', 'string', 'max:255'], 'unidad_medida' => ['required', 'string', 'max:255']];
    }
}
