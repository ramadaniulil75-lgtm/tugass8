<?php
function tambah($a, $b) { return $a + $b; }
function kurang($a, $b) { return $a - $b; }
function kali($a, $b)   { return $a * $b; }
function bagi($a, $b)   { return $b != 0 ? $a / $b : "Error: Tidak bisa dibagi 0"; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    if ($op == "tambah") $hasil = tambah($angka1, $angka2);
    elseif ($op == "kurang") $hasil = kurang($angka1, $angka2);
    elseif ($op == "kali") $hasil = kali($angka1, $angka2);
    elseif ($op == "bagi") $hasil = bagi($angka1, $angka2);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Stylish</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #84fab0, #8fd3f4);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            text-align: center;
            width: 350px;
            animation: fadeIn 0.6s ease-in-out;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        input, select {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: 2px solid #ddd;
            border-radius: 12px;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }
        input:focus, select:focus {
            border-color: #8fd3f4;
            box-shadow: 0 0 8px rgba(132, 250, 176, 0.5);
        }
        button {
            width: 95%;
            padding: 12px;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s;
        }
        button:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.25);
        }
        .hasil {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            background: #f0faff;
            padding: 12px;
            border-radius: 12px;
            border: 2px dashed #8fd3f4;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator Stylish</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Masukkan angka pertama" required>
            <input type="number" name="angka2" placeholder="Masukkan angka kedua" required>
            <select name="operasi">
                <option value="tambah">Tambah (+)</option>
                <option value="kurang">Kurang (−)</option>
                <option value="kali">Kali (×)</option>
                <option value="bagi">Bagi (÷)</option>
            </select>
            <button type="submit">Hitung</button>
        </form>
        <?php if(isset($hasil)) echo "<div class='hasil'>Hasil: $hasil</div>"; ?>
    </div>
</body>
</html>