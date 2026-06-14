@extends('layouts.app')

@section('title', 'Premium Product Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Hero Section dengan Gradient -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-800 p-8 mb-12 shadow-2xl" data-aos="fade-down">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-2 animate-gradient">
                        Product Management
                    </h1>
                    <p class="text-blue-100 text-lg">Kelola produk Anda dengan pengalaman premium</p>
                    <div class="flex items-center space-x-2 mt-4">
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-sm text-white">
                            <i class="fas fa-chart-line mr-2"></i>Real-time Updates
                        </span>
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-sm text-white">
                            <i class="fas fa-shield-alt mr-2"></i>Secure System
                        </span>
                    </div>
                </div>
                <div class="mt-6 md:mt-0">
                    <a href="{{ route('products.create') }}" 
                       class="group relative inline-flex items-center justify-center px-8 py-3 overflow-hidden font-bold text-white bg-gradient-to-r from-green-400 to-blue-500 rounded-xl shadow-2xl hover:scale-105 transition-all duration-300">
                        <span class="absolute inset-0 bg-gradient-to-r from-green-500 to-blue-600 opacity-0 group-hover:opacity-100 transition"></span>
                        <span class="relative flex items-center">
                            <i class="fas fa-plus-circle mr-2 text-xl group-hover:rotate-90 transition-transform duration-300"></i>
                            Tambah Produk Baru
                        </span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Decorative Elements -->
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-white rounded-full opacity-10"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-48 h-48 bg-white rounded-full opacity-10"></div>
    </div>
    
    <!-- Alert Messages Premium -->
    @if(session('success'))
        <div class="mb-8 transform transition-all duration-500" data-aos="fade-up">
            <div class="bg-gradient-to-r from-green-400 to-green-500 rounded-xl shadow-lg p-4 relative overflow-hidden">
                <div class="absolute inset-0 bg-white opacity-20"></div>
                <div class="relative flex items-center text-white">
                    <div class="bg-white/20 rounded-full p-2 mr-4">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg">Success!</h3>
                        <p class="text-green-50">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12" data-aos="fade-up" data-aos-delay="100">
        <div class="glass-card rounded-2xl p-6 hover-lift cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Produk</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $products->total() }}</p>
                </div>
                <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl p-3">
                    <i class="fas fa-boxes text-white text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <i class="fas fa-chart-line text-green-500 mr-1"></i>
                <span class="text-green-600">+12%</span>
                <span class="text-gray-500 ml-2">from last month</span>
            </div>
        </div>
        
        <div class="glass-card rounded-2xl p-6 hover-lift cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Value</p>
                    <p class="text-3xl font-bold text-gray-800">Rp {{ number_format($products->sum('price'), 0, ',', '.') }}</p>
                </div>
                <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-xl p-3">
                    <i class="fas fa-chart-line text-white text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                <span class="text-green-600">+8.5%</span>
            </div>
        </div>
        
        <div class="glass-card rounded-2xl p-6 hover-lift cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Low Stock Items</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $products->where('stock', '<', 10)->count() }}</p>
                </div>
                <div class="bg-gradient-to-br from-orange-400 to-red-600 rounded-xl p-3">
                    <i class="fas fa-exclamation-triangle text-white text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <i class="fas fa-clock text-orange-500 mr-1"></i>
                <span class="text-orange-600">Need attention</span>
            </div>
        </div>
        
        <div class="glass-card rounded-2xl p-6 hover-lift cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Stok</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $products->sum('stock') }}</p>
                </div>
                <div class="bg-gradient-to-br from-purple-400 to-pink-600 rounded-xl p-3">
                    <i class="fas fa-cubes text-white text-2xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Products View dengan TABLE sebagai DEFAULT -->
    <div data-aos="fade-up" data-aos-delay="200">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                <i class="fas fa-table mr-3 text-blue-500"></i>
                Daftar Produk
            </h2>
            <div class="flex space-x-2">
                <button onclick="toggleView('table')" id="tableViewBtn" class="bg-blue-500 text-white px-4 py-2 rounded-lg transition-all duration-300 flex items-center space-x-2">
                    <i class="fas fa-table"></i>
                    <span>Tabel</span>
                </button>
                <button onclick="toggleView('grid')" id="gridViewBtn" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-all duration-300 flex items-center space-x-2">
                    <i class="fas fa-th"></i>
                    <span>Gallery</span>
                </button>
            </div>
        </div>
        
        <!-- TABLE VIEW (DEFAULT - LANGSUNG TERLIHAT) -->
        <div id="tableView" class="block">
            <div class="glass-card rounded-2xl overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-gray-800 to-gray-900">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase">No</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase">Nama Produk</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase">Deskripsi</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase">Harga</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase">Stok</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white/50">
                            @forelse($products as $index => $product)
                            <tr class="hover:bg-white/70 transition">
                                <td class="px-6 py-4 text-sm">{{ $index + $products->firstItem() }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-900">{{ $product->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">{{ $product->description ?: '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="text-green-600 font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $stockBadgeClass = $product->stock == 0 ? 'bg-red-100 text-red-800' : ($product->stock < 10 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800');
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $stockBadgeClass }}">
                                        <i class="fas fa-box mr-1"></i>
                                        {{ $product->stock }} unit
                                    </span>
                                </td>
                                <td class="px-6 py-4 space-x-3">
                                    <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-900 transition inline-flex items-center">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </a>
                                    <button onclick="confirmDelete({{ $product->id }}, '{{ $product->name }}')" class="text-red-600 hover:text-red-900 transition inline-flex items-center ml-2">
                                        <i class="fas fa-trash mr-1"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-box-open text-4xl mb-2"></i>
                                        <p class="text-lg">Belum ada data produk</p>
                                        <a href="{{ route('products.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">
                                            Klik di sini untuk tambah produk pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- GALLERY VIEW (Sembunyi dulu, muncul kalau ditekan tombol Gallery) -->
        <div id="gridView" class="hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($products as $index => $product)
                    <div class="glass-card rounded-2xl overflow-hidden hover-lift transition-all duration-300 group" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <!-- Product Image Placeholder with Gradient -->
                        <div class="relative h-48 bg-gradient-to-br from-blue-400 to-purple-600 flex items-center justify-center overflow-hidden">
                            <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-30 transition"></div>
                            <i class="fas fa-box-open text-white text-6xl opacity-50 group-hover:scale-110 transition-transform duration-300"></i>
                            <div class="absolute top-4 right-4">
                                <span class="bg-white/20 backdrop-blur-sm px-2 py-1 rounded-lg text-white text-xs">
                                    <i class="fas fa-eye"></i> {{ rand(10, 100) }} views
                                </span>
                            </div>
                            <!-- Stock Badge -->
                            <div class="absolute bottom-4 left-4">
                                @php
                                    $stockColor = $product->stock == 0 ? 'red' : ($product->stock < 10 ? 'yellow' : 'green');
                                    $stockBg = $product->stock == 0 ? 'bg-red-500' : ($product->stock < 10 ? 'bg-yellow-500' : 'bg-green-500');
                                @endphp
                                <span class="{{ $stockBg }} text-white px-2 py-1 rounded-lg text-xs font-semibold">
                                    <i class="fas fa-box mr-1"></i>
                                    Stok: {{ $product->stock }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition line-clamp-1">
                                    {{ $product->name }}
                                </h3>
                            </div>
                            
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2 min-h-[40px]">
                                {{ $product->description ?: 'Tidak ada deskripsi untuk produk ini' }}
                            </p>
                            
                            <div class="flex justify-between items-center mb-4">
                                <div class="bg-gradient-to-r from-yellow-400 to-orange-500 rounded-lg px-3 py-1 inline-block">
                                    <span class="text-white font-bold text-lg">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="flex items-center space-x-1 text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <span class="text-gray-500 text-xs">(4.5)</span>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex space-x-3">
                                <a href="{{ route('products.edit', $product) }}" 
                                   class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-300 text-center">
                                    <i class="fas fa-edit mr-2"></i>Edit
                                </a>
                                <button onclick="confirmDelete({{ $product->id }}, '{{ $product->name }}')"
                                        class="flex-1 bg-gradient-to-r from-red-500 to-pink-600 text-white px-4 py-2 rounded-lg hover:from-red-600 hover:to-pink-700 transition-all duration-300">
                                    <i class="fas fa-trash mr-2"></i>Hapus
                                </button>
                            </div>
                        </div>
                        
                        <form id="delete-form-{{ $product->id }}" 
                              action="{{ route('products.destroy', $product) }}" 
                              method="POST" 
                              class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20">
                        <div class="glass-card rounded-2xl p-12 max-w-md mx-auto">
                            <i class="fas fa-box-open text-6xl text-gray-400 mb-4"></i>
                            <h3 class="text-2xl font-bold text-gray-700 mb-2">Belum Ada Produk</h3>
                            <p class="text-gray-500 mb-6">Mulai dengan menambahkan produk pertama Anda</p>
                            <a href="{{ route('products.create') }}" class="inline-flex items-center bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition">
                                <i class="fas fa-plus mr-2"></i>Tambah Produk
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </div>
</div>

<script>
// Inisialisasi: TABLE VIEW sebagai DEFAULT
document.addEventListener('DOMContentLoaded', function() {
    // Pastikan table view terlihat, grid view tersembunyi
    document.getElementById('tableView').classList.remove('hidden');
    document.getElementById('tableView').classList.add('block');
    document.getElementById('gridView').classList.add('hidden');
    
    // Set button style: Tabel aktif (biru), Gallery tidak aktif (abu-abu)
    const tableBtn = document.getElementById('tableViewBtn');
    const gridBtn = document.getElementById('gridViewBtn');
    
    tableBtn.classList.add('bg-blue-500', 'text-white');
    tableBtn.classList.remove('bg-gray-200', 'text-gray-700');
    
    gridBtn.classList.remove('bg-blue-500', 'text-white');
    gridBtn.classList.add('bg-gray-200', 'text-gray-700');
});

function confirmDelete(id, name) {
    Swal.fire({
        title: 'Hapus Produk?',
        text: `Apakah Anda yakin ingin menghapus "${name}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    });
}

function toggleView(view) {
    const tableView = document.getElementById('tableView');
    const gridView = document.getElementById('gridView');
    const tableBtn = document.getElementById('tableViewBtn');
    const gridBtn = document.getElementById('gridViewBtn');
    
    if (view === 'table') {
        // Tampilkan Tabel, sembunyikan Gallery
        tableView.classList.remove('hidden');
        tableView.classList.add('block');
        gridView.classList.add('hidden');
        
        // Update button style
        tableBtn.classList.add('bg-blue-500', 'text-white');
        tableBtn.classList.remove('bg-gray-200', 'text-gray-700');
        gridBtn.classList.remove('bg-blue-500', 'text-white');
        gridBtn.classList.add('bg-gray-200', 'text-gray-700');
    } else {
        // Tampilkan Gallery, sembunyikan Tabel
        tableView.classList.add('hidden');
        gridView.classList.remove('hidden');
        
        // Update button style
        gridBtn.classList.add('bg-blue-500', 'text-white');
        gridBtn.classList.remove('bg-gray-200', 'text-gray-700');
        tableBtn.classList.remove('bg-blue-500', 'text-white');
        tableBtn.classList.add('bg-gray-200', 'text-gray-700');
    }
}

// Add SweetAlert for better confirm dialog
const swalScript = document.createElement('script');
swalScript.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
document.head.appendChild(swalScript);
</script>

<style>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection