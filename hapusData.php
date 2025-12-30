<?php
  require "koneksi.php";
  $id=$_GET["kode"];
  $sqlb="delete from mhs where id=$sid";
  mysqli_query($koneksi,$sqlb);
  header("location:tampilDataMhs.php");
?>