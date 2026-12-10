@extends('layouts.app')
@section('title', 'Nuevo producto')
@section('content')<h1 class="mb-6 text-2xl font-bold">Nuevo producto</h1><form method="POST" action="{{ route('productos.store') }}" class="max-w-xl rounded bg-white p-6 shadow">@include('productos._form')</form>@endsection
