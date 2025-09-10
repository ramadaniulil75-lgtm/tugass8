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
    <title>Kalkulator Gemash</title>
    <style>
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #ffe6f0, #d4f1f9, #fff5d6);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            text-align: center;
            width: 330px;
            position: relative;
            animation: popIn 0.8s ease-in-out;
        }
        @keyframes popIn {
            0% { transform: scale(0.8); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        .container::before {
            content: "";
            font-size: 28px;
            position: absolute;
            top: -15px;
            left: -15px;
        }
        .container::after {
            content: "";
            font-size: 28px;
            position: absolute;
            bottom: -15px;
            right: -15px;
        }
        h2 {
            margin-bottom: 20px;
            color: #ff6f91;
            font-weight: bold;
        }
        input, select {
            width: 85%;
            padding: 12px;
            margin: 10px 0;
            border: 2px solid #ffc6d9;
            border-radius: 15px;
            font-size: 15px;
            outline: none;
            background: #fff0f6;
            transition: 0.3s;
            text-align: center;
        }
        input:focus, select:focus {
            border-color: #ff90b3;
            box-shadow: 0 0 8px #ffc6d9;
        }
        button {
            background: #ff90b3;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 20px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #ff6f91;
            transform: scale(1.05);
        }
        .hasil {
            margin-top: 20px;
            padding: 15px;
            border-radius: 15px;
            background: #ffeaf2;
            color: #333;
            font-size: 18px;
            font-weight: bold;
            border: 2px dashed #ffb6c1;
            animation: fadeIn 0.6s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2> Kalkulator Modern</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="angka pertama " required>
            <input type="number" name="angka2" placeholder="angka kedua " required>
            <select name="operasi">
                <option value="tambah">➕ Tambah</option>
                <option value="kurang">➖ Kurang</option>
                <option value="kali">✖ Kali</option>
                <option value="bagi">➗ Bagi</option>
            </select>
            <br>
            <button type="submit">Hitung </button>
        </form>
        <?php if(isset($hasil)) echo "<div class='hasil'> Hasil: $hasil </div>"; ?>
    </div>
</body>
</html>