<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Artikel | Bumdes Legokulon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <!-- Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body x-data="{ sidebarOpen: false, darkMode: localStorage.getItem('theme') === 'dark' }"
    x-init="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')"
    x-effect="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')"
    class="transition-all duration-300 ease-in-out bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <div class="flex h-screen overflow-hidden relative">
        <!-- Sidebar -->
        <x-sidebar />

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <!-- Navbar -->
            <nav class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 shadow-sm px-5 py-4 flex justify-between items-center sticky top-0 z-20">
                <div class="flex gap-2 justify-center items-center">
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-700 dark:text-gray-200">
                        <i class="bi bi-list text-xl"></i>
                    </button>
                    <h1 class="text-xl font-bold">Edit Artikel</h1>
                </div>
                <div class="flex items-center gap-4">
                    <button @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')"
                        class="text-gray-700 dark:text-gray-200 transition-all duration-300">
                        <template x-if="darkMode"><i class="bi bi-sun-fill"></i></template>
                        <template x-if="!darkMode"><i class="bi bi-moon-fill"></i></template>
                    </button>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="p-5 space-y-5">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold mb-1">Edit Data Artikel</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Perbarui informasi artikel berikut sesuai kebutuhan.</p>
                    </div>

                    <form action="{{ route('artikel.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        @method('PUT')

                        {{-- Gambar Artikel --}}
                        <div>
                            <label class="block text-sm font-medium mb-1">Gambar Artikel</label>
                            <input type="file" name="gambar" accept="image/*"
                                class="block w-full px-4 py-2 border rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                            @if ($article->gambar)
                            <p class="text-xs mt-2">Gambar saat ini:</p>
                            <img src="{{ asset('/storage/' . $article->gambar) }}" class="w-24 rounded mt-1">
                            @endif
                            @error('gambar')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Nama Artikel --}}
                        <div>
                            <label class="block text-sm font-medium mb-1">Judul Artikel</label>
                            <input type="text" name="judul" value="{{ old('judul', $article->judul) }}"
                                class="w-full px-4 py-2 border rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                            @error('judul')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Konten --}}
                        <div>
                            <label class="block text-sm font-medium mb-1">Isi Artikel</label>
                            <textarea id="konten" name="konten" rows="4"
                                class="w-full px-4 py-2 border rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100">{{ old('konten', $article->konten) }}</textarea>
                            @error('konten')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex justify-between pt-4 border-t dark:border-gray-700">
                            <a href="{{ route('artikel.index') }}"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md text-sm">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-md text-sm font-semibold">
                                <i class="bi bi-save"></i> Update Artikel
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description');
    </script>

</body>

</html>