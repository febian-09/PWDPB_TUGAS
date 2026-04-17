<?php
session_start();

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// DATA HARGA
$harga = [
    'GRD' => ['nama' => 'Garuda','Eksekutif' => 1500000,'Bisnis' => 900000,'Ekonomi' => 500000],
    'MPT' => ['nama' => 'Merpati','Eksekutif' => 1200000,'Bisnis' => 800000,'Ekonomi' => 400000],
    'BTV' => ['nama' => 'Batavia','Eksekutif' => 1000000,'Bisnis' => 700000,'Ekonomi' => 300000]
];

$result = null;

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama'];
    $kode   = $_POST['kode'];
    $kelas  = $_POST['kelas'];
    $jumlah = (int)$_POST['jumlah'];

    $namaPesawat = $harga[$kode]['nama'];
    $hargaTiket  = $harga[$kode][$kelas];
    $totalBayar  = $hargaTiket * $jumlah;

    $result = compact('nama','namaPesawat','kelas','hargaTiket','jumlah','totalBayar');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tiket Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('https://images.unsplash.com/photo-1529070538774-1843cb3265df') no-repeat center/cover;
            min-height: 100vh;
            position: relative;
        }

        /* overlay gelap */
        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.5);
        }

        .container {
            position: relative;
            z-index: 1;
            max-width: 420px;
            margin: auto;
            padding: 30px 15px;
        }

        .card {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            margin-bottom: 20px;
        }

        h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        .user {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .user a {
            color: red;
            text-decoration: none;
        }

        .form-group {
            margin-bottom: 12px;
        }

        label {
            font-size: 14px;
            display: block;
            margin-bottom: 4px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .radio-group label {
            display: block;
            margin-bottom: 5px;
        }

        .btn-group {
            margin-top: 15px;
        }

        button {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-primary {
            background: #007bff;
            color: white;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-reset {
            background: #ccc;
            margin-top: 8px;
        }

        .result {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
        }

        .result-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .total {
            font-weight: bold;
            font-size: 16px;
            color: green;
            border-top: 1px solid #ccc;
            padding-top: 10px;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- FORM -->
    <div class="card">
        <div class="user">
            <span>👤 <?= htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php">Logout</a>
        </div>

        <h3>TIKET ONLINE<br>JAKARTA - MALAYSIA</h3>

        <form method="post">

            <div class="form-group">
                <label>Nama Penumpang</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>Maskapai</label>
                <select name="kode">
                    <option value="GRD">Garuda</option>
                    <option value="MPT">Merpati</option>
                    <option value="BTV">Batavia</option>
                </select>
            </div>

            <div class="form-group radio-group">
                <label>Kelas</label>
                <label><input type="radio" name="kelas" value="Eksekutif" checked> Eksekutif</label>
                <label><input type="radio" name="kelas" value="Bisnis"> Bisnis</label>
                <label><input type="radio" name="kelas" value="Ekonomi"> Ekonomi</label>
            </div>

            <div class="form-group">
                <label>Jumlah Tiket</label>
                <select name="jumlah">
                    <?php for ($i=1;$i<=10;$i++) echo "<option>$i</option>"; ?>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" name="simpan" class="btn-primary">SIMPAN</button>
                <button type="reset" class="btn-reset">BATAL</button>
            </div>

        </form>
    </div>

    <!-- HASIL -->
    <?php if ($result): ?>
    <div class="card">
        <h3>DETAIL PEMESANAN</h3>

        <div class="result">
            <div class="result-row"><span>Nama</span><span><?= $result['nama']; ?></span></div>
            <div class="result-row"><span>Pesawat</span><span><?= $result['namaPesawat']; ?></span></div>
            <div class="result-row"><span>Kelas</span><span><?= $result['kelas']; ?></span></div>
            <div class="result-row"><span>Harga</span><span>Rp <?= number_format($result['hargaTiket'],0,',','.'); ?></span></div>
            <div class="result-row"><span>Jumlah</span><span><?= $result['jumlah']; ?></span></div>

            <div class="result-row total">
                <span>Total</span>
                <span>Rp <?= number_format($result['totalBayar'],0,',','.'); ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

</body>
</html>