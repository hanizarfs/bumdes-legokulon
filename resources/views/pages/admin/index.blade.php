<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Dashboard | BUMDES Legokulon</title>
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
                        <h1 class="text-xl font-bold">Dashboard</h1>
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
            <!-- Welcome -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold">Selamat Datang, {{ Auth::user()->name }}!</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Berikut ringkasan sistem hari ini.</p>
                </div>

                <!-- Cards Summary -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-blue-100 dark:bg-blue-800 text-blue-900 dark:text-white p-4 rounded-lg shadow">
                        <h3 class="text-sm font-semibold">Total Produk</h3>
                        <p class="text-2xl font-bold mt-2">{{ $totalProduk }}</p>
                    </div>
                    <div class="bg-yellow-100 dark:bg-yellow-800 text-yellow-900 dark:text-white p-4 rounded-lg shadow">
                        <h3 class="text-sm font-semibold">Stok Habis</h3>
                        <p class="text-2xl font-bold mt-2">{{ $stokHabis }}</p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-800 text-green-900 dark:text-white p-4 rounded-lg shadow">
                        <h3 class="text-sm font-semibold">Total Transaksi</h3>
                        <p class="text-2xl font-bold mt-2">{{ $totalTransaksi ?? 0 }}</p>
                    </div>
                    <div class="bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white p-4 rounded-lg shadow">
                        <h3 class="text-sm font-semibold">Login Terakhir</h3>
                        <p class="text-base mt-2">{{ now()->format('d M Y, H:i') }} WIB</p>
                    </div>
                </div>

                <!-- Quick Access -->
                <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="{{ route('produk.index') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white py-2 px-4 rounded text-center shadow transition-all">
                        Kelola Produk
                    </a>
                    <a href="{{ route('produk.create') }}" class="bg-green-600 hover:bg-green-500 text-white py-2 px-4 rounded text-center shadow transition-all">
                        Tambah Produk
                    </a>
                    <a href="#" class="bg-yellow-500 hover:bg-yellow-400 text-white py-2 px-4 rounded text-center shadow transition-all">
                        Laporan
                    </a>
                    <a href="{{ route('admin.profile') }}" class="bg-gray-700 hover:bg-gray-600 text-white py-2 px-4 rounded text-center shadow transition-all">
                        Profil Admin
                    </a>
                </div>
            </div>

            <!-- Welcome -->
            <div class="">
               <!-- Produk Terbaru -->
<div class="">
    <h3 class="text-lg font-semibold mb-4">Produk Terbaru</h3>

    @if($produkTerbaru->isEmpty())
        <p class="text-gray-500 italic">Belum ada produk baru.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($produkTerbaru as $produk)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition-all duration-300 overflow-hidden p-4">
                    <img src="{{ asset('/storage/products/' . $produk->image) }}"
                         alt="{{ $produk->name }}"
                         class="w-full h-48 object-cover rounded-lg mb-3">

                    <div class="space-y-2">
                        <h4 class="text-lg font-bold text-gray-800 dark:text-gray-100 truncate">
                            {{ $produk->name }}
                        </h4>

                        <p class="text-green-600 dark:text-green-400 font-semibold text-sm">
                            Rp {{ number_format($produk->price, 0, ',', '.') }}
                        </p>

                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Stok: {{ $produk->stock }}
                        </p>

                        <div class="mt-3">
                            <a href="{{ route('produk.show', $produk->id) }}"
                               class="flex justify-center items-center px-3 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm rounded-md transition w-full">
                                <i class="bi bi-eye me-1"></i> Lihat Produk
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
            </div>
        </main>
            </div>
        </div>
        <!-- SweetAlert Notif -->
        <script>
            @if(session('success'))
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
            @elseif(session('error'))
            Swal.fire({
                icon: "error",
                title: "GAGAL",
                text: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 2000
            });
            @endif
        </script>
    </body>
</html>