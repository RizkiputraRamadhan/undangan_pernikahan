<?php
include 'koneksi.php';

if ($conn) {
    echo "Koneksi berhasil ke database: <b>" . $db . "</b>";
} else {
    echo "Koneksi gagal!";
}
?>
