<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Form Data Siswa</title>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #6c5ce7, #00cec9);
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 30px;
    }

    .container {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      padding: 30px 40px;
      width: 360px;
      animation: fadeIn 0.8s ease-in-out;
    }

    h2 {
      text-align: center;
      color: #2d3436;
      margin-bottom: 20px;
    }

    label {
      font-weight: 600;
      display: block;
      margin-top: 12px;
      color: #2d3436;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    select {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border: 1px solid #dcdde1;
      border-radius: 8px;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    input:focus,
    textarea:focus,
    select:focus {
      border-color: #6c5ce7;
      box-shadow: 0 0 5px rgba(108, 92, 231, 0.4);
    }

    .radio-group {
      display: flex;
      align-items: center;
      gap: 15px; 
      margin-top: 8px;
    }

    .radio-group label {
      display: flex;
      align-items: center;
      font-weight: normal;
      margin: 0;
      gap: 5px;
    }

    button {
      width: 100%;
      margin-top: 18px;
      background-color: #6c5ce7;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #a29bfe;
      transform: scale(1.05);
    }

    .hasil {
      background-color: #ffffffaa;
      backdrop-filter: blur(5px);
      border-radius: 15px;
      padding: 20px;
      margin-top: 30px;
      width: 360px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
      animation: slideUp 0.6s ease-in-out;
    }

    .hasil h3 {
      text-align: center;
      border-bottom: 2px solid #00cec9;
      padding-bottom: 5px;
    }

    .data-item {
      margin: 8px 0;
      color: #2d3436;
    }

    .data-item span {
      color: #0984e3;
      font-weight: 600;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Data Siswa</h2>
    <form action="" method="POST">
      <label for="nama">Nama:</label>
      <input type="text" name="nama" id="nama" placeholder="Masukkan nama" required>

      <label for="nis">NIS:</label>
      <input type="number" name="nis" id="nis" placeholder="Masukkan NIS" required>

      <label>Jenis Kelamin:</label>
      <div class="radio-group">
        <label>
          <input type="radio" name="jenis_kelamin" value="Laki-laki" required>
          Laki-laki
        </label>
        <label>
          <input type="radio" name="jenis_kelamin" value="Perempuan">
          Perempuan
        </label>
      </div>

      <label for="alamat">Alamat:</label>
      <textarea name="alamat" id="alamat" rows="3" placeholder="Masukkan alamat"></textarea>

      <label for="agama">Agama:</label>
      <select name="agama" id="agama" required>
        <option value="">Pilih Agama</option>
        <option value="Islam">Islam</option>
        <option value="Kristen">Kristen</option>
        <option value="Katolik">Katolik</option>
        <option value="Hindu">Hindu</option>
        <option value="Budha">Budha</option>
        <option value="Konghucu">Konghucu</option>
      </select>

      <button type="submit" name="submit">Kirim Data</button>
    </form>
  </div>

  <?php
  if (isset($_POST['submit'])) {
      $nama = $_POST['nama'];
      $nis = $_POST['nis'];
      $jk = $_POST['jenis_kelamin'];
      $alamat = $_POST['alamat'];
      $agama = $_POST['agama'];
  ?>
      <div class="hasil">
        <h3>Hasil Data Siswa</h3>
        <div class="data-item"><strong>Nama:</strong> <span><?= htmlspecialchars($nama) ?></span></div>
        <div class="data-item"><strong>NIS:</strong> <span><?= htmlspecialchars($nis) ?></span></div>
        <div class="data-item"><strong>Jenis Kelamin:</strong> <span><?= htmlspecialchars($jk) ?></span></div>
        <div class="data-item"><strong>Alamat:</strong> <span><?= nl2br(htmlspecialchars($alamat)) ?></span></div>
        <div class="data-item"><strong>Agama:</strong> <span><?= htmlspecialchars($agama) ?></span></div>
      </div>
  <?php
  }
  ?>
</body>
</html>
