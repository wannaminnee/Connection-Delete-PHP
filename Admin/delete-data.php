<?php
include "../Config/Connection.php";
$id = $_GET['id'];
$query = "DELETE FROM data_mhs where id_mhs = '$id'";
mysqli_query($conn, $query);

echo "<script>
    alert('Data Berhasil Dihapus!'); window . location = 'Mahasiswa.php'
    </script>";
