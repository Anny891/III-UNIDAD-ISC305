@extends('layouts.app')
@section('title', 'Productos')
@section('content')
<div class="mb-6 flex items-center justify-between"><div><h1 class="text-2xl font-bold">Productos</h1><p>Búsqueda por texto, filtro por unidad de medida y paginación.</p></div><a href="{{ route('productos.create') }}" class="rounded bg-blue-700 px-4 py-2 text-white">Nuevo producto</a></div>
<form method="GET" action="{{ route('productos.index') }}" data-list-form data-region="productos-table" class="mb-4 grid gap-3 rounded bg-white p-4 md:grid-cols-3">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar nombre, código o descripción" class="rounded border p-2">
    <input name="unidad_medida" value="{{ request('unidad_medida') }}" placeholder="Filtrar unidad de medida" class="rounded border p-2">
    <button type="submit" class="rounded bg-slate-800 px-4 py-2 text-white">Buscar</button>
    <button type="button" data-list-clear class="rounded border border-slate-400 px-4 py-2">Limpiar</button>
</form>
<div data-list-status="productos-table" class="mb-2 min-h-6 text-sm" aria-live="polite"></div>
<div id="productos-table" data-list-region>@include('productos._tabla')</div>
@endsection
