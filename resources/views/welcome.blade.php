<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Home | Bumdes Legokulon</title>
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

<!-- Hero -->
<section class="bg-primary text-white py-20 px-6 text-center">
  <div class="max-w-3xl mx-auto">
    <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Dukung UMKM Desa, Belanja Langsung dari Bumdes</h1>
    <p class="text-lg md:text-xl mb-6">
      Temukan berbagai produk lokal unggulan dari Bumdes Legokulon. Belanja mudah, aman, dan berkualitas.
    </p>
    <a href="#produk" class="inline-block bg-white text-primary px-6 py-3 font-medium rounded hover:bg-gray-100 transition">
      Belanja Sekarang
    </a>
  </div>
</section>

<!-- Tentang -->
<section id="tentang" class="py-20 px-6 bg-gray-50 dark:bg-gray-800">
  <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
    <img src="https://dpmptsp.ngawikab.go.id/portal_web/uploads/crud/SIPUT_SITAR_PRODUK_UNGGULAN.jpg" alt="Produk UMKM" class="rounded-lg shadow-lg object-cover w-full h-80">
    <div>
      <h2 class="text-3xl font-bold mb-4">Tentang Kami</h2>
      <p class="text-gray-600 dark:text-gray-300 mb-4">
        BUMDes Legokulon hadir untuk mendukung perekonomian desa dengan memasarkan produk-produk unggulan lokal. Kami menjembatani pelaku UMKM desa dengan konsumen secara langsung melalui platform digital.
      </p>
      <ul class="space-y-2 text-sm text-gray-700 dark:text-gray-400">
        <li><i class="bi bi-check-circle text-green-500 me-2"></i> Produk lokal berkualitas</li>
        <li><i class="bi bi-check-circle text-green-500 me-2"></i> Pengiriman cepat dan aman</li>
        <li><i class="bi bi-check-circle text-green-500 me-2"></i> Dukung ekonomi desa berkelanjutan</li>
      </ul>
    </div>
  </div>
</section>

<!-- Produk -->
<section id="produk" class="py-20 px-6">
    <div class="max-w-6xl mx-auto text-center mb-10">
      <h2 class="text-3xl font-bold">Produk Unggulan</h2>
      <p class="text-gray-600 dark:text-gray-400 mt-2">
        Jelajahi berbagai pilihan produk lokal yang siap dikirim ke rumah Anda.
      </p>
    </div>

    <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
      @forelse($products as $product)
          <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow hover:shadow-md transition">
              <img src="{{ asset('/storage/products/' . $product->image) }}"
                   alt="{{ $product->name }}"
                   class="h-48 w-full object-cover rounded mb-4">

              <h3 class="text-lg font-semibold mb-1">{{ $product->name }}</h3>
              <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                  Rp {{ number_format($product->price, 0, ',', '.') }}
              </p>
              <a href="{{ $product->link }}" target="_blank" class="text-blue-500 hover:underline text-sm">
                  Lihat Detail &rarr;
              </a>
          </div>
      @empty
          <div class="col-span-3 text-center text-gray-500 dark:text-gray-400">
              Belum ada produk yang tersedia.
          </div>
      @endforelse
    </div>

    <!-- Tombol Lihat Semua -->
    <div class="mt-10 text-center">
      <a href="{{ route('produk.all') }}"
         class="inline-block px-6 py-3 bg-primary text-white rounded-md hover:bg-blue-600 transition-all text-sm font-medium">
          Lihat Semua Produk
          <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>
  </section>

<!-- Kontak -->
<section id="kontak" class="py-20 px-6 bg-gray-50 dark:bg-gray-800">
  <div class="max-w-3xl mx-auto text-center">
    <h2 class="text-3xl font-bold mb-4">Hubungi Kami</h2>
    <p class="text-gray-600 dark:text-gray-400 mb-6">Untuk pemesanan grosir atau kerja sama, silakan hubungi kami:</p>
    <div class="text-sm text-gray-700 dark:text-gray-300 space-y-2">
      <p><i class="bi bi-geo-alt-fill me-2"></i> Kantor BUMDes Legokulon, Kabupaten Sukma, Indonesia</p>
      <p><i class="bi bi-telephone-fill me-2"></i> 0812-3456-7890</p>
      <p><i class="bi bi-envelope-fill me-2"></i> bumdes@legokulon.id</p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-white dark:bg-gray-900 text-center text-sm text-gray-500 dark:text-gray-400 py-6">
  &copy; {{ date('Y') }} Bumdes Legokulon. Semua hak dilindungi.
</footer>

</body>
</html>
