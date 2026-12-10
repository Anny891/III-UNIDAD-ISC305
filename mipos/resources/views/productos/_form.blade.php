@csrf
<label class="block">Nombre<input name="nombre" value="{{ old('nombre', $producto->nombre ?? '') }}" class="mt-1 w-full rounded border p-2" required></label>@error('nombre')<div class="text-red-700">{{ $message }}</div>@enderror
<label class="mt-4 block">Código<input name="codigo" value="{{ old('codigo', $producto->codigo ?? '') }}" class="mt-1 w-full rounded border p-2" required></label>@error('codigo')<div class="text-red-700">{{ $message }}</div>@enderror
<label class="mt-4 block">Descripción<textarea name="descripcion" class="mt-1 w-full rounded border p-2" required>{{ old('descripcion', $producto->descripcion ?? '') }}</textarea></label>@error('descripcion')<div class="text-red-700">{{ $message }}</div>@enderror
<label class="mt-4 block">Unidad de medida<input name="unidad_medida" value="{{ old('unidad_medida', $producto->unidad_medida ?? '') }}" class="mt-1 w-full rounded border p-2" required></label>@error('unidad_medida')<div class="text-red-700">{{ $message }}</div>@enderror
<button class="mt-6 rounded bg-blue-700 px-4 py-2 text-white">Guardar</button>
