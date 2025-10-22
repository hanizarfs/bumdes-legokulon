<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Artikel | BUMDES Legokulon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };
    </script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body
    x-data="{ sidebarOpen: false, darkMode: localStorage.getItem('theme') === 'dark' }"
    x-init="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')"
    x-effect="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')"
    class="transition-all duration-300 ease-in-out bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200"
>
<div class="flex h-screen overflow-hidden relative">
    <x-sidebar />
    <div class="flex-1 flex flex-col overflow-y-auto">
        <nav class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 shadow-sm px-5 py-4 flex justify-between items-center sticky top-0 z-20">
            <div class="flex gap-2 items-center">
                <button @click="sidebarOpen = true" class="lg:hidden text-gray-700 dark:text-gray-200">
                    <i class="bi bi-list text-xl"></i>
                </button>
                <h1 class="text-xl font-bold">Detail Artikel</h1>
            </div>
            <div class="flex items-center gap-4">
                <button @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')" class="text-gray-700 dark:text-gray-200">
                    <template x-if="darkMode"><i class="bi bi-sun-fill"></i></template>
                    <template x-if="!darkMode"><i class="bi bi-moon-fill"></i></template>
                </button>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center">
                        <i class="bi bi-person-circle text-xl me-2"></i>
                        <span class="hidden md:block">{{ Auth::user()->name }}</span>
                        <i class="bi bi-caret-down-fill text-xs ms-1 hidden md:block"></i>
                    </button>
                    <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border dark:border-gray-700 rounded shadow-md z-50">
                        <a href="{{ route('admin.profile') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <i class="bi bi-person me-2"></i> Profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <main class="p-5 space-y-5">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <div class="mb-6 flex justify-between items-center">
                    <h2 class="text-2xl font-bold">Informasi Artikel</h2>
                    <a href="{{ route('artikel.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md text-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Gambar Artikel -->
                    <div class="flex justify-center">
                        @if ($artikel->gambar)
                            <img src="{{ asset('/storage/articles/' . $artikel->gambar) }}"
                                 alt="{{ $artikel->judul }}"
                                 class="w-full h-[70vh] object-cover rounded shadow">
                        @else
                            <div class="text-gray-500 italic">Tidak ada gambar</div>
                        @endif
                    </div>

                    <!-- Detail Artikel -->
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-lg font-semibold">Judul Artikel</h3>
                            <p>{{ $artikel->judul }}</p>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold">Slug</h3>
                            <p>{{ $artikel->slug }}</p>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold">Tanggal Posting</h3>
                            <p>{{ $artikel->created_at->translatedFormat('d F Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <section class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold mb-4">Konten Artikel</h2>
                <div class="prose max-w-none dark:prose-invert [&_img]:rounded [&_img]:shadow"
                     style="word-wrap: break-word;">
                    {!! $artikel->konten !!}
                </div>
            </section>
        </main>
    </div>
</div>
</body>
</html>
