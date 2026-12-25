<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas - Hadiriin</title>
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
                   class="block text-[#52677D] hover:text-[#2875C7]">
                    Data Dosen
                </a>

                <a href="{{ route('admin.mahasiswa.index') }}"
                   class="block text-[#52677D] hover:text-[#2875C7]">
                    Data Mahasiswa
                </a>

                <a href="{{ route('admin.kelas.index') }}"
                   class="block text-[#2875C7] font-semibold bg-[#D1E5FF] p-3 rounded-lg">
                    Data Kelas
                </a>
            </nav>
        </aside>

        <!-- Konten Utama -->
        <main class="flex-1 p-6 md:p-10">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-[#243B53]">Data Kelas</h2>
                    <p class="text-[#718096] mt-2">
                        Kelola data kelas dan dosen pengampu.
                    </p>
                </div>

                <a href="{{ route('admin.kelas.create') }}"
                   class="bg-[#4A90E2] hover:bg-[#347BCB] text-white px-5 py-3 rounded-xl font-semibold text-center transition">
                    + Tambah Kelas
                </a>
            </div>

            @if (session('status'))
                <div class="bg-[#E7F8EE] border border-[#B8E8CA] text-[#16834A] p-4 rounded-xl mb-6">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white border border-[#E1EAF5] rounded-2xl overflow-hidden shadow-sm">

                <div class="p-5 border-b border-[#E1EAF5]">
                    <h3 class="font-semibold text-lg text-[#243B53]">
                        Daftar Kelas
                    </h3>
                    <p class="text-sm text-[#718096] mt-1">
                        Informasi kelas dan dosen pengampu.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead class="bg-[#EAF3FF] text-[#52677D] text-sm">
                            <tr>
                                <th class="px-6 py-4">No.</th>
                                <th class="px-6 py-4">Nama Kelas</th>
                                <th class="px-6 py-4">Kode Mata Kuliah</th>
                                <th class="px-6 py-4">Dosen Pengampu</th>
                                <th class="px-6 py-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EAF0F7]">

                            @forelse ($daftarKelas as $index => $item)
                                <tr class="hover:bg-[#F4F8FF] transition">

                                    <td class="px-6 py-4 text-[#52677D]">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-6 py-4 font-semibold text-[#243B53]">
                                        {{ $item->nama_kelas }}
                                    </td>

                                    <td class="px-6 py-4 text-[#52677D]">
                                        {{ $item->kode_mata_kuliah }}
                                    </td>

                                    <td class="px-6 py-4 text-[#52677D]">
                                        {{ $item->dosen->name ?? 'Belum ditentukan' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex gap-3">

                                            <a href="{{ route('admin.kelas.edit', $item->id) }}"
                                               class="text-[#347BCB] hover:text-[#1D5FA8] font-semibold">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.kelas.destroy', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-[#DC5151] hover:text-[#B83232] font-semibold">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5"
                                        class="px-6 py-10 text-center text-[#718096]">
                                        Belum ada data kelas. Silakan tambahkan kelas terlebih dahulu.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

            </div>

        </main>
    </div>

</body>
</html>