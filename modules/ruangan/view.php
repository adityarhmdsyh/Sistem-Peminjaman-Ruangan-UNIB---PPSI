<section class="content-header">
    <h1>
        <i class="fa fa-folder-o icon-title"></i> Data ruangan

        <?php if ($_SESSION['hak_akses'] === 'admin') : ?>
        <a class="btn btn-primary btn-social pull-right" href="?module=form_ruangan&form=add">
            <i class="fa fa-plus"></i> Tambah
        </a>
        <?php endif; ?>
    </h1>

</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-md-12">

            <?php
            // fungsi untuk menampilkan pesan
            // jika alert = "" (kosong)
            // tampilkan pesan "" (kosong)
            if (empty($_GET['alert'])) {
                echo "";
            }
            // jika alert = 1
            // tampilkan pesan Sukses "ruangan baru berhasil disimpan"
            elseif ($_GET['alert'] == 1) {
                echo "<div class='alert alert-success alert-dismissable'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4>  <i class='icon fa fa-check-circle'></i> Sukses!</h4>
              ruangan baru berhasil disimpan.
            </div>";
            }
            // jika alert = 2
            // tampilkan pesan Sukses "ruangan berhasil diubah"
            elseif ($_GET['alert'] == 2) {
                echo "<div class='alert alert-success alert-dismissable'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4>  <i class='icon fa fa-check-circle'></i> Sukses!</h4>
              ruangan berhasil diubah.
            </div>";
            }
            // jika alert = 3
            // tampilkan pesan Sukses "ruangan berhasil dihapus"
            elseif ($_GET['alert'] == 3) {
                echo "<div class='alert alert-success alert-dismissable'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4>  <i class='icon fa fa-check-circle'></i> Sukses!</h4>
              ruangan berhasil dihapus.
            </div>";
            }
            ?>

            <div class="box box-primary">
                <div class="box-body">
                    <?php
                    $no = 1;
                    // fungsi query untuk menampilkan data dari tabel ruangan
                    $query = mysqli_query($mysqli, "SELECT * FROM ruangan ORDER BY id DESC")
                        or die('Ada kesalahan pada query tampil data ruangan: ' . mysqli_error($mysqli));

                    ?>
                    <div class="card-row">
                        <?php
                        // tampilkan data
                        while ($data = mysqli_fetch_assoc($query)) {
                            // menampilkan isi tabel dari database ke tabel di aplikasi
                        ?>
                        <div id="card">
                            <img src="modules/ruangan/foto/<?= $data['foto'] ?>" alt="image" class="card-img">
                            <div class="card-text">
                                <h2 class="title"><?= $data['nama_ruangan'] ?></h2>
                                <div>
                                    <label for="jenis">Jenis : </label>
                                    <strong><?= $data['jenis'] ?></strong>
                                </div>
                                <div>
                                    <label for="kapasitas">Kapasitas : </label>
                                    <strong><?= $data['kapasitas'] ?></strong>
                                </div>
                                <div style="margin-top:1em">
                                    <label for="fasilitas">Fasilitas : </label>
                                    <p><?= $data['fasilitas'] ?></p>
                                </div>
                                </p>
                                <a href="?module=form_transaksi&form=add&id=<?= $data['id'] ?>"
                                    class="btn btn-primary">Booking</a>

                                <?php if ($_SESSION['hak_akses'] === 'admin') : ?>
                                <div style="margin-top:.5em;">
                                    <a data-toggle='tooltip' data-placement='top' title='Ubah' class='btn btn-warning'
                                        href='?module=form_ruangan&form=edit&id=<?= $data['id'] ?>'>
                                        <i style='color:#fff' class='glyphicon glyphicon-edit'></i>
                                    </a>

                                    <a data-toggle='tooltip' data-placement='top' title='Hapus' class='btn btn-danger'
                                        href='modules/ruangan/proses.php?act=delete&id=<?php echo $data['id']; ?>'
                                        onclick="return confirm('Anda yakin ingin menghapus <?= $data['nama_ruangan'] ?>')">
                                        <i style='color:#fff' class='glyphicon glyphicon-trash'></i>
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php
                            $no++;
                        }
                        ?>
                        </tbody>
                        </table>
                    </div>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
        </div>
        <!--/.col -->
    </div> <!-- /.row -->
</section><!-- /.content