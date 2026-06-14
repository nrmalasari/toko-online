@extends('layouts.app')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Animated Card -->
    <div class="glass-card rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-500" data-aos="zoom-in">
        <!-- Header dengan Wave Pattern -->
        <div class="relative bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 px-8 py-8 overflow-hidden">
            <div class="absolute inset-0">
                <svg class="absolute bottom-0 left-0 w-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
                </svg>
            </div>
            <div class="relative z-10 flex items-center">
                <div class="bg-white/20 backdrop-blur-lg rounded-2xl p-4 mr-5">
                    <i class="fas fa-plus-circle text-white text-4xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">Tambah Produk Baru</h1>
                    <p class="text-blue-100">Isi form berikut untuk menambahkan produk ke database</p>
                </div>
            </div>
        </div>
        
        <!-- Form Content -->
        <form action="{{ route('products.store') }}" method="POST" class="p-8">
            @csrf
            
            <div class="space-y-6">
                <!-- Nama Produk Field -->
                <div class="group" data-aos="fade-right">
                    <label for="name" class="block text-gray-700 font-bold mb-2 flex items-center">
                        <i class="fas fa-tag text-blue-500 mr-2"></i>
                        Nama Produk
                        <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-box text-gray-400"></i>
                        </div>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name') }}"
                               class="w-full pl-10 pr-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('name') border-red-500 @enderror"
                               placeholder="Contoh: iPhone 15 Pro Max"
                               autocomplete="off">
                    </div>
                    @error('name')
                        <p class="text-red-500 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="text-gray-400 text-xs mt-1">Maksimal 100 karakter</p>
                </div>
                
                <!-- Deskripsi Field -->
                <div class="group" data-aos="fade-right" data-aos-delay="50">
                    <label for="description" class="block text-gray-700 font-bold mb-2 flex items-center">
                        <i class="fas fa-align-left text-blue-500 mr-2"></i>
                        Deskripsi Produk
                        <span class="text-gray-400 text-sm ml-2">(Opsional)</span>
                    </label>
                    <div class="relative">
                        <textarea name="description" 
                                  id="description" 
                                  rows="5"
                                  class="w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('description') border-red-500 @enderror"
                                  placeholder="Deskripsikan produk Anda secara lengkap...">{{ old('description') }}</textarea>
                    </div>
                    @error('description')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Price & Stock Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Harga Field -->
                    <div class="group" data-aos="fade-right" data-aos-delay="100">
                        <label for="price" class="block text-gray-700 font-bold mb-2 flex items-center">
                            <i class="fas fa-money-bill-wave text-blue-500 mr-2"></i>
                            Harga Produk
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-bold">Rp</span>
                            </div>
                            <input type="number" 
                                   name="price" 
                                   id="price" 
                                   step="0.01"
                                   value="{{ old('price') }}"
                                   class="w-full pl-12 pr-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('price') border-red-500 @enderror"
                                   placeholder="0.00">
                        </div>
                        @error('price')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Stok Field -->
                    <div class="group" data-aos="fade-right" data-aos-delay="150">
                        <label for="stock" class="block text-gray-700 font-bold mb-2 flex items-center">
                            <i class="fas fa-cubes text-blue-500 mr-2"></i>
                            Stok Produk
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   name="stock" 
                                   id="stock" 
                                   value="{{ old('stock', 0) }}"
                                   class="w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('stock') border-red-500 @enderror"
                                   placeholder="Jumlah stok">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-gray-400">unit</span>
                            </div>
                        </div>
                        @error('stock')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 mt-8 pt-6 border-t-2 border-gray-100" data-aos="fade-up">
                <a href="{{ route('products.index') }}" 
                   class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition-all duration-300 flex items-center group">
                    <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition"></i>
                    Kembali
                </a>
                <button type="submit" 
                        class="px-8 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-xl hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center group">
                    <i class="fas fa-save mr-2 group-hover:rotate-12 transition"></i>
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
    
    <!-- Quick Tips Card -->
    <div class="mt-8 glass-card rounded-2xl p-6" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-start space-x-4">
            <div class="bg-blue-100 rounded-full p-3">
                <i class="fas fa-lightbulb text-blue-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800 mb-2">💡 Tips Pengisian</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i>Gunakan nama produk yang jelas dan mudah diingat</li>
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i>Deskripsi yang detail akan membantu pelanggan</li>
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i>Pastikan harga dan stok sesuai dengan kondisi riil</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection