<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi - Hadiriin</title>

    <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #F4F8FF;
    color: #243B53;
}

.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #E5F0FF;
    color: #243B53;
    padding: 28px 18px;
    border-right: 1px solid #D5E5FA;
}

.brand {
    font-size: 25px;
    font-weight: bold;
    margin: 5px 10px 40px;
    color: #4A90E2;
}

.brand span {
    color: #347BCB;
}

.menu-title {
    color: #718096;
    font-size: 11px;
    margin: 20px 12px 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.menu a {
    display: block;
    padding: 13px 14px;
    margin-bottom: 7px;
    color: #52677D;
    text-decoration: none;
    border-radius: 9px;
    font-size: 14px;
    transition: 0.2s;
}

.menu a:hover,
.menu a.active {
    background: #D1E5FF;
    color: #2875C7;
    font-weight: bold;
}

.logout {
    position: absolute;
    bottom: 25px;
    left: 18px;
    right: 18px;
}

.logout button {
    width: 100%;
    padding: 12px;
    border: 1px solid #C5D8EF;
    border-radius: 9px;
    background: #FFFFFF;
    color: #52677D;
    cursor: pointer;
    transition: 0.2s;
}

.logout button:hover {
    background: #DCEEFF;
    color: #2875C7;
}

.main {
    margin-left: 250px;
    padding: 35px;
    min-height: 100vh;
    background: #F4F8FF;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    gap: 15px;
}

.header h1 {
    font-size: 27px;
    margin-bottom: 8px;
    color: #243B53;
}

.header p {
    color: #718096;
    font-size: 14px;
}

.admin-label {
    background: #DCEEFF;
    color: #2875C7;
    padding: 10px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: bold;
}

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}

.stat-card,
.content-card {
    background: #FFFFFF;
    padding: 24px;
    border-radius: 15px;
    border: 1px solid #E1EAF5;
    box-shadow: 0 4px 18px rgba(60, 100, 150, 0.06);
}

.stat-card p {
    color: #718096;
    font-size: 13px;
    margin-bottom: 14px;
}

.stat-card h2 {
    font-size: 29px;
    color: #347BCB;
}

.stat-card small {
    display: block;
    margin-top: 8px;
    color: #8A9AAF;
}

.content-card {
    padding: 25px;
}

.content-header {
    margin-bottom: 22px;
}

.content-header h2 {
    font-size: 19px;
    margin-bottom: 7px;
    color: #243B53;
}

.content-header p {
    color: #718096;
    font-size: 13px;
}

.filter-form {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 16px;
}

.filter-form input,
.filter-form select {
    padding: 10px 12px;
    border: 1px solid #D5E5FA;
    border-radius: 8px;
    background: #F8FBFF;
    color: #243B53;
    font-size: 13px;
    outline: none;
}

.filter-form input:focus,
.filter-form select:focus {
    border-color: #4A90E2;
    box-shadow: 0 0 0 2px #DCEEFF;
}

.filter-form input::placeholder {
    color: #9AAFC4;
}

.filter-form button {
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    background: #4A90E2;
    color: #FFFFFF;
    font-size: 13px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.2s;
}

