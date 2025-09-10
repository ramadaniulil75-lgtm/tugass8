<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ekspresi = $_POST['ekspresi'];
    if (preg_match('/^[0-9+\-*\/(). ]+$/', $ekspresi)) {
        $hasil = eval("return $ekspresi;");
    } else {
        $hasil = "Error: Input tidak valid";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .kalkulator {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            width: 260px;
        }
        .display {
            width: 100%;
            height: 50px;
            font-size: 20px;
            margin-bottom: 15px;
            text-align: right;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        .buttons button {
            padding: 15px;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            background: #007bff;
            color: #fff;
            cursor: pointer;
            transition: 0.3s;
        }
        .buttons button:hover {
            background: #0056b3;
        }
        .buttons .clear {
            background: #dc3545;
        }
        .buttons .clear:hover {
            background: #a71d2a;
        }
        .buttons .equal {
            background: #28a745;
            grid-column: span 2;
        }
        .buttons .equal:hover {
            background: #1e7e34;
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <form method="post">
            <input type="text" name="ekspresi" class="display" value="<?php echo isset($ekspresi) ? $ekspresi : ''; ?>" placeholder="0" required readonly id="display">
            <div class="buttons">
                <button type="button" onclick="tambahInput('7')">7</button>
                <button type="button" onclick="tambahInput('8')">8</button>
                <button type="button" onclick="tambahInput('9')">9</button>
                <button type="button" onclick="tambahInput('/')">÷</button>

                <button type="button" onclick="tambahInput('4')">4</button>
                <button type="button" onclick="tambahInput('5')">5</button>
                <button type="button" onclick="tambahInput('6')">6</button>
                <button type="button" onclick="tambahInput('*')">×</button>

                <button type="button" onclick="tambahInput('1')">1</button>
                <button type="button" onclick="tambahInput('2')">2</button>
                <button type="button" onclick="tambahInput('3')">3</button>
                <button type="button" onclick="tambahInput('-')">−</button>

                <button type="button" onclick="tambahInput('0')">0</button>
                <button type="button" onclick="tambahInput('.')">.</button>
                <button type="button" onclick="tambahInput('+')">+</button>
                <button type="button" class="clear" onclick="clearDisplay()">C</button>

                <button type="submit" class="equal">=</button>
            </div>
        </form>
        <?php if(isset($hasil)) echo "<p style='margin-top:10px;font-weight:bold'>Hasil: $hasil</p>"; ?>
    </div>

    <script>
        function tambahInput(value) {
            document.getElementById('display').value += value;
        }
        function clearDisplay() {
            document.getElementById('display').value = '';
        }
    </script>
</body>
</html>