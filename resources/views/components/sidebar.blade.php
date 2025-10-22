<!-- Overlay -->
<div x-show="sidebarOpen"
@click="sidebarOpen = false"
x-transition.opacity
class="fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden"
style="backdrop-filter: blur(2px);">
</div>

<!-- Sidebar -->
<aside
class="fixed inset-y-0 left-0 w-64 bg-white dark:bg-gray-900 border-r dark:border-gray-700 px-5 py-4 z-40 transform lg:static lg:translate-x-0
    transition-all duration-300 ease-in-out transition-transform"
:class="{ '-translate-x-full': !sidebarOpen, 'translate-x-0': sidebarOpen }"
>
<!-- Mobile Header -->
<div class="flex justify-between items-center lg:hidden mb-4">
<img src="/Logo Bumdes.webp" alt="Logo" class="h-8" />
<span class="text-base font-bold dark:text-white">BUMDES Legokulon</span>
<button @click="sidebarOpen = false" class="dark:text-white text-xl">
 <i class="bi bi-x-lg"></i>
</button>
</div>

<!-- Logo Desktop -->
<a href="{{ url('/')}}" class="hidden lg:flex items-center mb-6">
<img src="/Logo Bumdes.webp" alt="Logo" class="h-8 mr-3" />
<span class="text-base font-bold dark:text-white">BUMDES Legokulon</span>
</a>

<!-- Nav Menu -->
<nav class="flex-1 space-y-2">
<a href="{{ url('admin/dashboard') }}"
  class="flex items-center px-4 py-2 rounded-lg transition-all duration-300
         {{ request()->is('admin/dashboard') ? 'bg-gray-200 dark:bg-gray-700 font-semibold' : 'hover:bg-gray-200 dark:hover:bg-gray-700' }}">
 <i class="bi bi-house-door mr-3"></i>
 <span>Dashboard</span>
</a>

<a href="{{ url('admin/produk') }}"
  class="flex items-center px-4 py-2 rounded-lg transition-all duration-300
         {{ request()->is('admin/produk*') ? 'bg-gray-200 dark:bg-gray-700 font-semibold' : 'hover:bg-gray-200 dark:hover:bg-gray-700' }}">
 <i class="bi bi-box mr-3"></i>
 <span>Produk</span>
</a>

<a href="{{ url('admin/artikel') }}"
  class="flex items-center px-4 py-2 rounded-lg transition-all duration-300
         {{ request()->is('admin/artikel*') ? 'bg-gray-200 dark:bg-gray-700 font-semibold' : 'hover:bg-gray-200 dark:hover:bg-gray-700' }}">
<i class="bi bi-journal-text mr-3"></i>
 <span>Artikel</span>
</a>



</nav>
</aside>