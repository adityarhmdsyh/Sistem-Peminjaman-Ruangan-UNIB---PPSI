<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        <i class="fa fa-home icon-title"></i> Beranda
    </h1>
    <ol class="breadcrumb">
        <li><a href="?module=beranda"><i class="fa fa-home"></i> Beranda</a></li>
    </ol>
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-lg-12 col-xs-12">
            <div class="alert alert-info alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <p style="font-size:15px">
                    <i class="icon fa fa-user"></i> Selamat datang
                    <strong><?php echo $_SESSION['nama_user']; ?></strong> di Peminjaman ruangan Universitas Bengkulu.
                </p>
            </div>
        </div>
    </div>

    <?php if ($_SESSION['hak_akses'] === 'admin') : ?>
    <?php
        require_once './config/database.php';

        $now = date('Y-m-d');

        $jumlah_ruangan = mysqli_num_rows(mysqli_query($mysqli, "SELECT * FROM ruangan"));
        $jumlah_booking = mysqli_num_rows(mysqli_query($mysqli, "SELECT * FROM transaksi WHERE status = 'Booked'"));
        $jumlah_jadwal = mysqli_num_rows(mysqli_query($mysqli, "SELECT * FROM transaksi WHERE status = 'Selesai' AND tanggal >= $now"));
        $jumlah_user = mysqli_num_rows(mysqli_query($mysqli, "SELECT * FROM user WHERE hak_akses = 'user'"));

        ?>

    <div class="row">
        <div class="col-md-3">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3><?= $jumlah_ruangan ?></h3>
                    <p>Jumlah Ruangan</p>
                </div>
                <div class="icon">
                    <i class="fa fa-home"></i>
                </div>
                <a href="?module=ruangan" class="small-box-footer">Lihat <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="small-box" style="background-color:#e34f4f">
                <div class="inner">
                    <h3><?= $jumlah_booking ?></h3>
                    <p>Jumlah Booking</p>
                </div>
                <div class="icon">
                    <i class="fa fa-check"></i>
                </div>
                <a href="?module=booking" class=" small-box-footer">Lihat <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="small-box" style="background-color:#e18a27">
                <div class="inner">
                    <h3><?= $jumlah_jadwal ?></h3>
                    <p>Jadwal</p>
                </div>
                <div class="icon">
                    <i class="fa fa-tachometer"></i>
                </div>
                <a href="?module=home" class="small-box-footer">Lihat <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="small-box" style="background-color:#e18a27">
                <div class="inner">
                    <h3><?= $jumlah_user ?></h3>
                    <p>User</p>
                </div>
                <div class="icon">
                    <i class="fa fa-users"></i>
                </div>
                <a href="?module=user" class="small-box-footer">Lihat <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <section class="content-header">
        <h1>
            <i class="fa fa-list icon-list"></i> Jadwal Peminjaman Ruangan Universitas Bengkulu :
        </h1>

    </section>
    <div class="row">
        <div class="col-lg-12 col-xs-12">
            <div class="box box-primary">
                <div class="box-body">
                    <!-- tampilan tabel transaksi -->
                    <table id="dataTables1" class="table table-bordered table-striped table-hover">
                        <!-- tampilan tabel header -->
                        <thead>
                            <tr>
                                <th class="center">No.</th>
                                <th class="center">Tanggal</th>
                                <th class="center">Nama </th>
                                <th class="center">NPM / NIP </th>
                                <th class="center">Prodi / Lembaga</th>
                                <th class="center">Telpon </th>
                                <th class="center">Kegiatan </th>
                                <th class="center">Ruangan</th>
                                <th class="center">Mulai</th>
                                <th class="center">Selesai</th>

                            </tr>
                        </thead>
                        <!-- tampilan tabel body -->
                        <tbody>
                            <?php

                            $no = 1;

                            $date_now = date('Y-m-d');
                            // fungsi query untuk menampilkan data dari tabel transaksi
                            $query = mysqli_query($mysqli, "SELECT * FROM transaksi as a INNER JOIN ruangan as b
                                            ON a.ruangan=b.id WHERE a.status = 'Selesai' ORDER BY a.id_transaksi DESC")
                                or die('Ada kesalahan pada query tampil Transaksi: ' . mysqli_error($mysqli));

                            // $test = mysqli_fetch_assoc($query);
                            // var_dump($test['tanggal']);
                            // var_dump($date_now);
                            // var_dump($test['tanggal'] > $date_now);
                            // die;

                            // tampilkan data
                            while ($data = mysqli_fetch_assoc($query)) {
                                $t_transaksi       = $data['tanggal'];
                                $exp               = explode('-', $t_transaksi);
                                $tanggal_transaksi = $exp[2] . "-" . $exp[1] . "-" . $exp[0];


                                $status = "<td width='80' class='center'><span class='badge'>Menunggu Acc</span></td>";

                                if ($data['status'] === 'Selesai') {
                                    $status =
                                        "<td width='80' class='center'><span class='badge'>Acc</span></td>";
                                }
                                $time_now = date('H:i');
                                if ($t_transaksi >= $date_now) {


                                    // menampilkan isi tabel dari database ke tabel di aplikasi
                                    echo "<tr>
                      <td width='40' class='center'>$no</td>
                      <td width='80' class='center'>$tanggal_transaksi</td>
                      <td width='140'>$data[nama]</td>
                      <td width='140'>$data[npm_nip]</td>
                      <td width='140'>$data[prodi]</td>
                      <td width='140'>$data[telp]</td>
                      <td width='140'>$data[kegiatan]</td>
                      <td width='110' class='center'>$data[nama_ruangan]</td>
                      <td width='80' class='center'>$data[mulai]</td>
                       <td width='80' class='center'>$data[selesai]</td>
                     
                     ";
                                }
                            ?>



                            <?php
                                echo "    </div>
                      </td>
                    </tr>";
                                $no++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div>
        </div>
    </div>
</section><!-- /.content -->