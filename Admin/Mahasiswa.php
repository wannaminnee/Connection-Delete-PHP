<?php
require "../Config/Connection.php";

$datas = mysqli_query($conn, "SELECT * FROM data_mhs");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Data Mahasiswa</h1>
    <div>
        <button>Tambah Data</button>
    </div>

    <table border="2">
        <thead>
            <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama</th>
                <th>Nomor Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($datas as $data) {
            ?>
                <tr>
                    <td><?= $no++ ?>.</td>
                    <td><?= $data['npm'] ?></td>
                    <td><?= $data['nama'] ?></td>
                    <td><?= $data['no_telepon'] ?></td>
                    <td>
                        <button>Edit</button>
                        <button>
                            <a href="delete-data.php?id=<?= $data['id'] ?>">Hapus</a>
                        </button>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>

</html>