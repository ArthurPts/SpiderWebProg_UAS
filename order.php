<?php
session_start();

if (isset($_SESSION['makanan']) && !empty($_SESSION['makanan'])) {
    $arrMakan = $_SESSION['makanan'];
} else {
    echo '<h1 style="text-align:center;">belum ada makanan yang di simpan</h1>';
    die();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="jq.js"></script>
</head>

<body>
    <div class="list">
        <?php $i = 0; foreach ($arrMakan as $item) { $i++;?>
            <div class="container">
                <div class="gambar">
                    <img src="<?php echo $item['url']; ?>" alt="">
                </div>
                <div class="isi">
                    <p class="title"><span class='nama'><?php echo $item['nama']; ?></span> </p>
                    <p>Rp. <span class='harga'><?php echo $item['harga']; ?></span></p>
                    <button>Tambah</button>
                </div>
            </div>
        <?php } ?>
    </div>

    <div class="bill">
        <div id='items'>
            <h2>Pilihanku: </h2>
        </div>
        <div>
            <h4>TOTAL: Rp. <span class="total">0</span> </h4>
        </div>
    </div>

</body>
</html>