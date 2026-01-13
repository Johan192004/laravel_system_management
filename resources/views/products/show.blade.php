<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalles del Producto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="mb-4">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        ← Volver a Productos
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-auto rounded-lg shadow-lg">
                        @else
                            <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                                <span class="text-gray-500">Sin imagen</span>
                            </div>
                        @endif
                    </div>

                    <div>
                        <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
                        
                        <div class="mb-4">
                            <h3 class="text-lg font-semibold text-gray-700">Descripción:</h3>
                            <p class="text-gray-600">{{ $product->description }}</p>
                        </div>

                        <div class="mb-4">
                            <h3 class="text-lg font-semibold text-gray-700">Precio:</h3>
                            <p class="text-2xl font-bold text-green-600">${{ number_format($product->price, 2) }}</p>
                        </div>

                        <div class="mb-4">
                            <p class="text-sm text-gray-500">
                                <strong>Creado:</strong> {{ $product->created_at->format('d/m/Y H:i') }}
                            </p>
                            <p class="text-sm text-gray-500">
                                <strong>Última actualización:</strong> {{ $product->updated_at->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        <div class="flex gap-2">
                            @if(Auth::user()->isAdmin() || $product->user_id === Auth::id())
                                <a href="{{ route('products.edit', $product->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                    Editar
                                </a>
                                
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                                        Eliminar
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
