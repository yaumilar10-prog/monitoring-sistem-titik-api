<?php
$googleScriptUrl = "https://script.google.com/macros/s/AKfycbwT1PWvlRfPkJBCTsXzb9s1FaJ96JFYIYaVlluQm_q4g_K4UFzdOsRYqvr07rY53RjcGQ/exec";

if (isset($_GET['startDate']) && isset($_GET['endDate'])) {
  $startDate = $_GET['startDate'];
  $endDate = $_GET['endDate'];

  $url = $googleScriptUrl . "?action=getHistory&startDate=$startDate&endDate=$endDate";
  $response = file_get_contents($url);
  header('Content-Type: application/json');
  echo $response;
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>History & Grafik</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    * {
      margin: 0; padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }
    body {
      background: linear-gradient(135deg, #e0f7ff, #f9fff0);
      color: #333;
      display: flex;
      min-height: 100vh;
      transition: margin-left 0.3s ease;
      overflow-x: hidden;
    }

    /* ====== ANIMASI MASUK ====== */
    .fade-in {
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 1s ease forwards;
    }
    @keyframes fadeInUp {
      0% {
        opacity: 0;
        transform: translateY(30px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* ===== HEADER ===== */
    .main-header {
      position: fixed;
      top: 0; left: 0; right: 0;
      height: 80px;
      background-color: #1f75ffff;
      color: white;
      border-bottom: 4px solid #34db3cff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 25px;
      z-index: 1000;
      opacity: 0;
      animation: fadeInDown 0.8s ease forwards;
    }

    @keyframes fadeInDown {
      0% { opacity: 0; transform: translateY(-20px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .header-left, .header-right {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .header-logo-left {
      width: 55px; height: 55px;
      background-color: white;
      border-radius: 50%;
      padding: 6px;
      object-fit: contain;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
      margin-left: 10px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .header-logo-left:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .header-logo {
      position: absolute;
      top: 10px;
      right: 15px;
      width: 55px; height: 55px;
      background-color: white;
      border-radius: 50%;
      padding: 8px;
      object-fit: contain;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .header-logo:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .main-header h1 {
      font-size: 1.3em;
      font-weight: 600;
      margin: 0;
      text-align: center;
      flex: 1;
    }

    /* ===== WATERMARK BMKG ===== */
    .watermark {
      position: fixed;
      top: 50%;
      left: 50%;
      width: 500px;
      height: 500px;
      background: url('assets/bmkg-logo.jpg') no-repeat center center;
      background-size: contain;
      opacity: 0.08; /* tetap rendah agar logo samar */
      transform: translate(-50%, -50%);
      z-index: 0;
      pointer-events: none;
    }

    /* ===== MAIN CONTENT ===== */
    main {
      flex: 1;
      margin: 120px 25px 80px 270px;
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    main.fade-in {
      animation-delay: 0.3s; /* sedikit delay setelah header muncul */
    }

    main h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #0f172a;
    }

    .filter-section {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 15px;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }

    .filter-section label {
      font-weight: 500;
      color: #2c3e50;
    }

    .filter-section input[type="date"],
    .filter-section button {
      padding: 10px 15px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 15px;
    }

    .filter-section button {
      background-color: #00bcd4;
      color: white;
      border: none;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .filter-section button:hover {
      background-color: #00e676;
      color: #000;
    }

    .message {
      text-align: center;
      margin: 15px 0;
      font-size: 16px;
      color: #555;
      font-weight: 500;
    }

    .tabel-container {
      overflow-x: auto;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      background-color: #0f172a;
      color: white;
    }

    th, td {
      padding: 10px 12px;
      border-bottom: 1px solid #ddd;
      text-align: center;
      font-size: 14px;
    }

    tr:hover {
      background: #f1f5f9;
    }

    footer {
      position: fixed;
      bottom: 0; left: 0; right: 0;
      background: #1f75ffff;
      color: white;
      text-align: center;
      padding: 12px 20px;
      font-size: 0.95em;
      border-top: 4px solid #00e676;
      z-index: 999;
      opacity: 0;
      animation: fadeInUp 1s ease forwards;
      animation-delay: 0.6s;
    }

    @media (max-width: 768px) {
      main {
        margin: 100px 10px 90px 10px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="watermark"></div>

  <header class="main-header">
    <h1><i class="fa-solid fa-history"></i> History Data</h1>
    <div class="header-right">
      <img src="assets/logo.png" alt="Logo Sistem" class="header-logo">
    </div>
  </header>

  <?php include 'sidebar.php'; ?>

  <main class="fade-in">
    <h2>📊 Riwayat Data Sensor</h2>

    <div class="filter-section">
      <label>Dari: <input type="date" id="startDate"></label>
      <label>Sampai: <input type="date" id="endDate"></label>
      <button id="loadBtn">Tampilkan</button>
    </div>

    <div class="message" id="message">Silakan pilih rentang tanggal.</div>

    <div class="tabel-container" id="tabelContainer" style="display:none;">
      <table id="dataTable">
        <thead id="tableHead"></thead>
        <tbody id="tableBody"></tbody>
      </table>
    </div>
  </main>

  <footer>© 2025 Sistem Monitoring Titik Api | BMKG Balikpapan x Poltekba</footer>

  <script>
    const loadBtn = document.getElementById('loadBtn');
    const message = document.getElementById('message');
    const tabelContainer = document.getElementById('tabelContainer');
    const tableHead = document.getElementById('tableHead');
    const tableBody = document.getElementById('tableBody');

    loadBtn.addEventListener('click', () => {
      const startDate = document.getElementById('startDate').value;
      const endDate = document.getElementById('endDate').value;

      if (!startDate || !endDate) {
        showMessage('⚠️ Masukkan tanggal awal dan akhir.');
        tabelContainer.style.display = 'none';
        return;
      }

      showMessage('⏳ Mengambil data dari server...');
      tabelContainer.style.display = 'none';

      fetch(`history.php?startDate=${startDate}&endDate=${endDate}`)
        .then(res => res.json())
        .then(data => {
          if (data.status === 'success' && data.count > 0) {
            renderTable(data.data);
            showMessage(`✅ Ditemukan ${data.count} data dari ${startDate} hingga ${endDate}.`);
          } else {
            tableBody.innerHTML = '';
            tableHead.innerHTML = '';
            tabelContainer.style.display = 'none';
            showMessage('❌ Tidak ada data untuk rentang tanggal tersebut.');
          }
        })
        .catch(err => {
          showMessage('⚠️ Gagal mengambil data. Periksa koneksi atau backend.');
          console.error('Fetch error:', err);
        });
    });

    function renderTable(rows) {
      if (!rows || rows.length === 0) return;
      const headers = Object.keys(rows[0]);
      tableHead.innerHTML = `<tr>${headers.map(h => `<th>${h}</th>`).join('')}</tr>`;
      tableBody.innerHTML = rows.map(r => `
        <tr>${headers.map(h => `<td>${r[h] ?? '-'}</td>`).join('')}</tr>
      `).join('');
      tabelContainer.style.display = 'block';
    }

    function showMessage(msg) {
      message.textContent = msg;
    }
  </script>
</body>
</html>
