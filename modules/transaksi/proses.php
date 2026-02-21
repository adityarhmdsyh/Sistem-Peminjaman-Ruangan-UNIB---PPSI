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
            // ambil data hasil submit dari form
            $id_transaksi      = mysqli_real_escape_string($mysqli, trim($_POST['id_transaksi']));

            $t_transaksi       = mysqli_real_escape_string($mysqli, trim($_POST['tanggal']));
            $exp               = explode('-', $t_transaksi);
            $tanggal_transaksi = $exp[2] . "-" . $exp[1] . "-" . $exp[0];

            $nama    = mysqli_real_escape_string($mysqli, trim($_POST['nama']));
            $npm_nip = mysqli_real_escape_string($mysqli, trim($_POST['npm_nip']));
            $prodi = mysqli_real_escape_string($mysqli, trim($_POST['prodi']));
            $telp = mysqli_real_escape_string($mysqli, trim($_POST['telp']));
            $kegiatan = mysqli_real_escape_string($mysqli, trim($_POST['kegiatan']));
            $mulai =  mysqli_real_escape_string($mysqli, trim($_POST['mulai']));
            $selesai =  mysqli_real_escape_string($mysqli, trim($_POST['selesai']));
            $ruangan             = mysqli_real_escape_string($mysqli, trim($_POST['ruangan']));

            // upload file
            define('ROOT_DIRECTORY', realpath(dirname(__FILE__)));

            $directory = ROOT_DIRECTORY . "/file_surat/";
            $file_name = date('dhi') . '_' . mt_rand(0, 100) . $_FILES['surat']['name'];
            $tmp_name = $_FILES['surat']['tmp_name'];
            $uploadOk = true;

            if ($uploadOk) {
                move_uploaded_file($tmp_name, $directory . $file_name);
            }

            // perintah query untuk menyimpan data ke tabel transaksi
            $query = mysqli_query($mysqli, "INSERT INTO transaksi(id_transaksi,tanggal,nama,npm_nip,prodi,telp,kegiatan,mulai,selesai,ruangan,surat)
                                            VALUES('$id_transaksi','$tanggal_transaksi','$nama','$npm_nip','$prodi', '$telp','$kegiatan','$mulai','$selesai','$ruangan','$file_name')")
                or die('Ada kesalahan pada query insert : ' . mysqli_error($mysqli));

            // cek query
            if ($query) {
                // jika berhasil tampilkan pesan berhasil simpan data
                header("location: ../../main.php?module=histori&alert=1");
            }
        }
    } elseif ($_GET['act'] == 'update') {
        if (isset($_POST['simpan'])) {
            if (isset($_GET['id'])) {
                // ambil data hasil submit dari form
                $id_transaksi      = mysqli_real_escape_string($mysqli, trim($_GET['id']));

                // $t_transaksi       = mysqli_real_escape_string($mysqli, trim($_POST['tanggal']));
                // $exp               = explode('-', $t_transaksi);
                // $tanggal_transaksi = $exp[2] . "-" . $exp[1] . "-" . $exp[0];

                // $nama               = mysqli_real_escape_string($mysqli, trim($_POST['nama']));
                // $npm_nip = mysqli_real_escape_string($mysqli, trim($_POST['npm_nip']));
                // $prodi = mysqli_real_escape_string($mysqli, trim($_POST['prodi']));
                // $telp = mysqli_real_escape_string($mysqli, trim($_POST['telp']));
                // $kegiatan = mysqli_real_escape_string($mysqli, trim($_POST['kegiatan']));
                // $mulai              =  mysqli_real_escape_string($mysqli, trim($_POST['mulai']));
                // $selesai           =  mysqli_real_escape_string($mysqli, trim($_POST['selesai']));
                // $ruangan             = mysqli_real_escape_string($mysqli, trim($_POST['ruangan']));
                // $status             = mysqli_real_escape_string($mysqli, trim($_POST['status']));

                // perintah query untuk mengubah data pada tabel transaksi
                $query = mysqli_query($mysqli, "UPDATE transaksi SET 
                -- tanggal             = '$tanggal_transaksi',
                --                                                         nama      = '$nama',
                --                                                         npm_nip = '$npm_nip',
                --                                                         prodi = '$prodi',
                --                                                         telp = '$telp',
                --                                                         kegiatan = '$kegiatan',
                --                                                         ruangan = $ruangan,
                --                                                         mulai   = '$mulai',
                --                                                         selesai  = '$selesai',
                --                                                         surat = '$file_name',
                                                                        status = 'Selesai'
                                                                  WHERE id_transaksi        = '$id_transaksi'")
                    or die('Ada kesalahan pada query update : ' . mysqli_error($mysqli));

                // cek query
                if ($query) {
                    // jika berhasil tampilkan pesan berhasil update data
                    header("location: ../../main.php?module=booking&alert=2");
                }
            }
        }
    } elseif ($_GET['act'] == 'delete') {
        if (isset($_GET['id'])) {
            $id_transaksi = $_GET['id'];

            // perintah query untuk menghapus data pada tabel transaksi
            $query = mysqli_query($mysqli, "DELETE FROM transaksi WHERE id_transaksi='$id_transaksi'")
                or die('Ada kesalahan pada query delete : ' . mysqli_error($mysqli));

            // cek hasil query
            if ($query) {
                // jika berhasil tampilkan pesan berhasil delete data
                header("location: ../../main.php?module=booking&alert=3");
            }
        }
    }
}