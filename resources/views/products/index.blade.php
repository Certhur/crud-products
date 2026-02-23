@extends('layout.app')

@section('title','Product List')

@section('content')

<div class="container">



    <h1>Products</h1>

    @if (session('success'))
    <div class="alert alert-success mt-5">
        {{ session('success') }}
    </div>
    @endif

    <div class="text-end">
        <a href="{{route('products.create')}}" class="btn btn-primary"><i class="bi bi-plus"></i> Create</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Description</th>
                <th scope="col">Price</th>
                <th scope="col"></th><!-- aqui asignaremos un boton-->
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)

            <tr>
                <th scope="row"> {{$product->id}} </th>
                <td>{{$product->name}}</td>
                <td>{{$product->description}}</td>
                <td>{{$product->price}}</td>
                <td class="text-end">
                    <a href="{{route('products.show', $product->id)}}" class="btn btn-primary">View</a>
                    <a href="{{route('products.edit', $product->id)}}" class="btn btn-secondary">Edit</a>
                    <form action="{{route('products.destroy', $product->id)}}" method="POST" style="display:inline-block;">
                        @csrf <!-- token de seguridad para evitar ataques CSRF -->
                        @method('DELETE') <!-- especifica que el método HTTP es DELETE -->
                        <!--en blade se utiliza para indicar que el formulario debe enviar una solicitud DELETE al servidor, lo cual es necesario para eliminar un recurso en RESTful APIs.-->
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?')">Delete</button>
                    </form>
                </td>
            </tr>

            @endforeach

        </tbody>
    </table>

</div>

@endsection