<?php
function pangkat($a, $b) {
    if ($b == 0) {
        return 1; // base case
    } else {
        return $a * pangkat($a, $b - 1); // recursive
    }
}

$hasil = null;

if (isset($_POST['hitung'])) {
    $a = $_POST['a'];
    $b = $_POST['b'];
    $hasil = pangkat($a, $b);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pangkat Rekursif</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    :root{
        --top: #003631;
        --mid: #ffeda8;
        --bottom: #ffe6d0;
        --card: rgba(255,255,255,0.9);
        --muted: #2b2b2b;
        --accent: #ff8a65;
    }

    *{box-sizing:border-box;}
    html,body{height:100%;}
    body{
        margin:0;
        font-family:'Poppins',sans-serif;
        display:flex;
        align-items:center;
        justify-content:center;
        background: linear-gradient(180deg, var(--top) 0%, var(--mid) 45%, var(--bottom) 100%);
        padding:40px;
        position:relative;
        overflow:hidden;
        color:var(--muted);
    }

    /* Glow blur */
    .glow{
        position:absolute;
        width:900px;
        height:500px;
        border-radius:50%;
        filter:blur(120px);
        opacity:0.2;
    }
    .g1{ top:-20%; left:-10%; background:#ffe6d0; }
    .g2{ bottom:-10%; right:-10%; background:#003631; opacity:0.18; }

    /* Card container */
    .card{
        width:100%;
        max-width:580px;
        background:var(--card);
        padding:32px;
        border-radius:20px;
        backdrop-filter:blur(10px);
        box-shadow:0 20px 50px rgba(0,0,0,0.25);
        position:relative;
        z-index:2;
    }

    h1{
        margin:0 0 14px 0;
        font-size:28px;
        font-weight:700;
        color:#2b2b2b;
    }

    .form-group{
        display:flex;
        flex-direction:column;
        margin-bottom:20px;
    }

    label{
        margin-bottom:6px;
        font-weight:600;
        color:#3a3a3a;
    }

    input[type="number"]{
        padding:14px;
        border-radius:12px;
        border:none;
        background:rgba(0,0,0,0.05);
        font-size:15px;
        outline:none;
        box-shadow:inset 0 1px 0 rgba(255,255,255,0.5);
    }

    /* Button rapi, besar, center */
    .btn-wrapper{
        display:flex;
        justify-content:center;
        margin-top:10px;
    }

    button{
        padding:14px 26px;
        border-radius:12px;
        border:none;
        font-weight:700;
        cursor:pointer;
        color:white;
        font-size:15px;
        background: linear-gradient(90deg,#ff7a6b,#ffb86b);
        box-shadow:0 10px 25px rgba(255,110,85,0.25);
        transition:0.2s ease;
        min-width:150px;
        text-align:center;
    }
    button:hover{
        transform:translateY(-3px);
        box-shadow:0 14px 35px rgba(255,110,85,0.3);
    }

    .result{
        margin-top:20px;
        font-weight:600;
        font-size:18px;
        color:#2b2b2b;
        text-align:center;
    }
</style>
</head>
<body>

<div class="glow g1"></div>
<div class="glow g2"></div>

<div class="card">

    <h1>Menghitung Pangkat<br>(Rekursif PHP)</h1>

    <form method="POST">

        <div class="form-group">
            <label>Angka dasar:</label>
            <input type="number" name="a" required>
        </div>

        <div class="form-group">
            <label>Pangkat:</label>
            <input type="number" name="b" required>
        </div>

        <div class="btn-wrapper">
            <button type="submit" name="hitung">Hitung</button>
        </div>
    </form>

    <?php if ($hasil !== null): ?>
        <div class="result">
            Hasil: <?= $a ?><sup><?= $b ?></sup> = <strong><?= $hasil ?></strong>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
