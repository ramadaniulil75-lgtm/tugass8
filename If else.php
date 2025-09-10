<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    if ($op == "tambah") $hasil = $angka1 + $angka2;
    elseif ($op == "kurang") $hasil = $angka1 - $angka2;
    elseif ($op == "kali") $hasil = $angka1 * $angka2;
    elseif ($op == "bagi") {
        if ($angka2 != 0) $hasil = $angka1 / $angka2;
        else $hasil = "Error: Tidak bisa dibagi 0";
    } else {
        $hasil = "Operasi tidak valid";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Modern</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            width: 340px;
            text-align: center;
            animation: fadeIn 0.7s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        h2 {
            margin-bottom: 20px;
            color: #444;
        }
        input, select {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: 2px solid #eee;
            border-radius: 12px;
            font-size: 15px;
            transition: 0.3s;
        }
        input:focus, select:focus {
            border-color: #fcb69f;
            outline: none;
            box-shadow: 0 0 8px rgba(252, 182, 159, 0.5);
        }
        button {
            width: 95%;
            padding: 12px;
            background: linear-gradient(135deg, #f7971e, #ffd200);
            border: none;
            border-radius: 12px;
            color: white;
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
            background: #fff6e5;
            padding: 12px;
            border-radius: 10px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Kalkulator Pintar</h2>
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