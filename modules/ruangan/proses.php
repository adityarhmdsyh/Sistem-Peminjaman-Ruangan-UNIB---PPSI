<?php
session_start();

// Panggil koneksi database.php untuk koneksi database
require_once "../../config/database.php";

// fungsi untuk pengecekan status login user 
// jika user belum login, alihkan ke halaman login dan tampilkan pesan = 1
if (empty($_SESSION['username']) && empty($_SESSION['password'])) {
    echo "<meta http-equiv='refresh' content='0; url=index.php?alert=1'>";
}
// jika user sudah login, maka jalankan perintah untuk insert, update, dan delete
else {
    if ($_GET['act'] == 'insert') {
        if (isset($_POST['simpan'])) {
            define('ROOT_DIRECTORY', realpath(dirname(__FILE__)));
            // ambil data hasil submit dari form
            $files = $_FILES['foto'];
            $file_name = date("dhi") . mt_rand(1, 100) . '_' . basename($files['name']);
            $file_dir = ROOT_DIRECTORY . "/foto/" . $file_name;

            $ruangan      = mysqli_real_escape_string($mysqli, trim($_POST['nama_ruangan']));
            $jenis = mysqli_real_escape_string($mysqli, trim($_POST['jenis']));
            $kapasitas = mysqli_real_escape_string($mysqli, trim($_POST['kapasitas']));
            $fasilitas = mysqli_real_escape_string($mysqli, trim($_POST['fasilitas']));


            // var_dump($file_dir);
            // die;
            move_uploaded_file($files['tmp_name'], $file_dir);

            // perintah query untuk menyimpan data ke tabel paket
            $query = mysqli_query($mysqli, "INSERT INTO ruangan(nama_ruangan,jenis,kapasitas,fasilitas, foto)
                                            VALUES('$ruangan','$jenis','$kapasitas','$fasilitas', '$file_name')")
                or die('Ada kesalahan pada query insert : ' . mysqli_error($mysqli));

            // cek query
            if ($query) {
                // jika berhasil tampilkan pesan berhasil simpan data
                header("location: ../../main.php?module=ruangan&alert=1");
            }
        }
    } elseif ($_GET['act'] == 'update') {
        if (isset($_POST['simpan'])) {
            if (isset($_POST['idruangan'])) {
                // ambil data hasil submit dari form
                $id_paket        = mysqli_real_escape_string($mysqli, trim($_POST['idruangan']));
                $ruangan       = mysqli_real_escape_string($mysqli, trim($_POST['ruangan']));
                $jenis         = mysqli_real_escape_string($mysqli, trim($_POST['jenis']));
                $kapasitas     = mysqli_real_escape_string($mysqli, trim($_POST['kapasitas']));
                $fasilitas     = mysqli_real_escape_string($mysqli, trim($_POST['fasilitas']));

                // perintah query untuk mengubah data pada tabel paket
                $query = mysqli_query($mysqli, "UPDATE ruangan SET nama_ruangan      = '$ruangan',
                                                                    jenis            = '$jenis',
                                                                    kapasitas        = '$kapasitas',
                                                                    fasilitas = '$fasilitas'
                                                              WHERE id        = '$id_paket'")
                    or die('Ada kesalahan pada query update : ' . mysqli_error($mysqli));

                // cek query
                if ($query) {
                    // jika berhasil tampilkan pesan berhasil update data
                    header("location: ../../main.php?module=ruangan&alert=2");
                }
            }
        }
    } elseif ($_GET['act'] == 'delete') {
        if (isset($_GET['id'])) {
            $id_paket = $_GET['id'];

            // perintah query untuk menghapus data pada tabel paket
            $query = mysqli_query($mysqli, "DELETE FROM ruangan WHERE id='$id_paket'")
                or die('Ada kesalahan pada query delete : ' . mysqli_error($mysqli));

            // cek hasil query
            if ($query) {
                // jika berhasil tampilkan pesan berhasil delete data
                header("location: ../../main.php?module=ruangan&alert=3");
            }
        }
    }
}