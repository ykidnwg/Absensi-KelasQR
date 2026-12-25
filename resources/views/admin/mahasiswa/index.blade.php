<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Hadiriin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F8FF] text-[#243B53] min-h-screen">

    <aside class="fixed left-0 top-0 w-64 min-h-screen bg-[#E5F0FF] border-r border-[#D5E5FA] p-6">
        <h1 class="text-2xl font-bold mb-16 text-[#243B53]">
            Hadiri<span class="text-[#4A90E2]">in.</span>
        </h1>

        <p class="text-xs text-[#718096] mb-5">MENU UTAMA</p>

        <nav class="space-y-3">
            <a href="{{ route('admin.dashboard') }}" class="block p-3 text-[#52677D] hover:bg-[#D1E5FF] hover:text-[#2875C7] rounded-lg">
                Dashboard
            </a>

            <a href="{{ route('admin.dosen.index') }}" class="block p-3 text-[#52677D] hover:bg-[#D1E5FF] hover:text-[#2875C7] rounded-lg">
                Data Dosen
            </a>

            <a href="{{ route('admin.mahasiswa.index') }}" class="block p-3 bg-[#D1E5FF] text-[#2875C7] rounded-lg font-semibold">
                Data Mahasiswa
            </a>

            <a href="{{ route('admin.kelas.index') }}" class="block p-3 text-[#52677D] hover:bg-[#D1E5FF] hover:text-[#2875C7] rounded-lg">
                Data Kelas
            </a>
        </nav>
    </aside>

    <main class="ml-64 p-9">

        <div class="flex justify-between items-center mb-9 flex-wrap gap-4">
            <div>
                <h2 class="text-3xl font-bold text-[#243B53]">Data Mahasiswa</h2>
                <p class="text-[#718096] mt-2">Kelola seluruh data mahasiswa Hadiriin.</p>
            </div>

            <a href="{{ route('admin.mahasiswa.create') }}"
               class="bg-[#4A90E2] hover:bg-[#347BCB] text-white px-5 py-3 rounded-xl font-semibold transition">
                + Tambah Mahasiswa
            </a>
        </div>

        @if(session('status'))
            <div class="bg-[#E7F8EE] border border-[#B8E8CA] text-[#16834A] p-4 rounded-xl mb-5">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-[#FFF0F0] border border-[#F5C2C2] text-[#C43D3D] p-4 rounded-xl mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="bg-white border border-[#E1EAF5] rounded-2xl overflow-hidden shadow-sm">

            <div class="p-5 border-b border-[#E1EAF5]">
                <h3 class="font-bold text-lg text-[#243B53]">Daftar Mahasiswa</h3>
                <p class="text-sm text-[#718096] mt-1">Data akun dan kelas mahasiswa.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#EAF3FF] text-[#52677D] text-sm">
                        <tr>
                            <th class="p-4">No.</th>
                            <th class="p-4">NIM</th>
                            <th class="p-4">Nama</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Kelas</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($daftarMahasiswa as $index => $mhs)
                            <tr class="border-t border-[#EAF0F7] hover:bg-[#F4F8FF] transition">

                                <td class="p-4 text-[#52677D]">
                                    {{ $daftarMahasiswa->firstItem() + $index }}
                                </td>

                                <td class="p-4 text-[#52677D]">
                                    {{ $mhs->nim }}
                                </td>

                                <td class="p-4 font-semibold text-[#243B53]">
                                    {{ $mhs->user->name ?? '-' }}
                                </td>

                                <td class="p-4 text-[#52677D]">
                                    {{ $mhs->user->email ?? '-' }}
                                </td>

                                <td class="p-4 text-[#52677D]">
                                    {{ $mhs->kelas->nama_kelas ?? '-' }}
                                </td>

                                <td class="p-4 whitespace-nowrap">
                                    <a href="{{ route('admin.mahasiswa.edit', $mhs) }}"
                                       class="text-[#347BCB] hover:text-[#1D5FA8] font-semibold mr-3">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.mahasiswa.destroy', $mhs) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-[#DC5151] hover:text-[#B83232] font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-[#718096]">
                                    Belum ada data mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="p-5 text-[#52677D]">
                {{ $daftarMahasiswa->links() }}
            </div>

        </div>
    </main>

</body>
</html>