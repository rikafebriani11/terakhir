<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<style>
   body{
        background-color :white;
        height : 100vh;
        display : flex;
        justify-content: center;
        align-items: center;
    }
.container{
    width:100%;
    padding:20px;
}
.card{
    background-color: white;
    max-width:700px;
    margin:auto;
    padding:60px 30px;
    border-radius:10px;
    text-align: center;
    box-shadow: 0 4px 10px black;
    font-family: Arial, Helvetica, sans-serif;
}
.card h1{
    font-size: 32px;
    margin-bottom:50px;
}
.button-group{
    display:flex;
    justify-content: center;
    gap: 30px;
    flex-wrap:wrap;
}
.btn {
    text-decoration: none;
    padding: 15px 35px;
    border-radius: 8px;
    font-size: 18px;
    color:white;
    transition: 0.3s;
}
.btn-blue{
    background-color: #067dde;
}
.btn-biru{
    background-color: #067dde;
}
/* .btn:hover{
    transform: scale(1.05);
    opacity: 0.9;
} */


</style>
<div class="container">
    <div class="card">
        <h1>SELAMAT DADANG DI <br> WEBSITE PENGADUAN MUTU</h1>
        <br>
        <div class="button-group">
            <a href = "form-pengaduan.php" class="btn btn-blue">Buat Pengaduan</a>
            <a href = "cari-pengaduan.php" class="btn btn-biru">Cari Pengaduan</a>
        </div>
</div>
</div>
</body>
</html>