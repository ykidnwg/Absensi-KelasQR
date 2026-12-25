<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Hadiriin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F8FF] text-[#243B53] min-h-screen">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="fixed left-0 top-0 w-64 min-h-screen bg-[#E5F0FF] border-r border-[#D5E5FA] p-6 hidden md:block">
            <h1 class="text-2xl font-bold text-[#4A90E2] mb-16">
                Hadiriin.
            </h1>

            <p class="text-xs text-[#718096] mb-5">MENU UTAMA</p>

            <nav class="space-y-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="block p-3 text-[#52677D] hover:text-[#2875C7] rounded-lg">
                    Dashboard
                </a>

                <a href="{{ route('admin.dosen.index') }}"
                   class="block p-3 text-[#52677D] hover:text-[#2875C7] rounded-lg">
                    Data Dosen
                </a>

                <a href="{{ route('admin.mahasiswa.index') }}"
                   class="block p-3 bg-[#D1E5FF] text-[#2875C7] font-semibold rounded-lg">
                    Data Mahasiswa
                </a>

                <a href="{{ route('admin.kelas.index') }}"
                   class="block p-3 text-[#52677D] hover:text-[#2875C7] rounded-lg">
                    Data Kelas
                </a>
            </nav>
        </aside>

        <!-- Konten Utama -->
        <main class="flex-1 p-6 md:p-9 md:ml-64">

            <div class="mb-8">
                <a href="{{ route('admin.mahasiswa.index') }}"
                   class="text-[#347BCB] hover:text-[#1D5FA8] font-medium text-sm">
                    ← Kembali ke Data Mahasiswa
                </a>

                <h2 class="text-3xl font-bold mt-5 text-[#243B53]">
                    Tambah Mahasiswa
                </h2>

                <p class="text-[#718096] mt-2">
                    Masukkan informasi akun dan data akademik mahasiswa.
                </p>
            </div>

            <!-- Pesan Error -->
            @if($errors->any())
                <div class="max-w-3xl bg-[#FFF0F0] border border-[#F5BABA] text-[#C53030] p-4 rounded-xl mb-6">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Form Tambah Mahasiswa -->
            <div class="max-w-3xl bg-white border border-[#E1EAF5] rounded-2xl p-6 md:p-7 shadow-sm">

                <form action="{{ route('admin.mahasiswa.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-sm font-semibold text-[#52677D] mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Masukkan nama lengkap"
                                   required
                                   class="w-full bg-[#F8FBFF] border border-[#D5E5FA] rounded-xl p-3 text-[#243B53] placeholder-[#9AAFC4] outline-none focus:border-[#4A90E2] focus:ring-2 focus:ring-[#A9D0FF] transition">
                        </div>

                        <!-- NIM -->
                        <div>
                            <label class="block text-sm font-semibold text-[#52677D] mb-2">
                                NIM
                            </label>

                            <input type="text"
                                   name="nim"
                                   value="{{ old('nim') }}"
                                   placeholder="Masukkan NIM"
                                   required
                                   class="w-full bg-[#F8FBFF] border border-[#D5E5FA] rounded-xl p-3 text-[#243B53] placeholder-[#9AAFC4] outline-none focus:border-[#4A90E2] focus:ring-2 focus:ring-[#A9D0FF] transition">
                        </div>

                        <!-- Email -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-[#52677D] mb-2">
                                Email
                            </label>

                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="contoh@email.com"
                                   required
                                   class="w-full bg-[#F8FBFF] border border-[#D5E5FA] rounded-xl p-3 text-[#243B53] placeholder-[#9AAFC4] outline-none focus:border-[#4A90E2] focus:ring-2 focus:ring-[#A9D0FF] transition">
                        </div>

                        <!-- Password -->
                        <div>
                            <label class="block text-sm font-semibold text-[#52677D] mb-2">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   placeholder="Minimal 8 karakter"
                                   required
                                   class="w-full bg-[#F8FBFF] border border-[#D5E5FA] rounded-xl p-3 text-[#243B53] placeholder-[#9AAFC4] outline-none focus:border-[#4A90E2] focus:ring-2 focus:ring-[#A9D0FF] transition">
                        </div>

                        <!-- Konfirmasi Password -->
                        <div>
                            <label class="block text-sm font-semibold text-[#52677D] mb-2">
                                Konfirmasi Password
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   placeholder="Ulangi password"
                                   required
                                   class="w-full bg-[#F8FBFF] border border-[#D5E5FA] rounded-xl p-3 text-[#243B53] placeholder-[#9AAFC4] outline-none focus:border-[#4A90E2] focus:ring-2 focus:ring-[#A9D0FF] transition">
                        </div>

                        <!-- Kelas -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-[#52677D] mb-2">
                                Kelas
                            </label>

                            <select name="kelas_id"
                                    required
                                    class="w-full bg-[#F8FBFF] border border-[#D5E5FA] rounded-xl p-3 text-[#243B53] outline-none focus:border-[#4A90E2] focus:ring-2 focus:ring-[#A9D0FF] transition">

                                <option value="">-- Pilih Kelas --</option>

                                @foreach($daftarKelas as $kelas)
                                    <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }} - {{ $kelas->kode_mata_kuliah }}
                                    </option>
                                @endforeach

                            </select>

                            @if($daftarKelas->isEmpty())
                                <p class="text-[#B7791F] text-sm mt-2">
                                    Belum ada kelas. Buat kelas terlebih dahulu sebelum menambahkan mahasiswa.
                                </p>
                            @endif
                        </div>

                    </div>

                    <!-- Tombol -->
                    <div class="flex flex-wrap gap-3 mt-8">

                        <button type="submit"
                                @if($daftarKelas->isEmpty()) disabled @endif
                                class="bg-[#4A90E2] hover:bg-[#347BCB] disabled:opacity-40 disabled:cursor-not-allowed text-white px-6 py-3 rounded-xl font-semibold transition shadow-sm">
                            Simpan Mahasiswa
                        </button>

                        <a href="{{ route('admin.mahasiswa.index') }}"
                           class="bg-[#E5EDF7] hover:bg-[#D5E2F1] text-[#52677D] px-6 py-3 rounded-xl font-semibold transition">
                            Batal
                        </a>

                    </div>

                </form>
            </div>

        </main>
    </div>

</body>
</html>