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


    <h1>Show Product</h1>

    <div class="mb-3">
        <b>ID:</b> {{$product->id}} <br>
    </div>
    <div class="mb-3">
        <b>Name:</b> {{$product->name}} <br>
    </div>
    <div class="mb-3">
        <b>Description:</b> {{$product->description}} <br>
    </div>
    <div class="mb-3">
        <b>Price:</b> {{$product->price}} <br>
    </div>
    <div class="mb-3">
        <b>Created At:</b> {{$product->created_at}} <br> {{-- aqui se muestra la fecha de creación del producto --}}
    </div>
    <div class="mb-3">
        <b>Updated At:</b> {{$product->updated_at}} <br> {{-- aqui se muestra la fecha de actualización del producto --}}
    </div>

    <a href="{{ route('products.index') }}" class="btn btn-secondary"><i class="bi bi-x"></i> Back</a>

</div>


@endsection