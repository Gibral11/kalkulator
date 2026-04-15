<!DOCTYPE html>
<html>
<head>
    <title>FPB GACOR MAX</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

            /* 🔥 BACKGROUND BARU */
            background: linear-gradient(-45deg, #ff0000, #ff6a6a, #007bff, #6a0dad);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;

            color: white;
            overflow: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            33% { background-position: 50% 50%; }
            66% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Bintang */
        .stars {
            position: fixed;
            width: 100%;
            height: 100%;
            background: url('https://www.transparenttextures.com/patterns/stardust.png');
            animation: moveStars 60s linear infinite;
            z-index: -1;
        }

        @keyframes moveStars {
            from { background-position: 0 0; }
            to { background-position: 1000px 1000px; }
        }

        .card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(15px);
            padding: 30px;
            border-radius: 20px;
            width: 350px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            text-align: center;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: scale(0.9);}
            to {opacity: 1; transform: scale(1);}
        }

        h2 {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 10px;
            border: none;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            box-shadow: 0 0 10px #00f2ff;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #00f2ff, #4facfe);
            color: black;
            font-weight: bold;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        button:hover {
            transform: scale(1.05);
        }

        button::after {
            content: "";
            position: absolute;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.6);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            top: 50%;
            left: 50%;
            opacity: 0;
        }

        button:active::after {
            width: 200px;
            height: 200px;
            opacity: 1;
            transition: 0.5s;
        }

        .loading {
            display: none;
            margin-top: 15px;
        }

        .spinner {
            border: 4px solid rgba(255,255,255,0.2);
            border-top: 4px solid #00f2ff;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        .hasil {
            margin-top: 20px;
            padding: 15px;
            border-radius: 10px;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .prima {
            background: rgba(0,255,100,0.2);
            color: #00ff88;
        }

        .tidak {
            background: rgba(255,0,0,0.2);
            color: #ff4d4d;
        }
    </style>

    <script>
        function showLoading() {
            document.getElementById("loading").style.display = "block";
        }
    </script>
</head>

<body>

<div class="stars"></div>

<div class="card">
    <h2>🚀 FPB GACOR MAX</h2>

    <form method="POST" onsubmit="showLoading()">
        <input type="number" name="a" placeholder="Masukkan Angka " required>
        <input type="number" name="b" placeholder="Masukkan Angka " required>

        <button type="submit" name="hitung">Hitung 🔥</button>
    </form>

    <div class="loading" id="loading">
        <div class="spinner"></div>
        <p>Processing...</p>
    </div>

    <?php
    if (isset($_POST['hitung'])) {
        $a = $_POST['a'];
        $b = $_POST['b'];

        function fpb($a, $b) {
            while ($b != 0) {
                $sisa = $a % $b;
                $a = $b;
                $b = $sisa;
            }
            return $a;
        }

        $hasil = fpb($a, $b);

        if ($hasil == 1) {
            echo "<div class='hasil prima'>";
            echo "<h3>FPB = $hasil</h3>";
            echo "<p>RELATIF PRIMA 🔥</p>";
        } else {
            echo "<div class='hasil tidak'>";
            echo "<h3>FPB = $hasil</h3>";
            echo "<p>TIDAK RELATIF PRIMA ❌</p>";
        }

        echo "</div>";
    }
    ?>
</div>

</body>
</html>