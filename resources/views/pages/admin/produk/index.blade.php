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

        <style>
            /* Simple-DataTables dark mode support */
            html.dark .datatable-wrapper {
                color: #e5e7eb !important;
                background-color: #1f2937 !important;
            }

            html.dark .datatable-top,
            html.dark .datatable-bottom {
                background-color: #1f2937 !important;
            }

            html.dark .datatable-table th {
                background-color: #374151 !important;                color: #e5e7eb !important;
            }

            html.dark .datatable-table td {
                background-color: #1f2937 !important;
                color: #e5e7eb !important;
            }

            html.dark .datatable-pagination .active a {
                background-color: #4b5563 !important;
                color: white !important;
            }

            html.dark .datatable-input {
                background-color: #374151 !important;
                color: white !important;
                border-color: #4b5563 !important;
            }
            .datatable-input {
                background-color: #F3F3F3 !important;
            }

            .datatable-selector {
                background-color: #D9D9D9 !important;
            }
            html.dark .datatable-selector {
                background-color: #374151 !important;
                color: white !important;
                border-color: #4b5563 !important;
            }

            html.dark .datatable-active button, .datatable-pagination .datatable-active button:focus, .datatable-pagination .datatable-active button:hover {
            background-color: #374151 !important;
                color: white !important;
                border-color: #4b5563 !important;
            }
            </style>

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
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 transition-all duration-300 ease-in-out">

                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold">Daftar Produk</h2>
                            <a href="{{ route('produk.create') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-md text-sm transition-all duration-300">
                             <i class="bi bi-plus-circle-fill"></i> Tambah Produk
                         </a>

                        </div>

                        <div class="overflow-auto table-responsive">
                            <table id="produkTable" class="w-full table-auto text-sm border dark:border-gray-700 text-gray-800 dark:text-gray-200">
                                <thead class="bg-gray-100 dark:bg-gray-700">
                                    <tr>
                                        <th class="p-3 text-left">No.</th>
                                        <th class="p-3 text-left">Gambar</th>
                                        <th class="p-3 text-left">Produk</th>
                                        <th class="p-3 text-left">Harga</th>
                                        <th class="p-3 text-left">Stok</th>
                                        <th class="p-3 text-left">Link</th>
                                        <th class="p-3 text-left">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($products as $product)
                                        <tr class="border-t dark:border-gray-700 items-center">
                                            <td class="p-3">{{ $loop->iteration }}</td>
                                            <td class="p-3">
                                                <img src="{{ asset('/storage/products/'.$product->image) }}" class="rounded w-20">
                                            </td>
                                            <td class="p-3">{{ $product->name }}</td>
                                            <td class="p-3">{{ "Rp " . number_format($product->price, 2, ',', '.') }}</td>
                                            <td class="p-3">{{ $product->stock }}</td>
                                            <td class="p-3">
                                                <a href="{{ $product->link }}" target="_blank" class="text-blue-500 hover:underline">
                                                    Kunjungi Toko &rarr;
                                                </a>
                                            </td>
                                            <td class="p-3 flex flex-wrap gap-1">
                                                <a href="{{ route('produk.show', $product->id) }}"
                                                   class="inline-flex items-center gap-1 px-3 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md transition-all duration-300">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </a>
                                                <a href="{{ route('produk.edit', $product->id) }}"
                                                   class="inline-flex items-center gap-1 px-3 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-md transition-all duration-300">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>
                                                <form class="form-delete inline-block" data-name="{{ $product->name }}" action="{{ route('produk.destroy', $product->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 bg-red-600 hover:bg-red-500 text-white rounded-md transition-all duration-300">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-red-500 py-4">Belum ada data produk.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                        </div>

                        <div class="mt-4">
                            {{ $products->links() }}
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <!-- SweetAlert Notif -->
        <script>
                        document.addEventListener("DOMContentLoaded", function () {
        const deleteForms = document.querySelectorAll(".form-delete");

        deleteForms.forEach(form => {
            form.addEventListener("submit", function (e) {
                e.preventDefault(); // Hentikan submit default

                const productName = form.getAttribute("data-name");

                Swal.fire({
                    title: `Hapus produk "${productName}"?`,
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Ya, Hapus",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // Lanjutkan submit jika dikonfirmasi
                    }
                });
            });
        });
    });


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

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const dataTable = new simpleDatatables.DataTable("#produkTable", {
            perPage: 5,
        });
    });
</script>

    </body>
</html>