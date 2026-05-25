<?php
session_start();
include 'koneksi.php';
if($_SESSION['status'] != "login_siswa"){
    header("location:index.php?pesan=belum_login");
}
$nisn = $_SESSION['nisn'];
$nama = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Cantik - <?= $nama ?> ✨</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <style>
        /* --- CSS SUPER RAME & GEMES --- */
        html { cursor: url('https://cur.cursors-4u.net/symbols/sym-6/sym543.cur'), auto !important; }
        
        body {
            margin: 0;
            padding: 20px;
            font-family: 'Fredoka', sans-serif;
            background: linear-gradient(135deg, #ffafbd 0%, #ffc3a0 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Dekorasi Bunga Berjatuhan di Dashboard */
        .snow-container { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 0; }
        .snowflake { position: absolute; top: -10px; animation: fall linear infinite; color: white; font-size: 20px; }
        @keyframes fall { to { transform: translateY(105vh) rotate(360deg); } }

        .container-keysha {
            max-width: 1100px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        /* Header Melengkung & Glowing */
        .header-kawaii {
            background: rgba(255, 255, 255, 0.9);
            padding: 25px 40px;
            border-radius: 40px;
            border: 6px solid #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 15px 30px rgba(255, 77, 109, 0.2);
            margin-bottom: 30px;
        }

        .header-kawaii h2 {
            font-family: 'Bubblegum Sans', cursive;
            color: #ff4d6d;
            margin: 0;
            font-size: 30px;
            text-shadow: 2px 2px #fff;
        }

        /* Grid Layout */
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1.8fr;
            gap: 25px;
        }

        /* Box Form & Tabel */
        .box-gemes {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 50px;
            border: 8px solid #fff;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(255, 77, 109, 0.25);
            position: relative;
        }

        h4 { font-family: 'Bubblegum Sans', cursive; color: #ff7086; font-size: 24px; margin-top: 0; }

        /* Input & Select Marshmallow */
        input, select, textarea {
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
            border: 4px solid #ffdde1;
            border-radius: 25px;
            outline: none;
            font-family: 'Fredoka', sans-serif;
            font-weight: 700;
            background: #fff5f7;
            transition: 0.3s;
        }

        input:focus, textarea:focus { border-color: #ff4d6d; background: #fff; transform: scale(1.02); }

        /* Tombol Pink Glitter */
        .btn-kirim {
            background: linear-gradient(45deg, #ff4d6d, #ff85a1);
            color: white;
            border: 4px solid #fff;
            padding: 15px;
            width: 100%;
            border-radius: 50px;
            font-family: 'Fredoka', sans-serif;
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0 8px 15px rgba(255, 77, 109, 0.4);
            transition: 0.3s;
        }

        .btn-kirim:hover { transform: translateY(-5px) rotate(-1deg); box-shadow: 0 12px 25px rgba(255, 77, 109, 0.6); }

        /* Tabel Warna-warni */
        table { width: 100%; border-spacing: 0 10px; }
        th { color: #ff4d6d; padding: 10px; font-size: 14px; }
        td { 
            background: white; 
            padding: 15px; 
            border: 3px solid #ffdde1; 
            text-align: center;
            font-size: 13px;
        }
        td:first-child { border-radius: 20px 0 0 20px; }
        td:last-child { border-radius: 0 20px 20px 0; }

        /* Badge Status Bulat-bulat */
        .badge {
            padding: 8px 15px;
            border-radius: 50px;
            font-weight: bold;
            color: white;
            font-size: 11px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .menunggu { background: #ffd166; }
        .proses { background: #06d6a0; }
        .selesai { background: #118ab2; }

        .btn-logout {
            background: #ff4d6d;
            color: white;
            text-decoration: none;
            padding: 10px 25px;
            border-radius: 50px;
            border: 3px solid #fff;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-logout:hover { background: #ff85a1; transform: rotate(5deg); }

        /* Ikon GIF Melayang di Pojok */
        .cat-dance { position: absolute; bottom: -20px; right: -20px; width: 100px; z-index: 100; }
    </style>
</head>
<body>

<div class="snow-container" id="snow"></div>

<div class="container-keysha">
    <div class="header-kawaii">
        <h2>🌸 Halo, <?= $nama ?>! ✨</h2>
        <a href="logout.php" class="btn-logout">Kabur Dulu 👋</a>
    </div>

    <div class="main-content">
        <div class="box-gemes">
            <img src="https://media.tenor.com/7S8fC6Ias2cAAAAi/cat-vibe.gif" class="cat-dance">
            <h4>Lapor Sarana 📝</h4>
            <form action="simpan_aspirasi.php" method="POST" enctype="multipart/form-data">
                <select name="id_kategori" required>
                    <option value="">Pilih Kategori...</option>
                    <?php
                    $kat = mysqli_query($conn, "SELECT * FROM kategori");
                    while($k = mysqli_fetch_array($kat)){
                        echo "<option value='".$k['id_kategori']."'>".$k['nama_kategori']."</option>";
                    }
                    ?>
                </select>
                <textarea name="laporan" rows="4" placeholder="Ceritakan keluhanmu dengan manis... 🍓" required></textarea>
                <p style="font-size: 11px; color: #ff85a1; margin: 0 0 5px 10px;">Lampiran Foto (Opsional):</p>
                <input type="file" name="foto">
                <button type="submit" class="btn-kirim">Kirim Aduan 💖</button>
            </form>
        </div>

        <div class="box-gemes">
            <h4>Riwayat Aduanmu ☁️</h4>
            <table>
                <thead>
                    <tr>
                        <th>TANGGAL</th>
                        <th>ISI LAPORAN</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM aspirasi WHERE nisn='$nisn' ORDER BY id_aspirasi DESC");
                    if(mysqli_num_rows($query) == 0){
                        echo "<tr><td colspan='3'>Belum ada laporan, ayo buat satu! 🎀</td></tr>";
                    }
                    while($d = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><b><?= date('d/m/y', strtotime($d['tgl_pengaduan'])) ?></b></td>
                        <td><?= substr($d['laporan'], 0, 25) ?>...</td>
                        <td><span class="badge <?= $d['status'] ?>"><?= $d['status'] ?></span></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Script buat bikin bunga berjatuhan biar RAME!
    const snowContainer = document.getElementById('snow');
    const flowers = ['🌸', '🍓', '✨', '💖', '☁️'];
    function createSnowflake() {
        const flake = document.createElement('div');
        flake.classList.add('snowflake');
        flake.innerText = flowers[Math.floor(Math.random() * flowers.length)];
        flake.style.left = Math.random() * 100 + 'vw';
        flake.style.animationDuration = Math.random() * 3 + 2 + 's';
        flake.style.opacity = Math.random();
        snowContainer.appendChild(flake);
        setTimeout(() => { flake.remove(); }, 5000);
    }
    setInterval(createSnowflake, 300);
</script>

</body>
</html>