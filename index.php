<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Upload File</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2ff; }
    </style>
</head>
<body>
    <h1>Data Mahasiswa</h1>
    <a href="tambah.php">+ Tambah Mahasiswa</a>
    <br><br>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama_mahasiswa</th>
                <th>Kelas</th>
                <th>Status-kehadiran</th>
                <th>Bukti_foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM absensi_ukri ORDER BY id ASC";
            $result = mysqli_query($koneksi, $query);
            $no = 1;
            while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $no; ?></td>
                <td><?php echo htmlspecialchars($row['nama_mahasiswa']); ?></td>
                <td><?php echo htmlspecialchars($row['npm']); ?></td>
                <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                <td><?php echo htmlspecialchars($row['status_kehadiran']); ?></td>


                <td style="text-align: center;">
                    <img src="bukti_foto/<?php echo $row['bukti_foto']; ?>" style="width: 80px;">
                </td>
                <td>
                    <a href="detail.php?id=<?php echo $row['id']; ?>">Detail</a> | 
                    
                    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
                    <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
                </td>
            </tr>
            <?php
                $no++;
            }
            ?>
        </tbody>
    </table>
</body>
</html>