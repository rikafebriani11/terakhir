<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>pengaduan sarana sekolah</title>

    <!-- font awesome untuk icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: arial, sans-serif;
            background: #60adcb;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 360px;
            padding: 35px 30px 30px;
            background: #ffffff;
            border-radius: 160px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.15); 
            text-align: center;
        }

        .avatar {
            width: 85px;
            height: 85px;
            background: #0d7ae0;
            border-radius: 50%;
            margin: -75px auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            color: #fff;
            box-shadow: 0 12px 30px rgba(0,0,0,0.15); 
        }

        h2 {
            margin-bottom: 25px;
            font-size: 18px;
            text-transform: uppercase;
            color: #3f4f3f;
        }

        
        h1 {
            margin-bottom: 25px;
            font-size: 18px;
            text-transform: uppercase;
            color: #3f4f3f;
        }

        .input-group {
            display: flex;
            align-items: center;
            background: #f4f6f3;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #d2d8cf;
        }

        .input-group i {
            padding: 12px;
            color: #6b7f6a;
            min-width: 40px;
            text-align: center;
        }

        .input-group input {
            border: none;
            outline: none;
            padding: 12px;
            width: 100%;
            background: transparent;
            font-size: 14px;
        }

        button {
            width: 202px;
            padding: 12px;
            background: #0d68b8;
            border: none;
            border-radius: 8px;
            color: #fff; 
            font-size: 14px;
            cursor: pointer;
        }

        /* button:hover {
            background: #5a6e59;
        } */
    </style>
</head>
<body>

<div class="login-card">
    <div class="avatar">
        <i class="fa-solid fa-user"></i>
    </div>

    <h2>login</h2>
    <!-- <h1>Pengaduan Sarana Sekolah</h1> -->

    <form action="index.php">
        <div class="input-group">
            <i class="fa-solid fa-user"></i>
            <input type="text" placeholder="Nama Pengguna">
        </div>

        <div class="input-group">
            <i class="fa-solid fa-lock"></i>
            <input type="password" placeholder="password">
        </div>

        <!-- <a href="index.php"> -->
        <button type="submit">login</button>
    </form>
</div>

</body>
</html>