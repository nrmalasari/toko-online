@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="glass-card rounded-3xl shadow-2xl overflow-hidden" data-aos="zoom-in">
        <!-- Header dengan Gradient -->
        <div class="relative bg-gradient-to-r from-orange-500 via-red-500 to-pink-600 px-8 py-8 overflow-hidden">
            <div class="absolute inset-0">
                <svg class="absolute bottom-0 left-0 w-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
                </svg>
            </div>
            <div class="relative z-10 flex items-center">
                <div class="bg-white/20 backdrop-blur-lg rounded-2xl p-4 mr-5">
                    <i class="fas fa-edit text-white text-4xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">Edit Produk</h1>
                    <p class="text-orange-100">Perbarui informasi produk Anda</p>
                </div>
            </div>
        </div>
        
        <form action="{{ route('products.update', $product) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div class="group" data-aos="fade-right">
                    <label for="name" class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-tag text-orange-500 mr-2"></i>
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name', $product->name) }}"
                           class="w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="group" data-aos="fade-right" data-aos-delay="50">
                    <label for="description" class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-align-left text-orange-500 mr-2"></i>
                        Deskripsi
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="5"
                              class="w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('description', $product->description) }}</textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="group" data-aos="fade-right" data-aos-delay="100">
                        <label for="price" class="block text-gray-700 font-bold mb-2">
                            <i class="fas fa-money-bill-wave text-orange-500 mr-2"></i>
                            Harga <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="price" 
                               id="price" 
                               step="0.01"
                               value="{{ old('price', $product->price) }}"
                               class="w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 @error('price') border-red-500 @enderror">
                        @error('price')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="group" data-aos="fade-right" data-aos-delay="150">
                        <label for="stock" class="block text-gray-700 font-bold mb-2">
                            <i class="fas fa-cubes text-orange-500 mr-2"></i>
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="stock" 
                               id="stock" 
                               value="{{ old('stock', $product->stock) }}"
                               class="w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 @error('stock') border-red-500 @enderror">
                        @error('stock')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end space-x-4 mt-8 pt-6 border-t-2 border-gray-100">
                <a href="{{ route('products.index') }}" 
                   class="px-6 py-3 bg-gray-200 rounded-xl hover:bg-gray-300 transition">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" 
                        class="px-8 py-3 bg-gradient-to-r from-orange-500 to-red-600 text-white rounded-xl hover:shadow-xl transition transform hover:scale-105">
                    <i class="fas fa-save mr-2"></i>Update Produk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection