<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengisian Berita</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #1717af;
        }
        h1 {
            text-align: center;
            color: #d9ff00ae;
        }
        form {
            max-width: 600px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 5px;
            border: 1px solid #43ca00;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            background: #4CAF50;
            color: white;
            padding: 10px;
            margin-top: 15px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            font-size: 16px;
        }
        button:hover {
            background: #45a049;
        }
        .error {
            color: red;
            font-size: 14px;
            display: block;
            margin-bottom: 10px;
        }
    </style>
    <script>
        function validateForm() {
            const jumlahBerita = 3;
            let isValid = true;

            for (let i = 1; i <= jumlahBerita; i++) {
                const judul = document.getElementById('judul_' + i);
                const konten = document.getElementById('konten_' + i);
                const eJ = document.getElementById('error_judul_' + i);
                const eK = document.getElementById('error_konten_' + i);

                if (judul.value.trim() === "") {
                    eJ.textContent = "Judul berita tidak boleh kosong.";
                    isValid = false;
                } else {
                    eJ.textContent = "";
                }

                if (konten.value.trim() === "") {
                    eK.textContent = "Konten berita tidak boleh kosong.";
                    isValid = false;
                } else {
                    eK.textContent = "";
                }
            }
            return isValid;
        }
    </script>
</head>
<body>

    <h1>Form Input Berita</h1>

    <form action="proses_berita.php" method="post" onsubmit="return validateForm();">
        <?php
        $jumlahBerita = 1;
        for ($i = 1; $i <= $jumlahBerita; $i++) {
            echo "<h3>Berita $i</h3>";
            echo "<label for='judul_$i'>Judul Berita:</label>";
            echo "<input type='text' id='judul_$i' name='judul[]'>";
            echo "<span id='error_judul_$i' class='error'></span>";

            echo "<label for='konten_$i'>Isi Berita:</label>";
            echo "<textarea id='konten_$i' name='konten[]' rows='4'></textarea>";
            echo "<span id='error_konten_$i' class='error'></span>";
        }
        ?>
        <button type="submit">Kirim Berita</button>
    </form>

</body>
</html>