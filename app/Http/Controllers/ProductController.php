<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        // Validar los datos
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Subir la imagen a Cloudinary solo si existe
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            try {
                $uploadedFile = Cloudinary::upload($request->file('image')->getRealPath())->getSecurePath();
                $validated['image'] = $uploadedFile;
            } catch (\Exception $e) {
                return redirect()->back()->withErrors('Error al subir la imagen: ' . $e->getMessage());
            }
        } else {
            $validated['image'] = null;
        }

        // Crear el producto
        Product::create($validated);
        
        return redirect()->route('products.index')->with('message', 'Producto creado exitosamente');
    }

    public function create()
    {
        return view('products.create');
    }
}
