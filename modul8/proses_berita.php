<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Berita</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f4f4f9;
            color: #333;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: #1b5e20;
            margin-bottom: 24px;
        }
        .berita-card {
            background: #ffffff;
            border-left: 5px solid #4CAF50;
            border-radius: 8px;
            padding: 18px 20px;
            margin-bottom: 18px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
        }
        .berita-badge {
            display: inline-block;
            background: #e8f5e9;
            color: #2e7d32;
            font-weight: bold;
            font-size: 13px;
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 10px;
        }
        .berita-judul {
            font-size: 20px;
            font-weight: bold;
            color: #1e293b;
            margin: 4px 0 12px;
        }
        .berita-isi {
            color: #475569;
            line-height: 1.6;
            background: #f8fafc;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }
        .empty-msg {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            padding: 14px;
            border-radius: 6px;
            text-align: center;
        }
        .btn-kembali {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 18px;
            background: #4CAF50;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }
        .btn-kembali:hover {
            background: #388e3c;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $judulBerita = $_POST['judul'] ?? [];
            $kontenBerita = $_POST['konten'] ?? [];

            if (!empty($judulBerita) && !empty($kontenBerita)) {
                echo "<h1>Daftar Berita</h1>";
                for ($i = 0; $i < count($judulBerita); $i++) {
                    echo "<div class='berita-card'>";
                    echo "<span class='berita-badge'>Berita " . ($i + 1) . "</span>";
                    echo "<div class='berita-judul'>" . htmlspecialchars($judulBerita[$i]) . "</div>";
                    echo "<div class='berita-isi'>" . nl2br(htmlspecialchars($kontenBerita[$i])) . "</div>";
                    echo "</div>";
                }
            } else {
                echo "<div class='empty-msg'>Tidak ada data berita yang diisi.</div>";
            }
        }
        ?>
        <a href="formberita.php" class="btn-kembali">Kembali ke Form</a>
    </div>
</body>
</html>