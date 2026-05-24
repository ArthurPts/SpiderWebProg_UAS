<?php
session_start();

if (isset($_POST['btnSubmit'])) {
    $kodeMkn = $_POST['kodeMkn'];
    $namaMkn = $_POST['namaMkn'];
    $hargaMkn = $_POST['hargaMkn'];
    $pathAkses = $_POST['fotoMkn'];
    $_SESSION['makanan'][] = [
        'kode' => $kodeMkn,
        'nama' => $namaMkn,
        'harga' => $hargaMkn,
        'url' => $pathAkses
    ];
    echo "<script>
        alert('Data berhasil disimpan!');
        window.location.href = 'index.php';
    </script>";
    
} else {
    echo "<script>
        alert('Tidak bisa mengakses halaman ini!');
        window.location.href = 'index.php';
    </script>";
}



?>