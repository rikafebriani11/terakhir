<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>formulir pengaduan</title>

    <style>
        body {
            font-family: arial, sans-serif;
            background-color: #f2f5f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background-color: #ffffff;
            padding: 25px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            font-size: 14px;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #7daea3;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #7daea3;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background-color: #6a9c91;
        }

        
    </style>
</head>
<body>

    <div class="form-container">
        <h2>halaman formulir</h2>

        <form action="proses-pengaduan.php" method="POST">
            <label>nis</label>
            <input type="text" name="NIS">

            <br><br>

            <label>kategori</label>
            <input type="text" name="kategori">

            <br><br>

            <label>lokasi</label>
            <input type="text" name="Lokasi">

            <br><br>

            
            <label class="ket">keterangan</label>
            <input type="text" name="keterangan">

            <br><br>

            <button type="submit">kirim</button>
        </form>
    </div>

</body>
</html>