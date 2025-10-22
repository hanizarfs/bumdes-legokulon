<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya | BUMDES Legokulon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
   <!-- SweetAlert2 -->
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body x-data="{ sidebarOpen: false, darkMode: localStorage.getItem('theme') === 'dark' }"
      x-init="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')"
      x-effect="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')"
      class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 transition-all duration-300">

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
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center gap-6">
            <div class="w-24 h-24 rounded-full bg-gray-300 dark:bg-gray-700 flex items-center justify-center text-3xl text-white font-bold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-2xl font-bold">{{ Auth::user()->name }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <div class="mt-6 border-t dark:border-gray-700 pt-4">
            <h3 class="text-lg font-semibold mb-2">Informasi Tambahan</h3>
            <ul class="text-sm space-y-1">
                <li>
                    <span class="font-medium">Tanggal Bergabung:</span>
                    {{ Auth::user()->created_at ? Auth::user()->created_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                </li>
                <li>
                    <span class="font-medium">Terakhir Diperbarui:</span>
                    {{ Auth::user()->updated_at ? Auth::user()->updated_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                </li>
            </ul>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-6 flex flex-col md:flex-row justify-end gap-2">
            <a href="{{ route('admin.profile.edit') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-md text-sm transition">
                <i class="bi bi-pencil-square"></i> Edit Profil
            </a>

            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md text-sm transition">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</main>

    </div>
</div>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

</body>
</html>
