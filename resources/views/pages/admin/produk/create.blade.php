<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Tambah Produk | BUMDES Legokulon</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
            };
        </script>
        <!-- Alpine.js -->
        <script src="//unpkg.com/alpinejs" defer></script>
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    </head>
    <body
        x-data="{ sidebarOpen: false, darkMode: localStorage.getItem('theme') === 'dark' }"
        x-init="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')"
        x-effect="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')"
        class="transition-all duration-300 ease-in-out bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200"
        >
        <div class="flex h-screen overflow-hidden relative">
            <!-- Sidebar -->
            <x-sidebar />
            <!-- Main Content -->
            <div class="flex-1 flex flex-col overflow-y-auto">
                <!-- Navbar -->
                <nav class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 shadow-sm px-5 py-4 flex justify-between items-center sticky top-0 z-20 transition-all duration-300 ease-in-out">
                    <div class="flex gap-2 justify-center items-center">
                        <!-- Sidebar Toggle -->
                        <button @click="sidebarOpen = true" class="lg:hidden text-gray-700 dark:text-gray-200">
                        <i class="bi bi-list text-xl"></i>
                        </button>
                        <h1 class="text-xl font-bold">Tambah Produk</h1>
                    </div>
                    <!-- Right: Theme & User -->
                    <div class="flex items-center gap-4">
                        <!-- Dark Mode Toggle -->
                        <button
                            @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')"
                            class="text-gray-700 dark:text-gray-200 focus:outline-none transition-all duration-300"
                            :title="darkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
                            >
                            <template x-if="darkMode">
                                <i class="bi bi-sun-fill text-base md:text-sm"></i>
                            </template>
                            <template x-if="!darkMode">
                                <i class="bi bi-moon-fill text-base md:text-sm"></i>
                            </template>
                        </button>
                        <!-- User Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center justify-center focus:outline-none">
                            <i class="bi bi-person-circle text-xl md:text-lg me-2"></i>
                            <span class="hidden md:block">{{ Auth::user()->name }}</span>
                            <i class="bi bi-caret-down-fill text-xs ms-1 hidden md:block"></i>
                            </button>
                            <div
                                x-show="open"
                                @click.away="open = false"
                                x-transition
                                class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border rounded shadow-md dark:border-gray-700 z-50 transition-all duration-300"
                                >
                                <a href="{{ route('admin.profile') }}"
                                    class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                <i class="bi bi-person me-2"></i> Profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </nav>
                <!-- Page Content -->
                <main class="p-5 space-y-5 transition-all duration-300 ease-in-out">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 transition-all duration-300 ease-in-out">
                        <div class="mb-6">
                            <h2 class="text-2xl font-bold mb-1">Tambah Produk Baru</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Silakan lengkapi informasi produk di bawah ini.</p>
                        </div>

                        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                            @csrf

                            {{-- Gambar Produk --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gambar Produk</label>
                                <input type="file" name="image" accept="image/*"
                                    class="block w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring focus:ring-blue-300 focus:ring-opacity-50">
                                @error('image')
                                    <span class="text-sm text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Nama Produk --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Produk</label>
                                <input type="text" name="name" placeholder="Masukkan nama produk"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring focus:ring-blue-300 focus:ring-opacity-50"
                                    value="{{ old('name') }}">
                                @error('name')
                                    <span class="text-sm text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Deskripsi --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi</label>
                                <textarea id="description" name="description" rows="4" placeholder="Deskripsikan produk"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring focus:ring-blue-300 focus:ring-opacity-50">{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="text-sm text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Harga --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Harga</label>
                                <input type="number" name="price" placeholder="Contoh: 100000"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring focus:ring-blue-300 focus:ring-opacity-50"
                                    value="{{ old('price') }}">
                                @error('price')
                                    <span class="text-sm text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Stok --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Stok</label>
                                <input type="number" name="stock" placeholder="Jumlah stok tersedia"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring focus:ring-blue-300 focus:ring-opacity-50"
                                    value="{{ old('stock') }}">
                                @error('stock')
                                    <span class="text-sm text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                             {{-- Link Shopee Produk --}}
                             <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Link Produk</label>
                                <input type="text" name="link" placeholder="Masukkan link produk"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring focus:ring-blue-300 focus:ring-opacity-50"
                                    value="{{ old('link') }}">
                                @error('link')
                                    <span class="text-sm text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Tombol Aksi --}}
                            <div class="flex justify-between items-center pt-4 border-t dark:border-gray-700">
                                <a href="{{ route('produk.index') }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md text-sm transition-all duration-300">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit"
                                        class="inline-flex items-center gap-2 px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-md text-sm font-semibold transition-all duration-300">
                                    <i class="bi bi-save"></i> Simpan Produk
                                </button>
                            </div>
                        </form>
                    </div>
                </main>

            </div>
        </div>

        <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
        <script>
            CKEDITOR.replace( 'description' );
        </script>

    </body>
</html>