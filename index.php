<!DOCTYPE html>
<html lang="en">
  <?php
    include('koneksi.php');
    $setting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM setting WHERE id = 1"));
  ?>
  <?php include('Components/header.php') ?>
  <?php include('Components/body.php') ?>
  <?php include('Components/script.php') ?>
</html>