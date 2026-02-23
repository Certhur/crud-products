@extends('layout.app')

@section('title','Create Product')

@section('content')

<div class="container">

    @if ($errors->any())
    <div class="alert alert-danger mt-2">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif


    <h1>Edit Product</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PATCH') <!-- especifica que el método HTTP es PATCH, lo cual es necesario para actualizar un recurso en RESTful APIs. -->

        <div>
            <label for="id" class="form-label">ID</label>
            <input type="text" class="form-control" id="id" name="id" value="{{ $product->id }}" readonly>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" placeholder="Enter product name">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="text" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}" placeholder="Enter product price">
        </div>

        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Create Product</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary"><i class="bi bi-x"></i> Cancel</a>

    </form>
</div>


@endsection