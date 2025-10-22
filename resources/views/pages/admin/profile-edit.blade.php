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
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 max-w-2xl mx-auto">
                <h2 class="text-2xl font-bold mb-4">Edit Profil</h2>

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-medium mb-1">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}"
                            class="w-full px-4 py-2 border rounded dark:bg-gray-900 dark:text-white dark:border-gray-700">
                        @error('name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}"
                            class="w-full px-4 py-2 border rounded dark:bg-gray-900 dark:text-white dark:border-gray-700">
                        @error('email') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium mb-1">Password Baru</label>
                        <input type="password" name="password" id="password"
                            class="w-full px-4 py-2 border rounded dark:bg-gray-900 dark:text-white dark:border-gray-700">
                        @error('password') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="w-full px-4 py-2 border rounded dark:bg-gray-900 dark:text-white dark:border-gray-700">
                    </div>

                    <div class="flex justify-between mt-4">
                        <a href="{{ route('admin.profile') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md text-sm">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-md text-sm font-semibold">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>
