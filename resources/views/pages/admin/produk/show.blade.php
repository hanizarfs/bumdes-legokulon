<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Produk | BUMDES Legokulon</title>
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
        <!-- Simple-DataTables (Tailwind-compatible) -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" />
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" defer></script>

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
                        <h1 class="text-xl font-bold">Produk</h1>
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

    <!-- Informasi Produk -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 transition-all duration-300 ease-in-out">
        <div class="mb-6 flex justify-between items-center">
            <h2 class="text-2xl font-bold">Informasi Produk</h2>
            <a href="{{ route('produk.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md text-sm transition-all">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Gambar Produk -->
            <div class="flex justify-center">
                <img src="{{ asset('/storage/products/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="w-full rounded shadow h-[70vh] object-cover">
            </div>

            <!-- Detail Produk -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-lg font-semibold">Nama Produk</h3>
                    <p>{{ $product->name }}</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold">Harga</h3>
                    <p class="text-green-600 font-bold">Rp {{ number_format($product->price, 2, ',', '.') }}</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold">Stok</h3>
                    <p>{{ $product->stock }}</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold">Link Produk</h3>
                    @if ($product->link)
                        <a href="{{ $product->link }}" target="_blank" class="text-blue-500 hover:underline">
                            Kunjungi Toko &rarr;
                        </a>
                    @else
                        <p class="text-gray-500 italic">Tidak tersedia</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Deskripsi Produk (Section Terpisah) -->
    <section class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 transition-all duration-300 ease-in-out">
        <h2 class="text-2xl font-bold mb-4">Deskripsi Produk</h2>
        <div class="space-y-4 text-gray-800 dark:text-gray-200
        [&_h1]:text-3xl [&_h1]:font-bold
        [&_h2]:text-2xl [&_h2]:font-semibold
        [&_h3]:text-xl [&_h3]:font-medium
        [&_p]:text-base [&_p]:leading-relaxed
        [&_a]:text-blue-600 [&_a:hover]:underline">
{!! $product->description !!}
</div>


    </section>

</main>
            </div>
        </div>
    </body>
</html>