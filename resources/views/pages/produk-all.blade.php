<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Bumdes Legokulon</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            primary: '#2563eb',
            dark: '#1f2937',
          }
        }
      }
    }
  </script>

<style>
    html {
        scroll-behavior: smooth;
    }
</style>

  <!-- Alpine.js -->
  <script src="//unpkg.com/alpinejs" defer></script>
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <!-- Navbar -->
    <header class="bg-white dark:bg-gray-900 shadow sticky top-0 z-50" x-data="{ openMenu: false, darkMode: localStorage.getItem('theme') === 'dark', userDropdown: false }"
    x-init="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')"
    x-effect="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')">
  <div class="container mx-auto flex justify-between items-center px-4 py-4 md:max-w-6xl">

    <!-- Logo -->
    <a href="/" class="flex items-center gap-2 text-lg font-bold hover:opacity-90 transition">
      <img src="/Logo Bumdes.webp" alt="Logo" class="h-9 w-9">
      Bumdes Legokulon
    </a>

    <!-- Menu (Desktop) -->
    <nav class="hidden md:flex space-x-8 text-sm font-medium text-gray-700 dark:text-gray-300">
      <a href="{{ url('/')}}" class="hover:text-primary transition">Home</a>
      <a href="#tentang" class="hover:text-primary transition">Tentang</a>
      <a href="{{ url('/produk')}}" class="hover:text-primary transition">Produk</a>
      <a href="#kontak" class="hover:text-primary transition">Kontak</a>
    </nav>

    <!-- Right -->
    <div class="flex items-center gap-4">
      <!-- Dark Mode Toggle -->
      <button
        @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')"
        class="text-gray-600 dark:text-gray-300 hover:text-primary transition"
        :title="darkMode ? 'Mode Terang' : 'Mode Gelap'">
        <template x-if="darkMode">
          <i class="bi bi-sun-fill text-lg"></i>
        </template>
        <template x-if="!darkMode">
          <i class="bi bi-moon-fill text-lg"></i>
        </template>
      </button>

      <!-- User / Login -->
      @auth
      <!-- Dropdown -->
      <div class="relative" x-data="{ dropdownOpen: false }">
        <button @click="dropdownOpen = !dropdownOpen" class="flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-gray-200 hover:text-primary">
          <i class="bi bi-person-circle text-xl"></i>
          <span class="hidden md:inline">{{ Auth::user()->name }}</span>
          <i class="bi bi-chevron-down text-xs hidden md:inline"></i>
        </button>

        <!-- Dropdown menu -->
<div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-transition
class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border dark:border-gray-700 rounded shadow-lg z-50">

<!-- Link to Dashboard -->
<a href="{{ route('admin.dashboard') }}"
  class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
  <i class="bi bi-speedometer2 me-2"></i> Dashboard
</a>

<!-- Link to Profile -->
<a href="{{ route('admin.profile') }}"
  class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
  <i class="bi bi-person me-2"></i> Profil
</a>

<!-- Logout -->
<form method="POST" action="{{ route('logout') }}">
  @csrf
  <button type="submit"
    class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
    <i class="bi bi-box-arrow-right me-2"></i> Logout
  </button>
</form>
</div>

      </div>
      @else
      <a href="/auth/login"
        class="px-4 py-2 text-sm text-white bg-primary rounded-md hover:bg-blue-600 transition">
        Masuk
      </a>
      @endauth
    </div>

    <!-- Mobile Hamburger -->
    <button @click="openMenu = !openMenu" class="md:hidden text-gray-700 dark:text-gray-200 text-xl">
      <i class="bi bi-list"></i>
    </button>
  </div>

  <!-- Mobile Menu -->
  <div x-show="openMenu" class="md:hidden bg-white dark:bg-gray-800 border-t dark:border-gray-700">
    <div class="px-4 py-4 space-y-2 text-sm">
      <a href="#tentang" class="block hover:text-primary">Tentang</a>
      <a href="#produk" class="block hover:text-primary">Produk</a>
      <a href="#kontak" class="block hover:text-primary">Kontak</a>

      @auth
        <a href="{{ route('admin.profile') }}" class="block hover:text-primary mt-2">Profil</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="block w-full text-left hover:text-primary">Logout</button>
        </form>
      @else
        <a href="/auth/login" class="block hover:text-primary mt-2">Masuk</a>
      @endauth
    </div>
  </div>
</header>

<section class="py-20 px-6">
    <div class="max-w-6xl mx-auto mb-10 text-center">
      <h2 class="text-4xl font-extrabold tracking-tight text-gray-900 dark:text-white">Semua Produk</h2>
      <p class="text-gray-600 dark:text-gray-400 mt-3 text-sm">
        Lihat berbagai produk lokal unggulan dari Bumdes Legokulon.
      </p>
    </div>

    <!-- Search Bar -->
    <div class="relative max-w-md mx-auto mb-12">
      <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500 text-sm"></i>
      <input
        type="text"
        id="searchInput"
        onkeyup="filterProducts()"
        placeholder="Cari produk berdasarkan nama..."
        class="w-full pl-10 pr-4 py-2 rounded-md bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 text-sm text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-primary transition"
      />
    </div>

    <!-- Produk Grid -->
    <div id="productGrid" class="grid sm:grid-cols-2 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
      @forelse($products as $product)
        <div class="product-card bg-white dark:bg-gray-800 rounded-xl shadow-sm hover:shadow-lg hover:ring-1 hover:ring-primary transition-all duration-300">
          <img src="{{ asset('/storage/products/' . $product->image) }}"
               alt="{{ $product->name }}"
               class="h-48 w-full object-cover rounded-t-xl">
          <div class="p-4 space-y-2">
            <h3 class="product-name text-base font-semibold text-gray-900 dark:text-white">
              {{ $product->name }}
            </h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">
              Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>
            <a href="{{ $product->link }}" target="_blank"
               class="inline-block mt-2' text-sm text-white bg-primary px-4 py-1.5 rounded hover:bg-blue-600 transition w-full text-center">
              Lihat Detail &rarr;
            </a>
          </div>
        </div>
      @empty
        <div class="col-span-3 text-center text-gray-500 dark:text-gray-400">
          Belum ada produk tersedia.
        </div>
      @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12 text-center">
      {{ $products->links() }}
    </div>
  </section>

  <script>
    function filterProducts() {
      const input = document.getElementById("searchInput");
      const filter = input.value.toLowerCase();
      const cards = document.querySelectorAll(".product-card");

      cards.forEach(card => {
        const name = card.querySelector(".product-name").textContent.toLowerCase();
        card.style.display = name.includes(filter) ? "" : "none";
      });
    }
  </script>

<!-- Footer -->
<footer class="bg-white dark:bg-gray-900 text-center text-sm text-gray-500 dark:text-gray-400 py-6">
    &copy; {{ date('Y') }} Bumdes Legokulon. Semua hak dilindungi.
  </footer>

  </body>
  </html>
