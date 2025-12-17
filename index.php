<?php
// index.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan KTP - Disdukcapil Tangerang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar .title {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar .nav-links {
            display: flex;
            gap: 10px;
        }

        .navbar a {
            color: #667eea;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .navbar a:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .container {
            flex: 1;
            margin: 50px auto;
            width: 90%;
            max-width: 1000px;
            padding: 20px;
        }

        .hero-card {
            background: white;
            padding: 60px 50px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        h1 {
            color: #333;
            font-size: 36px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .subtitle {
            color: #666;
            font-size: 18px;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }

        .feature-card {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 20px;
        }

        .feature-card p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }

        .cta-button {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            margin: 20px 0;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .credit-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            border-radius: 15px;
            margin-top: 30px;
            text-align: center;
            color: white;
        }

        .credit-section h3 {
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: 500;
            opacity: 0.9;
        }

        .credit-section .name {
            font-size: 32px;
            font-weight: 700;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .footer {
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            text-align: center;
            color: #666;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }

        .footer p {
            margin: 5px 0;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 20px;
                gap: 15px;
            }

            .navbar .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero-card {
                padding: 40px 30px;
            }

            h1 {
                font-size: 28px;
            }

            .subtitle {
                font-size: 16px;
            }

            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="title">🏛️ Disdukcapil Tangerang</div>
    <div class="nav-links">
        <a href="index.php">🏠 Home</a>
        <a href="daftar.php">📝 Daftar</a>
        <a href="#">⚙️ Pengurusan</a>
        <a href="#">🖨️ Cetak Hasil</a>
    </div>
</div>

<div class="container">
    <div class="hero-card">
        <div class="hero-icon">🆔</div>
        
        <h1>Sistem Pengajuan Pembuatan KTP</h1>
        <p class="subtitle">
            Selamat datang di sistem pembuatan KTP secara online.<br>
            Proses cepat, mudah, dan transparan untuk pelayanan terbaik.
        </p>

        <a href="daftar.php" class="cta-button">Mulai Pendaftaran →</a>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Proses Cepat</h3>
                <p>Pengajuan KTP dapat dilakukan dengan cepat dan efisien</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Aman & Terpercaya</h3>
                <p>Data Anda terjaga dengan sistem keamanan terbaik</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Online 24/7</h3>
                <p>Akses sistem kapan saja dan dimana saja</p>
            </div>
        </div>

        <div class="credit-section">
            <h3>Dikembangkan Oleh:</h3>
            <p class="name">Tri Puji Antoro</p>
        </div>
    </div>
</div>

<div class="footer">
    <p><strong>&copy; 2025 - Sistem Pengajuan KTP</strong></p>
    <p>Dinas Kependudukan dan Pencatatan Sipil Kota Tangerang</p>
    <p>Semua Hak Dilindungi Saya <b>Tri Puji Antoro</b></p>
</div>

</body>
</html>