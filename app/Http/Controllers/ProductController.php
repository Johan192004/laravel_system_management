<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Cloudinary\Cloudinary;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0|max:999999999.99',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'price.max' => 'The price cannot be greater than 999,999,999.99',
        ]);

        // Upload image to Cloudinary
        if ($request->hasFile('image')) {
            try {
                $file = $request->file('image');
                
                // Initialize Cloudinary with credentials
                $cloudinary = new Cloudinary([
                    'cloud' => [
                        'cloud_name' => config('cloudinary.cloud_name'),
                        'api_key' => config('cloudinary.api_key'),
                        'api_secret' => config('cloudinary.api_secret'),
                    ]
                ]);
                
                // Upload file
                $uploadResult = $cloudinary->uploadApi()->upload($file->getRealPath(), [
                    'folder' => 'products',
                    'resource_type' => 'auto',
                    'quality' => 'auto',
                    'fetch_format' => 'auto',
                ]);
                
                $validated['image'] = $uploadResult['secure_url'];
                
                \Log::info('Image uploaded to Cloudinary', ['url' => $validated['image']]);
            } catch (\Exception $e) {
                \Log::error('Cloudinary upload error: ' . $e->getMessage(), [
                    'code' => $e->getCode(),
                    'trace' => $e->getTraceAsString()
                ]);
                return redirect()->back()->withInput()->withErrors('Error uploading image: ' . $e->getMessage());
            }
        } else {
            $validated['image'] = null;
        }

        // Add user_id to validated data
        $validated['user_id'] = auth()->id();

        // Create the product
        try {
            Product::create($validated);
            return redirect()->route('products.index')->with('message', 'Product created successfully');
        } catch (\Exception $e) {
            \Log::error('Product creation error: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors('Error creating product: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('products.create');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        
        // Check if user owns the product or is admin
        if (!auth()->user()->isAdmin() && $product->user_id !== auth()->id()) {
            abort(403, 'Unauthorized. You can only edit your own products.');
        }
        
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        // Check if user owns the product or is admin
        if (!auth()->user()->isAdmin() && $product->user_id !== auth()->id()) {
            abort(403, 'Unauthorized. You can only edit your own products.');
        }

        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0|max:999999999.99',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'price.max' => 'The price cannot be greater than 999,999,999.99',
        ]);

        // Upload new image to Cloudinary if provided
        if ($request->hasFile('image')) {
            try {
                $file = $request->file('image');
                
                // Initialize Cloudinary with credentials
                $cloudinary = new Cloudinary([
                    'cloud' => [
                        'cloud_name' => config('cloudinary.cloud_name'),
                        'api_key' => config('cloudinary.api_key'),
                        'api_secret' => config('cloudinary.api_secret'),
                    ]
                ]);
                
                // Upload file
                $uploadResult = $cloudinary->uploadApi()->upload($file->getRealPath(), [
                    'folder' => 'products',
                    'resource_type' => 'auto',
                    'quality' => 'auto',
                    'fetch_format' => 'auto',
                ]);
                
                $validated['image'] = $uploadResult['secure_url'];
                
                \Log::info('Image uploaded to Cloudinary', ['url' => $validated['image']]);
            } catch (\Exception $e) {
                \Log::error('Cloudinary upload error: ' . $e->getMessage());
                return redirect()->back()->withInput()->withErrors('Error uploading image: ' . $e->getMessage());
            }
        }

        // Update the product
        try {
            $product->update($validated);
            return redirect()->route('products.index')->with('message', 'Product updated successfully');
        } catch (\Exception $e) {
            \Log::error('Product update error: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors('Error updating product: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);
            
            // Check if user owns the product or is admin
            if (!auth()->user()->isAdmin() && $product->user_id !== auth()->id()) {
                abort(403, 'Unauthorized. You can only delete your own products.');
            }
            
            $product->delete();
            return redirect()->route('products.index')->with('message', 'Product deleted successfully');
        } catch (\Exception $e) {
            \Log::error('Product deletion error: ' . $e->getMessage());
            return redirect()->back()->withErrors('Error deleting product: ' . $e->getMessage());
        }
    }
}

