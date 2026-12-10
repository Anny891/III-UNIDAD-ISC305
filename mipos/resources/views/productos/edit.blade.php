@extends('layouts.app')
@section('title', 'Editar producto')
@section('content')<h1 class="mb-6 text-2xl font-bold">Editar producto</h1><form method="POST" action="{{ route('productos.update', $producto) }}" class="max-w-xl rounded bg-white p-6 shadow">@method('PUT')@include('productos._form')</form>@endsection
