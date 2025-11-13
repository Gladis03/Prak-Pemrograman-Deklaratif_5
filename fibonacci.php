<?php
function fibonacci($n) {
    if ($n == 0) return 0;
    if ($n == 1) return 1;
    return fibonacci($n - 1) + fibonacci($n - 2);
}

$hasil = [];
$jumlah = '';
$error = '';

if (isset($_POST['generate'])) {
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;
    if ($jumlah < 1) {
        $error = "Masukkan jumlah minimal 1";
    } elseif ($jumlah > 40) {
        // peringatan karena implementasi rekursif lambat untuk n besar
        $error = "Jumlah terlalu besar untuk versi rekursif (rekomendasi <= 40)";
    } else {
        for ($i = 0; $i < $jumlah; $i++) {
            $hasil[] = fibonacci($i);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Deret Fibonacci</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            /* warna utama terinspirasi chocolate (atas) & sand (bawah) */
            --top: #6b0010;   /* deep red/chocolate */
            --mid: #8b2a2a;   /* intermediate */
            --bottom: #ffe6d0;/* sand / cream */
            --card: rgba(255,255,255,0.88);
            --muted: #2b2b2b;
            --accent: #ff8a65;
        }

        *{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0;
            font-family:'Poppins',system-ui,Segoe UI,Roboto,"Helvetica Neue",Arial;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:40px;
            background: linear-gradient(180deg, var(--top) 0%, var(--mid) 45%, var(--bottom) 100%);
            position:relative;
            overflow:hidden;
            color:var(--muted);
        }

        /* Soft glowing blurred spots to emulate the reference */
        .glow-spot {
            position: absolute;
            width: 900px;
            height: 500px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.18;
            pointer-events:none;
            transform: translate3d(0,0,0);
        }
        .spot-1 {
            left: -10%;
            top: -15%;
            background: radial-gradient(circle at 30% 30%, rgba(255,220,210,0.9), rgba(255,220,210,0.0) 40%);
            mix-blend-mode: soft-light;
        }
        .spot-2 {
            right: -15%;
            top: 5%;
            width: 700px;
            height: 420px;
            background: radial-gradient(circle at 70% 30%, rgba(0,0,0,0.18), rgba(0,0,0,0) 45%);
            opacity: 0.22;
            mix-blend-mode: multiply;
        }
        .spot-3 {
            left: 10%;
            bottom: -10%;
            width: 1000px;
            height: 600px;
            background: radial-gradient(circle at 60% 70%, rgba(255,240,230,0.9), rgba(255,240,230,0) 35%);
            opacity: 0.16;
            mix-blend-mode: overlay;
        }

        /* Soft horizontal blurred band (gentle transition area) */
        .blur-band {
            position:absolute;
            left:-10%;
            right:-10%;
            top:48%;
            height: 180px;
            transform: translateY(-50%);
            background: linear-gradient(180deg,
                rgba(107,0,16,0.98) 0%,
                rgba(139,42,42,0.55) 40%,
                rgba(255,230,210,0.5) 60%,
                rgba(255,230,210,0.98) 100%);
            filter: blur(36px) saturate(110%);
            opacity:0.95;
            pointer-events:none;
        }

        /* container (glass card) */
        .card {
            width:100%;
            max-width:920px;
            border-radius:18px;
            padding:28px;
            background: linear-gradient(180deg, rgba(255,255,255,0.92), rgba(255,255,255,0.86));
            box-shadow: 0 20px 50px rgba(10,10,20,0.35);
            border: 1px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(8px) saturate(120%);
            z-index:3;
            position:relative;
        }

        .row {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
        }

        .left {
            flex:1 1 60%;
        }

        h1.title {
            margin:0 0 8px 0;
            font-size:28px;
            color: #2b2b2b;
            letter-spacing:-0.2px;
        }
        p.subtitle {
            margin:0;
            color:#5a5a5a;
            font-size:14px;
        }

        .tag {
            display:inline-block;
            padding:10px 14px;
            border-radius:999px;
            background: linear-gradient(180deg,#f3e6e6,#fdeee8);
            color:var(--top);
            font-weight:700;
            box-shadow: 0 6px 18px rgba(107,0,16,0.12);
        }

        form {
            margin-top:18px;
            display:flex;
            gap:12px;
            align-items:center;
            flex-wrap:wrap;
        }

        input[type="number"]{
            flex:1 1 280px;
            min-width:180px;
            padding:14px 16px;
            border-radius:12px;
            border: none;
            font-size:15px;
            background: rgba(11,12,14,0.04);
            outline: none;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.35);
        }

        button {
            padding:12px 18px;
            border-radius:12px;
            border:none;
            cursor:pointer;
            font-weight:700;
            color:white;
            background: linear-gradient(90deg,#ff7a6b,#ffb86b);
            box-shadow: 0 10px 30px rgba(255,110,85,0.16);
            transition: transform .12s ease, box-shadow .12s ease;
        }
        button:hover{ transform: translateY(-3px); box-shadow: 0 14px 40px rgba(255,110,85,0.18); }

        .meta {
            margin-top:16px;
            color:#6b6b6b;
            font-size:13px;
            line-height:1.5;
        }

        .output {
            margin-top:18px;
            display:flex;
            gap:12px;
            flex-direction:column;
        }

        .list {
            padding:14px;
            border-radius:12px;
            background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(255,255,255,0.95));
            border: 1px solid rgba(0,0,0,0.03);
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, "Roboto Mono", monospace;
            color:#1b1b1b;
            white-space:pre-wrap;
            word-break:break-word;
            box-shadow: 0 8px 22px rgba(10,10,20,0.06);
        }

        .error {
            margin-top:12px;
            color:#b91c1c;
            font-weight:700;
        }

        footer.note {
            margin-top:14px;
            color:#545454;
            font-size:13px;
        }

        /* responsive */
        @media (max-width:820px){
            .row { flex-direction:column; align-items:flex-start; }
            .left{ width:100%; }
            form{ width:100%; }
            button{ width:160px; }
        }

        @media (max-width:480px){
            body{ padding:20px; }
            h1.title{ font-size:22px; }
            .card{ padding:20px; border-radius:14px; }
            .blur-band{ height:120px; filter: blur(28px); }
            .glow-spot{ filter: blur(100px); }
        }
    </style>
</head>
<body>
    <!-- decorative blurred elements -->
    <div class="glow-spot spot-1" aria-hidden="true"></div>
    <div class="glow-spot spot-2" aria-hidden="true"></div>
    <div class="glow-spot spot-3" aria-hidden="true"></div>
    <div class="blur-band" aria-hidden="true"></div>

    <main class="card" role="main" aria-live="polite">
        <div class="row">
            <div class="left">
                <h1 class="title">Deret Fibonacci</h1>
                <p class="subtitle">Versi rekursif — cocok untuk belajar konsep rekursi. Ingat: rekursif lambat untuk n besar.</p>

                <form method="POST" novalidate>
                    <input type="number" name="jumlah" min="1" max="60" value="<?= htmlspecialchars($jumlah) ?>" placeholder="Masukkan jumlah (contoh: 10)" aria-label="Masukkan jumlah">
                    <button type="submit" name="generate" aria-label="Tampilkan deret">Tampilkan</button>
                </form>

                <?php if ($error) : ?>
                    <div class="error" role="status"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="meta">
                    Catatan: Implementasi rekursif penuh (plain recursion) memiliki kompleksitas eksponensial. Untuk jumlah besar gunakan memoization atau iteratif.
                </div>
            </div>

            <div>
                <div class="tag" aria-hidden="true">REKURSIF</div>
            </div>
        </div>

        <?php if (!empty($hasil)) : ?>
            <div class="output" role="region" aria-label="Hasil deret">
                <div class="list"><?= implode(', ', $hasil) ?></div>
            </div>
        <?php endif; ?>

        <footer class="note">Tip: Untuk angka lebih besar dari 40, pertimbangkan versi iteratif atau memoization untuk performa lebih baik.</footer>
    </main>
</body>
</html>
