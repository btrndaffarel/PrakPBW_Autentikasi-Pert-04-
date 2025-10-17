<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Kontak</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f6fa;
            color: #333;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #2c3e50;
        }

        p {
            line-height: 1.6;
        }

        .info {
            margin-top: 20px;
        }

        .info p {
            margin: 8px 0;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Tambahan: tombol kembali biar rapi */
        .back-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            background-color: #007bff;
            color: white;
            padding: 10px 0;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }

        .back-link:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Kontak Kami</h1>
        <p>Silakan hubungi kami melalui informasi berikut.</p>

        <div class="info">
            <p><strong>Nama Perusahaan:</strong> PT. Pak Frangky</p>
            <p><strong>Email:</strong> <a href="mailto:betrandfrl@gmail.com">betrandfrl@gmail.com</a></p>
            <p><strong>Telepon:</strong> <a href="tel:082122021977">082122021977</a></p>
            <p><strong>Alamat:</strong> Jl. Mbak Yun No. 123, Jakarta Selatan</p>
            <p><strong>Jam Operasional:</strong> Senin – Jumat, 09:00 – 17:00</p>
        </div>

        <!-- Tombol kembali -->
        <a href="/" class="back-link">← Kembali ke Halaman Utama</a>
    </div>
</body>

</html>