<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dosen - Hadiriin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F8FF] text-[#243B53] min-h-screen">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-[#E5F0FF] border-r border-[#D5E5FA] p-6 hidden md:block">
            <h1 class="text-2xl font-bold text-[#4A90E2] mb-10">
                Hadiriin.
            </h1>

            <p class="text-xs text-[#718096] mb-5">MENU UTAMA</p>

            <nav class="space-y-4">
                <a href="{{ route('admin.dashboard') }}"
                   class="block text-[#52677D] hover:text-[#2875C7]">
                    Dashboard
                </a>

                <a href="{{ route('admin.dosen.index') }}"
                   class="block text-[#2875C7] font-semibold bg-[#D1E5FF] p-3 rounded-lg">
                    Data Dosen
                </a>

                <a href="{{ route('admin.mahasiswa.index') }}"
                   class="block text-[#52677D] hover:text-[#2875C7]">
                    Data Mahasiswa
                </a>

                <a href="{{ route('admin.kelas.index') }}"
                   class="block text-[#52677D] hover:text-[#2875C7]">
                    Data Kelas
                </a>
            </nav>
        </aside>

        <!-- Konten Utama -->
        <main class="flex-1 p-6 md:p-10">

            <div class="max-w-3xl mx-auto">

                <a href="{{ route('admin.dosen.index') }}"
                   class="text-[#347BCB] hover:text-[#1D5FA8] text-sm font-medium">
                    ← Kembali ke Data Dosen
                </a>

                <h2 class="text-3xl font-bold mt-5 mb-2 text-[#243B53]">
                    Tambah Dosen
                </h2>

                <p class="text-[#718096] mb-8">
                    Masukkan informasi akun dosen baru.
                </p>

                @if ($errors->any())
                    <div class="bg-[#FFF0F0] border border-[#F5BABA] text-[#C53030] p-4 rounded-xl mb-6">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.dosen.store') }}"
                      method="POST"
                      class="bg-white border border-[#E1EAF5] rounded-2xl p-6 md:p-8 space-y-5 shadow-sm">

                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-sm font-semibold text-[#52677D] mb-2">
                            Nama Lengkap Dosen
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               placeholder="Masukkan nama dosen"
                               class="w-full bg-[#F8FBFF] border border-[#D5E5FA] rounded-xl px-4 py-3 text-[#243B53] placeholder-[#9AAFC4] focus:outline-none focus:ring-2 focus:ring-[#A9D0FF] focus:border-[#4A90E2] transition">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-semibold text-[#52677D] mb-2">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               placeholder="contoh@email.com"
                               class="w-full bg-[#F8FBFF] border border-[#D5E5FA] rounded-xl px-4 py-3 text-[#243B53] placeholder-[#9AAFC4] focus:outline-none focus:ring-2 focus:ring-[#A9D0FF] focus:border-[#4A90E2] transition">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-semibold text-[#52677D] mb-2">
                            Password
                        </label>

                        <input type="password"
                               name="password"
                               required
                               placeholder="Minimal 8 karakter"
                               class="w-full bg-[#F8FBFF] border border-[#D5E5FA] rounded-xl px-4 py-3 text-[#243B53] placeholder-[#9AAFC4] focus:outline-none focus:ring-2 focus:ring-[#A9D0FF] focus:border-[#4A90E2] transition">
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <label class="block text-sm font-semibold text-[#52677D] mb-2">
                            Konfirmasi Password
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               required
                               placeholder="Ulangi password"
                               class="w-full bg-[#F8FBFF] border border-[#D5E5FA] rounded-xl px-4 py-3 text-[#243B53] placeholder-[#9AAFC4] focus:outline-none focus:ring-2 focus:ring-[#A9D0FF] focus:border-[#4A90E2] transition">
                    </div>

                    <!-- Tombol -->
                    <div class="flex flex-wrap gap-3 pt-4">

                        <a href="{{ route('admin.dosen.index') }}"
                           class="px-5 py-3 rounded-xl bg-[#E5EDF7] hover:bg-[#D5E2F1] text-[#52677D] font-semibold transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-5 py-3 rounded-xl bg-[#4A90E2] hover:bg-[#347BCB] text-white font-semibold shadow-sm transition">
                            Simpan Dosen
                        </button>

                    </div>

                </form>

            </div>

        </main>
    </div>

</body>
</html>