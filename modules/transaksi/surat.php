<?php

require_once '../../config/database.php';

$id_transaksi = $_GET['surat'];

$query = "SELECT surat FROM transaksi WHERE id_transaksi = '$id_transaksi'";
$getData = mysqli_query($mysqli, $query);

$data = mysqli_fetch_assoc($getData);

?>

<iframe src="./file_surat/<?= $data['surat'] ?>" width="100%" height="100%"></iframe>