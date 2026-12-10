@extends('layouts.app')
@section('title', 'Inventario inicial')
@section('page_title', 'Registrar inventario inicial')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>@endforeach
        </div>
    @endif
    <form class="card card-body" method="POST" action="{{ route('inventario.inicial.store') }}">
        @csrf
        <p>Registra mercadería que ya existía al iniciar el control. Cada alta crea un lote y una entrada en el Kardex.</p>
        <div class="row g-3 mb-3">
            <label class="col-md-6">Producto
                <select name="producto_id" class="form-select" required>
                    <option value="">Elige un producto</option>
                    @foreach ($productos as $producto)
                        <option value="{{ $producto->id }}" @selected((string) old('producto_id') === (string) $producto->id)>
                            {{ $producto->sku }} · {{ $producto->nombre }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label class="col-md-6">Código del nuevo lote
                <input name="codigo" class="form-control" maxlength="50" value="{{ old('codigo') }}" required>
            </label>
            <label class="col-md-4">Unidades existentes
                <input name="cantidad" class="form-control" type="number" min="1" max="2147483647" step="1"
                    value="{{ old('cantidad') }}" required>
            </label>
            <label class="col-md-4">Costo unitario en soles
                <input name="costo" class="form-control" type="number" min="0.0001" step="0.0001" value="{{ old('costo') }}"
                    required>
            </label>
            <label class="col-md-4">Vencimiento, si corresponde
                <input name="vencimiento" class="form-control" type="date" value="{{ old('vencimiento') }}">
            </label>
            <label class="col-12">Motivo
                <input name="motivo" class="form-control" maxlength="250" value="{{ old('motivo') }}" required>
            </label>
        </div>
        <div><button class="btn btn-primary">Registrar lote inicial</button></div>
    </form>
@endsection