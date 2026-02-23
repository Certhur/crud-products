<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));//compact comvierte un variable a un arreglo asociativo
    }

    
    public function create()
    {
        return view('products.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([//request->validate se utiliza para validar los datos enviados por el usuario antes de procesarlos. Si la validación falla, Laravel redirige automáticamente al usuario de vuelta al formulario con los errores de validación.
        //request es un objeto que representa la solicitud HTTP actual, y validate es un método que se utiliza para validar los datos de esa solicitud.
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric|min:0',],
            [ //creamos un segundo arreglo para personalizar los mensajes de error de validación. En este caso, se definen mensajes específicos para cada regla de validación, lo que permite proporcionar retroalimentación clara y específica al usuario en caso de que los datos ingresados no cumplan con los requisitos establecidos.
                'name.required' => 'El nombre es obligatorio.',
                'description.required' => 'La descripción es obligatoria.',
                'price.required' => 'El precio es obligatorio.',
                'price.numeric' => 'El precio debe ser un número.',
                'price.min' => 'El precio debe ser al menos 0.'
            ]
        );

        // Si la validación pasa, se crea un nuevo producto y se guarda en la base de datos
        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->save();

        // Redirige al usuario de vuelta a la lista de productos con un mensaje de éxito
        return redirect()->route('products.index')->with('success', 'Producto creado exitosamente.');
        //return tiene tres metodos que son redirect, view y response. 
        //que funcionan para redirigir a una ruta mostrar una vista o devolver una respuesta HTTP respectivamente. En este caso, se utiliza redirect para redirigir al usuario a la ruta products.index después de crear un nuevo producto, y with se utiliza para agregar un mensaje de éxito a la sesión que se puede mostrar en la vista de destino.
    }   //los parametros de with son clave-valor, donde 'success' es la clave que se utiliza para acceder al mensaje en la vista, y 'Product created successfully.' es el valor que contiene el mensaje de éxito que se mostrará al usuario.
    
   
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

 
    public function update(Request $request, Product $product)
    {
                $request->validate([
            'name' => 'required|regex:/^[\pL\s\-]+$/u',
            'description' => 'required',
            'price' => 'required|numeric|min:0',],
            [ 
                'name.required' => 'El nombre es obligatorio.',
                'name.regex' => 'El nombre solo puede contener letras, espacios y guiones.',
                'description.required' => 'La descripción es obligatoria.',
                'price.required' => 'El precio es obligatorio.',
                'price.numeric' => 'El precio debe ser un número.',
                'price.min' => 'El precio debe ser al menos 0.'
            ]
        );

        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->save();

        return redirect()->route('products.index')->with('success', 'Producto actualizado exitosamente.');

    }

  
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Producto eliminado exitosamente.');
    }
}
