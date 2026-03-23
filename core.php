<!DOCTYPE html>
<html lang="en">
  <?php
    include('koneksi.php');
    $setting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM setting WHERE id = 1"));
    $galeri_rows = mysqli_query($conn, "SELECT path FROM galeri ORDER BY urutan ASC");
    $galeri_list = [];
    while ($g = mysqli_fetch_assoc($galeri_rows)) $galeri_list[] = $g['path'];
  ?>
  <?php include('Components/header_core.php') ?>
  <?php include('Components/body_core.php') ?>
  <?php include('Components/script_core.php') ?>
</html>