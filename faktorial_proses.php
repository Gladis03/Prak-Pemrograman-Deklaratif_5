<?php
function faktorial($n, &$proses) {
    if ($n == 0 || $n == 1) {
        $proses[] = "1";
        return 1;
    } else {
        $proses[] = $n;
        return $n * faktorial($n - 1, $proses);
    }
}

$hasil = null;
$proses = [];

if (isset($_POST['hitung'])) {
    $angka = $_POST['angka'];
    $hasil = faktorial($angka, $proses);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Faktorial Rekursif + Proses</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    :root{
        --butter: #FFEDA8;
        --butter-deep: #f8d77a;
        --text: #2b2b2b;
        --card-bg: rgba(255,255,255,0.85);
        --accent: #ff8a65;
    }

    * { box-sizing: border-box; }
    body{
        margin:0;
        font-family:'Poppins', sans-serif;
        background: linear-gradient(180deg, var(--butter-deep) 0%, var(--butter) 100%);
        min-height:100vh;
        display:flex;
        align-items:center;
        justify-content:center;
        padding:40px;
        color:var(--text);
        position:relative;
        overflow:hidden;
    }

    /* background textured glow */
    .glow{
        position:absolute;
        width:900px;
        height:600px;
        border-radius:50%;
        filter:blur(120px);
        opacity:0.25;
    }
    .g1 { background:#fff6d8; top:-10%; left:-10%; }
    .g2 { background:#f7cf66; bottom:-10%; right:-10%; opacity:0.22; }

    .card{
        width:100%;
        max-width:650px;
        background:var(--card-bg);
        padding:32px;
        border-radius:20px;
        backdrop-filter:blur(10px);
        box-shadow:0 20px 45px rgba(0,0,0,0.20);
        position:relative;
        z-index:2;
    }

    h1{
        margin:0 0 16px 0;
        font-size:30px;
        font-weight:700;
    }
    p.subtitle{
        margin:0 0 20px 0;
        color:#4a4a4a;
        font-size:14px;
    }

    form{
       margin-top:20px;
       display:flex;
       flex-direction:column;
       gap:16px;
    }

    label{
        font-weight:600;
        font-size:14px;
    }

    input[type="number"]{
        padding:14px;
        border-radius:12px;
        border:none;
        outline:none;
        font-size:16px;
        background:rgba(0,0,0,0.06);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.40);
    }

    button{
        margin-top:10px;
        padding:14px 18px;
        border:none;
        border-radius:12px;
        font-weight:700;
        cursor:pointer;
        color:white;
        font-size:15px;
        background: linear-gradient(90deg, #ff7a6b, #ffb86b);
        box-shadow: 0 8px 20px rgba(255,110,85,0.25);
        transition:.2s;
        width:160px;
        align-self:center;
    }
    button:hover{
        transform:translateY(-3px);
        box-shadow:0 14px 40px rgba(255,110,85,0.30);
    }

    .result{
        margin-top:24px;
        padding:16px;
        background:white;
        border-radius:12px;
        border:1px solid rgba(0,0,0,0.05);
        box-shadow:0 6px 20px rgba(0,0,0,0.08);
        font-weight:600;
        font-size:16px;
        line-height:1.6;
    }
</style>
</head>
<body>

<div class="glow g1"></div>
<div class="glow g2"></div>

<div class="card">
    <h1>Hitung Faktorial</h1>
    <p class="subtitle">Dengan menampilkan proses perhitungan secara lengkap (rekursif PHP)</p>

    <form method="POST">
        <div>
            <label>Masukkan Angka:</label>
            <input type="number" name="angka" required>
        </div>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <?php if ($hasil !== null): ?>
        <div class="result">
            <strong>Proses Perhitungan:</strong><br>
            <?= implode(" × ", $proses) ?> = <strong><?= $hasil ?></strong>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
