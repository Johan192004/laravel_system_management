<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-6">Bienvenido, {{ Auth::user()->name }}!</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <!-- Total Usuarios -->
                    <div class="bg-blue-100 rounded-lg p-6 shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Total Usuarios</p>
                                <p class="text-3xl font-bold text-blue-800">{{ \App\Models\User::count() }}</p>
                            </div>
                            <div class="bg-blue-500 rounded-full p-4">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Total Productos -->
                    <div class="bg-green-100 rounded-lg p-6 shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Total Productos</p>
                                <p class="text-3xl font-bold text-green-800">{{ \App\Models\Product::count() }}</p>
                            </div>
                            <div class="bg-green-500 rounded-full p-4">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Total Auditorías -->
                    <div class="bg-purple-100 rounded-lg p-6 shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Registros de Auditoría</p>
                                <p class="text-3xl font-bold text-purple-800">{{ \App\Models\Audit::count() }}</p>
                            </div>
                            <div class="bg-purple-500 rounded-full p-4">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Accesos Rápidos -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h4 class="text-lg font-semibold mb-4">Accesos Rápidos</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('users.index') }}" class="bg-white hover:bg-gray-100 border border-gray-200 rounded-lg p-4 text-center transition">
                                <p class="font-semibold text-gray-700">Ver Usuarios</p>
                            </a>
                            <a href="{{ route('users.create') }}" class="bg-white hover:bg-gray-100 border border-gray-200 rounded-lg p-4 text-center transition">
                                <p class="font-semibold text-gray-700">Crear Usuario</p>
                            </a>
                        @endif
                        <a href="{{ route('products.index') }}" class="bg-white hover:bg-gray-100 border border-gray-200 rounded-lg p-4 text-center transition">
                            <p class="font-semibold text-gray-700">Ver Productos</p>
                        </a>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('products.create') }}" class="bg-white hover:bg-gray-100 border border-gray-200 rounded-lg p-4 text-center transition">
                                <p class="font-semibold text-gray-700">Crear Producto</p>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Últimas Auditorías -->
                @php
                    $recentAudits = \App\Models\Audit::with('user')->latest()->take(5)->get();
                @endphp
                
                @if($recentAudits->count() > 0)
                <div class="mt-6">
                    <h4 class="text-lg font-semibold mb-4">Actividad Reciente</h4>
                    <div class="bg-gray-50 rounded-lg overflow-hidden">
                        <table class="min-w-full">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="py-2 px-4 text-left text-xs font-semibold text-gray-600">Usuario</th>
                                    <th class="py-2 px-4 text-left text-xs font-semibold text-gray-600">Acción</th>
                                    <th class="py-2 px-4 text-left text-xs font-semibold text-gray-600">Módulo</th>
                                    <th class="py-2 px-4 text-left text-xs font-semibold text-gray-600">Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAudits as $audit)
                                <tr class="border-b border-gray-200">
                                    <td class="py-2 px-4 text-sm">{{ $audit->user ? $audit->user->name : 'Sistema' }}</td>
                                    <td class="py-2 px-4 text-sm">{{ ucfirst($audit->event) }}</td>
                                    <td class="py-2 px-4 text-sm">{{ class_basename($audit->auditable_type) }}</td>
                                    <td class="py-2 px-4 text-sm">{{ $audit->created_at->diffForHumans() }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('audits.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">
                            Ver todas las auditorías →
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