.filter-form button:hover {
    background: #347BCB;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

th {
    background: #EAF3FF;
    color: #52677D;
    font-size: 12px;
    text-align: left;
    padding: 15px 12px;
    white-space: nowrap;
}

td {
    padding: 16px 12px;
    border-bottom: 1px solid #EAF0F7;
    font-size: 13px;
    color: #52677D;
}

tbody tr:hover {
    background: #F4F8FF;
}

.status {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    background: #E2F8EA;
    color: #16834A;
}

.status-other {
    background: #FFF1D6;
    color: #A66A0A;
}

.empty {
    text-align: center;
    padding: 40px 15px;
    color: #718096;
}

.pagination {
    margin-top: 20px;
}

.pagination nav {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.pagination a,
.pagination span {
    display: inline-block;
    padding: 8px 12px;
    margin: 2px;
    border-radius: 7px;
    background: #DCEEFF;
    color: #2875C7;
    text-decoration: none;
    font-size: 12px;
}

.pagination a:hover {
    background: #C5DFFF;
}

@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        padding: 18px;
    }

    .brand {
        margin: 5px 5px 18px;
    }

    .menu-title {
        margin-top: 15px;
    }

    .menu a {
        display: inline-block;
        margin: 3px;
        padding: 10px;
        font-size: 12px;
    }

    .logout {
        position: static;
        margin-top: 15px;
    }

    .main {
        margin-left: 0;
        padding: 20px 15px;
    }

    .header {
        align-items: flex-start;
    }

    .header h1 {
        font-size: 22px;
    }

    .stats {
        grid-template-columns: 1fr;
    }

    .content-card {
        padding: 16px;
    }
}

    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">Hadir<span>iin.</span></div>

        <div class="menu-title">Menu Utama</div>

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}">▦ Dashboard</a>
            <a href="{{ route('admin.dosen.index') }}">♙ Data Dosen</a>
            <a href="{{ route('admin.mahasiswa.index') }}">♙ Data Mahasiswa</a>
            <a href="{{ route('admin.kelas.index') }}">▤ Data Kelas</a>
            <a href="{{ route('admin.rekap-absensi') }}" class="active">▣ Rekap Absensi</a>
        </nav>

        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">↪ Keluar</button>
            </form>
        </div>
    </aside>

    <main class="main">

        <header class="header">
            <div>
                <h1>Rekap Absensi</h1>
                <p>Pantau dan lihat seluruh riwayat kehadiran mahasiswa.</p>
            </div>

            <div class="admin-label">Administrator</div>
        </header>

        <section class="stats">
            <div class="stat-card">
                <p>Total Data Absensi</p>
                <h2 id="stat-total">0</h2>
                <small>Seluruh catatan kehadiran</small>
            </div>

            <div class="stat-card">
                <p>Total Hadir</p>
                <h2 id="stat-hadir">0</h2>
                <small>Mahasiswa tercatat hadir</small>
            </div>

            <div class="stat-card">
                <p>Selain Status Hadir</p>
                <h2 id="stat-tidak-hadir">0</h2>
                <small>Catatan dengan status selain hadir</small>
            </div>
        </section>

        <section class="content-card">
            <div class="content-header">
                <h2>Daftar Riwayat Absensi</h2>
                <p>Data absensi mahasiswa yang tersimpan di sistem Hadiriin.</p>

                <form class="filter-form" id="filter-form">
                    <input type="search" id="filter-search" placeholder="Cari nama atau NIM..." maxlength="100">
                    <select id="filter-status">
                        <option value="">Semua Status</option>
                        <option value="hadir">Hadir</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="alpa">Alpa</option>
                    </select>
                    <button type="submit">Terapkan</button>
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Kelas</th>
                            <th>Sesi Absensi</th>
                            <th>Waktu Absen</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody id="absensi-tbody">
                        <tr>
                            <td colspan="7" class="empty">
                                Memuat data absensi...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="pagination" id="pagination"></div>
        </section>

    </main>

    <script>
        (function () {
            const endpoint = "{{ url('/api/absensi') }}";
            const loginUrl = "{{ route('login') }}";
            const tbody = document.getElementById('absensi-tbody');
            const pagination = document.getElementById('pagination');
            const filterForm = document.getElementById('filter-form');
            const filterSearch = document.getElementById('filter-search');
            const filterStatus = document.getElementById('filter-status');
            const filters = { search: '', status: '' };
            let currentPage = 1;

            function escapeHtml(value) {
                return String(value ?? '-')
                    .replaceAll('&', '&amp;')
                    .replaceAll('<', '&lt;')
                    .replaceAll('>', '&gt;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            }

            function formatWaktu(value) {
                if (!value) {
                    return '-';
                }

                const date = new Date(value);
                if (Number.isNaN(date.getTime())) {
                    return '-';
                }

                const pad = (number) => String(number).padStart(2, '0');

                return `${pad(date.getDate())}/${pad(date.getMonth() + 1)}/${date.getFullYear()} ${pad(date.getHours())}:${pad(date.getMinutes())}`;
            }

            function setSummary(summary) {
                document.getElementById('stat-total').textContent = summary.total ?? 0;
                document.getElementById('stat-hadir').textContent = summary.hadir ?? 0;
                document.getElementById('stat-tidak-hadir').textContent = summary.tidak_hadir ?? 0;
            }

            function renderRows(rows, meta) {
                if (!rows.length) {
                    tbody.innerHTML = '<tr><td colspan="7" class="empty">Belum ada data absensi yang tercatat.</td></tr>';
                    return;
                }

                const start = (meta.from ?? 1) - 1;
                tbody.innerHTML = rows.map((absen, index) => {
                    const nama = escapeHtml(absen.mahasiswa?.user?.name);
                    const nim = escapeHtml(absen.mahasiswa?.nim);
                    const kelas = escapeHtml(absen.mahasiswa?.kelas?.nama_kelas);
                    const judul = escapeHtml(absen.sesi_absensi?.judul);
                    const waktu = escapeHtml(formatWaktu(absen.waktu_absen));
                    const status = escapeHtml(absen.status);
                    const statusClass = absen.status === 'hadir' ? 'status' : 'status status-other';
                    const statusLabel = status.charAt(0).toUpperCase() + status.slice(1);

                    return `
                        <tr>
                            <td>${start + index + 1}</td>
                            <td>${nama}</td>
                            <td>${nim}</td>
                            <td>${kelas}</td>
                            <td>${judul}</td>
                            <td>${waktu}</td>
                            <td><span class="${statusClass}">${statusLabel}</span></td>
                        </tr>
                    `;
                }).join('');
            }

            function renderPagination(meta) {
                if (!meta || meta.last_page <= 1) {
                    pagination.innerHTML = '';
                    return;
                }

                let html = '<nav>';
                html += meta.current_page > 1
                    ? `<a href="#" data-page="${meta.current_page - 1}">‹ Sebelumnya</a>`
                    : '<span>‹ Sebelumnya</span>';
                html += `<span>Halaman ${meta.current_page} dari ${meta.last_page}</span>`;
                html += meta.current_page < meta.last_page
                    ? `<a href="#" data-page="${meta.current_page + 1}">Berikutnya ›</a>`
                    : '<span>Berikutnya ›</span>';
                html += '</nav>';
                pagination.innerHTML = html;
            }

            async function loadAbsensi(page) {
                currentPage = page;
                tbody.innerHTML = '<tr><td colspan="7" class="empty">Memuat data absensi...</td></tr>';

                const url = new URL(endpoint);
                url.searchParams.set('page', page);
                url.searchParams.set('per_page', 15);
                if (filters.search) {
                    url.searchParams.set('search', filters.search);
                }
                if (filters.status) {
                    url.searchParams.set('status', filters.status);
                }

                try {
                    const response = await fetch(url, {
                        cache: 'no-store',
                        credentials: 'same-origin',
                        headers: { 'Accept': 'application/json' },
                    });

                    if (response.status === 401) {
                        window.location.href = loginUrl;
                        return;
                    }

                    if (!response.ok) {
                        let message = 'Gagal memuat data absensi.';
                        try {
                            const errorBody = await response.json();
                            if (errorBody.message) {
                                message = errorBody.message;
                            }
                        } catch (error) {
                            // use default message
                        }
                        throw new Error(message);
                    }

                    const result = await response.json();
                    setSummary(result.summary ?? {});
                    renderRows(result.data ?? [], result.meta ?? {});
                    renderPagination(result.meta);
                } catch (error) {
                    tbody.innerHTML = `<tr><td colspan="7" class="empty">${escapeHtml(error.message || 'Gagal memuat data absensi.')}</td></tr>`;
                    pagination.innerHTML = '';
                }
            }

            pagination.addEventListener('click', function (event) {
                const link = event.target.closest('a[data-page]');
                if (!link) {
                    return;
                }

                event.preventDefault();
                loadAbsensi(Number(link.dataset.page) || 1);
            });

            filterForm.addEventListener('submit', function (event) {
                event.preventDefault();
                filters.search = filterSearch.value.trim();
                filters.status = filterStatus.value;
                loadAbsensi(1);
            });

            filterStatus.addEventListener('change', function () {
                filters.search = filterSearch.value.trim();
                filters.status = filterStatus.value;
                loadAbsensi(1);
            });

            loadAbsensi(currentPage);
        })();
    </script>

</body>
</html>
