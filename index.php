<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujikom Keysha - Suara Siswa Kawaii Version ✨</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    
    <style>
        /* --- CSS SAKTI BIAR SUPER RAME --- */
        
        /* 1. Ganti Cursor jadi Hati Pink */
        html {
            cursor: url('https://cur.cursors-4u.net/symbols/sym-6/sym543.cur'), auto !important;
        }
        input, button, select, textarea, a {
            cursor: url('https://cur.cursors-4u.net/symbols/sym-6/sym543.cur'), pointer !important;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Fredoka', sans-serif;
            font-weight: 700;
            /* Background Berjalan Rame */
            background: linear-gradient(135deg, #ffafbd 0%, #ffc3a0 25%, #ffafbd 50%, #ffc3a0 75%, #ffafbd 100%);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* 2. Efek "Salju Hati" Jatuh (Dekorasi Rame) */
        .hearts-falling {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }
        .heart {
            position: absolute;
            display: block;
            pointer-events: none;
            animation: heartFall linear infinite;
        }
        @keyframes heartFall {
            0% { transform: translateY(-100px) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(100vh) rotate(360deg); opacity: 0; }
        }

        /* 3. Kartu Login Extra Rounded, Frame Gelombang, Glow Pink */
        .card-keysha {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(5px);
            padding: 50px 30px;
            border-radius: 70px !important; /* Super Gembul */
            box-shadow: 0 30px 60px rgba(255, 77, 109, 0.6) !important, inset 0 0 15px rgba(255, 175, 189, 0.3);
            width: 390px;
            text-align: center;
            border: 15px solid transparent !important;
            /* Frame Bergelombang Putih */
            border-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><path d="M0,0v100h100V0H0z M95,95H5V5h90V95zM20,10c0,5.523,4.477,10,10,10s10-4.477,10-10H20z M20,20c0,5.523,4.477,10,10,10s10-4.477,10-10H20z M20,30c0,5.523,4.477,10,10,10s10-4.477,10-10H20z M20,40c0,5.523,4.477,10,10,10s10-4.477,10-10H20z M20,50c0,5.523,4.477,10,10,10s10-4.477,10-10H20z M20,60c0,5.523,4.477,10,10,10s10-4.477,10-10H20z M20,70c0,5.523,4.477,10,10,10s10-4.477,10-10H20z M20,80c0,5.523,4.477,10,10,10s10-4.477,10-10H20z M80,10c0,5.523-4.477,10-10,10s-10-4.477-10-10H80z M80,20c0,5.523-4.477,10-10,10s-10-4.477-10-10H80z M80,30c0,5.523-4.477,10-10,10s-10-4.477-10-10H80z M80,40c0,5.523-4.477,10-10,10s-10-4.477-10-10H80z M80,50c0,5.523-4.477,10-10,10s-10-4.477-10-10H80z M80,60c0,5.523-4.477,10-10,10s-10-4.477-10-10H80z M80,70c0,5.523-4.477,10-10,10s-10-4.477-10-10H80z M80,80c0,5.523-4.477,10-10,10s-10-4.477-10-10H80z" fill="white" fill-opacity="0.8"/></svg>') 15 stretch;
            position: relative;
            z-index: 10;
        }

        /* 4. Judul Chubby, Glow Pink, Pakai Font Bubblegum */
        h2 {
            font-family: 'Bubblegum Sans', cursive !important;
            color: #ff4d6d !important; /* Pink Tua Menyala */
            font-size: 38px;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 3px 3px 0 #fff, 0 0 10px rgba(255,77,109,0.7);
        }

        p {
            color: #ff85a1;
            font-weight: 700;
            margin-bottom: 30px;
            font-size: 14px;
            text-transform: capitalize;
        }

        /* 5. Input Marshmallow Gembul */
        input {
            width: 100%;
            padding: 20px;
            margin: 12px 0;
            border: 6px solid #fff !important;
            border-radius: 40px !important; /* Extra Rounded */
            outline: none;
            font-family: 'Fredoka', sans-serif;
            font-weight: 700;
            font-size: 16px;
            background: rgba(255, 245, 247, 0.8);
            box-shadow: inset 0 5px 10px rgba(0,0,0,0.05), 0 0 5px rgba(255,175,189,0.5);
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            color: #ff4d6d;
            text-align: center;
        }

        input:focus {
            border-color: #ff85a1 !important;
            background: #ffffff;
            transform: scale(1.05) translateY(-5px);
            box-shadow: 0 10px 20px rgba(255, 133, 161, 0.3);
        }

        /* 6. Tombol Pink Glitter, Extra Rounded, Pop-up */
        .btn-pink {
            background: #ff4d6d !important;
            background: linear-gradient(45deg, #ff4d6d, #ff85a1, #ffc3a0) !important;
            background-size: 200% auto;
            color: white !important;
            border: 4px solid #fff;
            padding: 20px;
            width: 100%;
            border-radius: 60px !important;
            font-family: 'Fredoka', sans-serif;
            font-weight: 700;
            font-size: 22px;
            cursor: pointer;
            box-shadow: 0 15px 30px rgba(255, 77, 109, 0.5), 0 0 10px rgba(255, 255, 255, 0.5);
            margin-top: 20px;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .btn-pink:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 20px 40px rgba(255, 77, 109, 0.8), 0 0 15px rgba(255, 255, 255, 0.8);
            background-position: right center;
        }

        /* 7. Dekorasi Tambahan Rame-rame di sekeliling kartu */
        .hiasan-keysha {
            position: absolute;
            font-size: 50px;
            pointer-events: none;
            z-index: 5;
            animation: goyang-keysha 4s infinite ease-in-out;
        }

        @keyframes goyang-keysha {
            0%, 100% { transform: rotate(0deg) translateY(0); }
            50% { transform: rotate(15deg) translateY(-25px); }
        }
    </style>
</head>
<body>

    <div class="hearts-falling">
        <span class="heart" style="left:10%; animation-duration: 5s; font-size: 20px;">💖</span>
        <span class="heart" style="left:20%; animation-duration: 7s; font-size: 25px;">🎀</span>
        <span class="heart" style="left:30%; animation-duration: 4s; font-size: 15px;">🌸</span>
        <span class="heart" style="left:40%; animation-duration: 6s; font-size: 20px;">🍓</span>
        <span class="heart" style="left:50%; animation-duration: 5s; font-size: 25px;">💖</span>
        <span class="heart" style="left:60%; animation-duration: 7s; font-size: 15px;">🎀</span>
        <span class="heart" style="left:70%; animation-duration: 4s; font-size: 20px;">🌸</span>
        <span class="heart" style="left:80%; animation-duration: 6s; font-size: 25px;">🍓</span>
        <span class="heart" style="left:90%; animation-duration: 5s; font-size: 20px;">💖</span>
    </div>

    <div class="hiasan-keysha" style="top: 15%; left: 15%; animation-delay: 0s;">🌸</div>
    <div class="hiasan-keysha" style="bottom: 20%; left: 25%; animation-delay: 0.5s;">🍓</div>
    <div class="hiasan-keysha" style="top: 25%; right: 20%; animation-delay: 1s;">🎀</div>
    <div class="hiasan-keysha" style="bottom: 15%; right: 15%; animation-delay: 1.5s;">🍮</div>

    <div class="card-keysha">
        <img src="https://media.tenor.com/yF9W04F8I3MAAAAi/hello-kitty-bow.gif" alt="Keysha Cute GIF" style="width: 80px; margin-bottom: 10px;">
        
        <h2>Siswa Login</h2>
        <p>Ayo masuk ke Dunia Pink Ujikom Keysha! ✨ strawberry 🍓 milk 🥛</p>
        
        <form action="cek_login.php" method="POST">
            <input type="text" name="nisn" placeholder="👤 Masukkan NISN Kamu..." required>
            <input type="password" name="password" placeholder="🔒 Password Rahasia..." required>
            <button type="submit" class="btn-pink">Masuk & Bersinar ✨💖</button>
        </form>
        
        <div style="margin-top: 30px; font-size: 11px; color: #ffafbd; border-top: 2px dashed #ffdde1; padding-top: 15px;">
            Hati-hati ya, jangan lupa aspirasimu! &copy; 2026 Ujikom Keysha 🍓 milky 🥛 way 💖
        </div>
    </div>

</body>
</html>