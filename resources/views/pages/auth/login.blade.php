<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk | Bumdes</title>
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

<body x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }"
      x-init="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')"
      x-effect="darkMode ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')"
      class="min-h-screen bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 transition-colors duration-300">

    <div class="flex h-screen">

        <!-- Gambar Samping -->
        <div class="hidden lg:flex w-2/3 bg-cover bg-center relative"
             {{-- style="background-image: url('https://images.unsplash.com/photo-1616763355603-9755a640a287?auto=format&fit=crop&w=1470&q=80');"> --}}
             style="background-image: url('https://upload.wikimedia.org/wikipedia/commons/0/03/Kartonyono_Tugu_Kota_Ngawi.jpg');">
            <div class="absolute inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center px-12">
                <div>
                    <h2 class="text-4xl font-bold text-white">Bumdes Lego Kulon</h2>
                    <p class="mt-4 max-w-lg text-gray-300 text-lg">
                        Masuk ke sistem pelayanan masyarakat yang modern dan mudah diakses.
                    </p>
                </div>
            </div>
        </div>

        <!-- Form Login -->
        <div class="w-full lg:w-1/3 bg-white dark:bg-gray-900 flex items-center justify-center p-8">
            <div class="w-full max-w-md">

                <div class="text-center mb-6">
                    <img class="mx-auto h-28" src="/Logo Bumdes.webp" alt="Logo">
                    <h2 class="mt-4 text-2xl font-bold text-gray-700 dark:text-gray-100">Selamat Datang Kembali</h2>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Silakan masuk untuk melanjutkan</p>
                </div>

                {{-- SweetAlert Notifikasi --}}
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

                @if($errors->any())
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: '{{ $errors->first() }}',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    </script>
                @endif

                <!-- Form -->
                <form action="{{ url('auth/login') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm mb-1">Email</label>
                        <input type="email" name="email" id="email"
                               class="w-full px-4 py-2 rounded-lg border dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 focus:ring focus:ring-blue-400 focus:outline-none"
                               placeholder="nama@email.com" required>
                    </div>

                    <!-- Password -->
                    <div class="relative">
                        <label for="password" class="block text-sm mb-1">Kata Sandi</label>
                        <input type="password" name="password" id="password"
                               class="w-full px-4 py-2 pr-10 rounded-lg border dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 focus:ring focus:ring-blue-400 focus:outline-none"
                               placeholder="Masukkan kata sandi" required>
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-[32px] text-gray-600 dark:text-gray-300">
                            <i id="togglePasswordIcon" class="bi bi-eye-slash"></i>
                        </button>
                        <div class="text-right mt-1">
                            <a href="#" class="text-sm text-blue-500 hover:underline">Lupa kata sandi?</a>
                        </div>
                    </div>

                    <!-- Tombol Login -->
                    <div>
                        <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-500 text-white py-2 rounded-lg transition-all duration-300">
                            Masuk
                        </button>
                    </div>
                </form>

                <p class="mt-6 text-sm text-center text-gray-500">
                    Kembali ke
                    <a href="{{ url('/') }}" class="text-blue-500 hover:underline">Home</a>.
                </p>

                {{-- Tambahan link daftar jika dibutuhkan nanti --}}
                <!--
                <p class="mt-6 text-sm text-center text-gray-500">
                    Belum punya akun?
                    <a href="#" class="text-blue-500 hover:underline">Daftar di sini</a>.
                </p>
                -->

            </div>
        </div>
    </div>

    <!-- Toggle Password Script -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            }
        }
    </script>
</body>
</html>
