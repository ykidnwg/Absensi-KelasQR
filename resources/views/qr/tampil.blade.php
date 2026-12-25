<!DOCTYPE html>

<html lang="id"> <head> <meta charset="utf-8"> <meta name="viewport" content="width=device-width,initial-scale=1"> <title>QR Absensi - Hadiriin</title>

<link href="[https://fonts.googleapis.com/css2?family=Inter\:wght@400;500;600;700;800&display=swap](https://fonts.googleapis.com/css2?family=Inter\:wght@400;500;600;700;800\&display=swap)" rel="stylesheet">

<style> * {     margin: 0;     padding: 0;     box-sizing: border-box;     font-family: 'Inter', Arial, sans-serif; }  body {     background: #F4F8FF;     color: #243B53; }  nav {     background: #FFFFFF;     padding: 18px 6%;     display: flex;     gap: 20px;     align-items: center;     flex-wrap: wrap;     border-bottom: 1px solid #E1EAF5;     box-shadow: 0 3px 12px rgba(36,59,83,0.04); }  nav strong {     color: #243B53;     font-size: 23px;     font-weight: 800;     margin-right: 15px; }  nav strong span {     color: #4A90E2; }  a {     color: #367BC5;     text-decoration: none;     font-size: 14px;     font-weight: 600; }  a\:hover {     color: #1D5FA8; }  main {     max-width: 1000px;     margin: 35px auto;     padding: 0 18px; }  h1 {     color: #243B53;     font-size: 27px;     margin-bottom: 12px; }  .panel {     background: #FFFFFF;     border: 1px solid #E1EAF5;     border-radius: 18px;     padding: 30px;     margin: 22px 0;     box-shadow: 0 5px 18px rgba(36,59,83,0.04); }  .muted {     color: #718096;     font-size: 13px;     line-height: 1.8; }  #qr {     background: #FFFFFF;     padding: 16px;     display: inline-block;     border-radius: 12px;     border: 1px solid #D5E5FA;     min-height: 20px; }  #status {     color: #16834A;     font-weight: 700;     margin-top: 18px; }  #countdown {     color: #367BC5;     font-size: 14px;     margin-top: 10px;     font-weight: 600; }  button {     padding: 13px 22px;     border-radius: 9px;     border: none;     background: #4A90E2;     color: #FFFFFF;     font-size: 14px;     font-weight: 600;     cursor: pointer;     transition: 0.2s; }  button\:hover {     background: #347BCB; }  @media(max-width:600px) {     nav {         gap: 15px;         padding: 17px 20px;     }      main {         margin: 25px auto;         padding: 0 15px;     }      h1 {         font-size: 23px;     }      .panel {         padding: 20px 12px;     } } \</style>

</head>

<body>

<nav>
&#x20;   <strong>Hadir\<span>iin.\</span>\</strong>
&#x20;   <a href="{{ route('dosen.dashboard') }}">Dashboard\</a>
&#x20;   <a href="{{ route('dosen.qr.index') }}">Kembali ke Sesi\</a>
</nav>

<main>

<h1>{{ $sesi->judul }}</h1>

<p class="muted">
    QR berubah otomatis setiap 15 detik. Mahasiswa harus login dan memindai menggunakan menu Scan QR.
</p>

<div class="panel" style="text-align:center">

    <div id="qr"></div>

    <p id="status">Memuat QR...</p>

    <p id="countdown"></p>

    <p class="muted" style="margin-top:18px;">
        Berakhir: {{ $sesi->berakhir_at->format('d M Y H:i:s') }}
    </p>

</div>

<form method="POST" action="{{ route('dosen.qr.tutup', $sesi) }}">
    @csrf
    <button onclick="return confirm('Tutup sesi ini?')">
        Tutup Sesi
    </button>
</form>

</main>

<script src="[https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js](https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js)">\</script>

<script>
const endpoint = @json(route('dosen.qr.token', $sesi));

let previous = '';

async function update() {
&#x20;   try {
&#x20;       const r = await fetch(endpoint, {
&#x20;           cache: 'no-store',
&#x20;           credentials: 'same-origin'
&#x20;       });

&#x20;       if (!r.ok) {
&#x20;           throw new Error('Sesi telah berakhir atau tidak aktif');
&#x20;       }

&#x20;       const d = await r.json();

&#x20;       if (d.payload !== previous) {
&#x20;           previous = d.payload;

&#x20;           const el = document.getElementById('qr');
&#x20;           el.innerHTML = '';

&#x20;           if (typeof QRCode === 'undefined') {
&#x20;               throw new Error('Library QR gagal dimuat. Periksa internet.');
&#x20;           }

&#x20;           new QRCode(el, {
&#x20;               text: d.payload,
&#x20;               width: 260,
&#x20;               height: 260,
&#x20;               correctLevel: QRCode.CorrectLevel.M
&#x20;           });
&#x20;       }

&#x20;       document.getElementById('status').textContent = 'QR aktif';

&#x20;       document.getElementById('countdown').textContent =
&#x20;           'Berganti dalam ' + d.seconds_left + ' detik';

&#x20;   } catch(e) {
&#x20;       document.getElementById('status').textContent = e.message;
&#x20;       document.getElementById('qr').innerHTML = '';
&#x20;   }
}

update();
setInterval(update, 1000);
</script>

</body>
</html>
