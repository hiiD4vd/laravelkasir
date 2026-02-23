<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sudah Pintar</title>
    <style>
        /* Importing Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Montserrat:wght@900&display=swap');

        /* Global Body Styling */
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: url('assets/images/duit.gif') no-repeat center center/cover;
            color: #ffffff;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            overflow: hidden;
            padding-left: 50px;
        }

        /* Main Container */
        .main-container {
            text-align: left;
            max-width: 800px;
            width: 90%;
        }

        .main-container h1 {
            font-size: 96px;
            font-weight: 900;
            font-family: 'Montserrat', sans-serif;
            color: #64ffda; /* Warna hijau neon */
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 5px;
        }

        .main-container p {
            font-size: 20px;
            font-weight: 400;
            line-height: 1.6;
            color: rgba(176, 190, 197, 0.8); /* Warna teks abu-abu muda */
            margin-bottom: 20px;
        }

        .main-container .instruction {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9); /* Warna teks putih transparan */
            margin-bottom: 15px;
        }

        .buttons {
            display: flex;
            justify-content: flex-start;
            gap: 20px;
            margin-top: 10px;
        }

        /* Tombol dengan animasi dari Uiverse */
        .button {
            all: unset;
            display: flex;
            align-items: center;
            position: relative;
            padding: 0.6em 2em;
            border: mediumspringgreen solid 0.15em;
            border-radius: 0.25em;
            color: mediumspringgreen; /* Warna teks hijau neon */
            font-size: 1.5em;
            font-weight: 600;
            cursor: pointer;
            overflow: hidden;
            transition: border 300ms, color 300ms;
            user-select: none;
        }

        .button p {
            z-index: 1;
        }

        .button:hover {
            color: #212121; /* Warna teks hitam saat hover */
        }

        .button:active {
            border-color: teal; /* Warna border saat aktif */
        }

        .button::after,
        .button::before {
            content: "";
            position: absolute;
            width: 9em;
            aspect-ratio: 1;
            background: mediumspringgreen; /* Warna hijau neon */
            opacity: 50%;
            border-radius: 50%;
            transition: transform 500ms, background 300ms;
        }

        .button::before {
            left: 0;
            transform: translateX(-8em);
        }

        .button::after {
            right: 0;
            transform: translateX(8em);
        }

        .button:hover:before {
            transform: translateX(-1em);
        }

        .button:hover:after {
            transform: translateX(1em);
        }

        .button:active:before,
        .button:active:after {
            background: teal; /* Warna hijau tua saat aktif */
        }

        /* Footer */
        .footer {
            position: absolute;
            bottom: 20px;
            left: 50px;
            color: rgba(176, 190, 197, 0.8); /* Warna teks abu-abu muda */
            font-size: 14px;
        }

        @media (max-width: 768px) {
            body {
                padding-left: 20px;
            }

            .main-container h1 {
                font-size: 64px;
            }

            .main-container p {
                font-size: 18px;
            }

            .button {
                padding: 12px 30px;
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <h1>SUDAH PINTAR</h1>
        <p class="instruction">Selamat datang di project web kami, <strong>Sudah Pintar</strong>, yang dirancang untuk
            menyelesaikan tugas akhir mata kuliah Pemrograman Web Lanjut.</p>
        <p class="instruction">Silakan login atau register untuk mulai menjelajahi fitur-fitur menarik dari aplikasi
            kami.</p>
        <div class="buttons">
            <a href="/login" class="button">Login</a>
            <a href="/register" class="button">Register</a>
        </div>
    </div>

    <footer class="footer">
        &copy; 2025 Sudah Pintar. All Rights Reserved.
    </footer>
</body>

</html>