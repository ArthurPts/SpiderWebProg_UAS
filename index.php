<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="simpan.php" method="post" enctype="multipart/form-data">
        <label for="kodeMkn">Kode Makanan:</label>
        <input type="text" id="kodeMkn" name="kodeMkn" placeholder="NS001">
        <br>
        <br>
        <label for="namaMkn">Nama Makanan:</label>
        <input type="text" id="namaMkn" name="namaMkn" placeholder="nasi matang">
        <br>
        <br>
        <label for="hargaMkn">Harga Makanan:</label>
        <input type="text" id="hargaMkn" name="hargaMkn" placeholder="100000, 50000, dll">
        <br>
        <br>
        <label for="fotoMkn">Foto Makanan:</label>
        <input type="url" id="fotoMkn" name="fotoMkn" placeholder="https://yourURL.anything">
        <br>
        <br>
        <input type="submit" value="Simpan" name="btnSubmit">
    </form>
    <br>
    <a href="order.php"><button>Lihat Order</button></a>
</body>
</html>