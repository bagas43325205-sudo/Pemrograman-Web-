<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        include 'config.php';
        $db = new Database();
        if(isset($_GET['id'])){
            $kode_peminjam = $_GET['id'];
            $data_peminjam = $db->kode_peminjam($kode_peminjam);
            if (empty($data_peminjam)) {
                header('Location: tampilkan_data_peminjam.php');
                exit;
            }

        } else {
            header('Location: tampilkan_data_peminjam.php');
            exit;
        }
    ?>
    <h3>Edit Data Peminjam</h3>
    <form action="simpan_edit_data_peminjam.php" method="POST">
        <input type="hidden" name="kode_peminjam" value="<?php echo $data_peminjam[0]['kode_peminjam'];?>"/>
        <table>
        <tr>
            <td>Kode Peminjam</td>
            <td><input type="text" value="<?php echo htmlspecialchars($data_peminjam[0]['kode_peminjam']);?>" disabled></td>
        </tr>
        <tr>
            <td>Nama Peminjam</td>
            <td><input type="text" name="nama_peminjam" value="<?php echo $data_peminjam[0]['nama_peminjam'];?>"></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>
                <select name="jenis_kelamin">
                    <?php
                        foreach($db->tampil_data_jenis_kelamin() as $jk){
                            $selected = $jk['kode_jk'] == $data_peminjam[0]['jenis_kelamin'] ? ' selected' : '';
                            echo "<option value='".htmlspecialchars($jk['kode_jk'])."'".$selected.">".htmlspecialchars($jk['keterangan_jk'])."</option>";
                        }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Tanggal Lahir</td>
            <td><input type="date" name="tanggal_lahir" value="<?php echo $data_peminjam[0]['tanggal_lahir'];?>"></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><textarea name="alamat" cols="30" rows="10"><?php echo $data_peminjam[0]['alamat'];?></textarea></td>
        </tr>
        <tr>
            <td>Pekerjaan</td>
            <td><input type="text" name="pekerjaan" value="<?php echo $data_peminjam[0]['pekerjaan'];?>"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Simpan"></td>
        </tr>
    </table>
    </form>
</body>
</html>