<?php

require_once "./config/database.php";

$id = $_GET['id'];

$query = mysqli_query($mysqli, "SELECT * FROM ruangan WHERE id = $id");
$data = mysqli_fetch_assoc($query);

?>

<?php if ($_GET['module'] == 'fasilitas') : ?>

<section class="content-header">
    <h1>
        <i class="fa fa-folder-o icon-title"></i> Fasilitas
    </h1>

</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-body" style="display: flex;">
                    <div class="image">
                        <img src="modules/ruangan/foto/<?= $data['foto'] ?>" alt="image" style="height:200px;">
                        <a href="?module=form_transaksi&form=add&id=<?= $data['id'] ?>" class="btn btn-primary"
                            style="display:block; margin-top:1em">Booking</a>
                    </div>
                    <div class="description" style="margin-left:2em">
                        <h2 class="title"><?= $data['nama_ruangan'] ?></h2>
                        <div class="type">
                            <label for="jenis">Jenis :</label>
                            <strong class="type"><?= $data['jenis'] ?></strong>
                        </div>
                        <div class="capacity">
                            <label for="kapasitas">Kapasitas :</label>
                            <strong class="type"><?= $data['kapasitas'] ?></strong>
                        </div>

                        <div class="facility" style="margin-top:1.5em">
                            <label for="fasilitas" style="font-weight:700">Fasilitas:</label>
                            <p>
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Eius alias aliquam odit animi,
                                vitae reprehenderit assumenda recusandae blanditiis error iste? Dolorem ducimus at
                                adipisci, ratione ut fugiat deserunt perspiciatis voluptatum.
                                Non obcaecati voluptate accusantium culpa est explicabo laudantium repellendus fugit
                                illo omnis nisi, eius ex tempore optio nemo animi numquam ea veniam ipsum quas deleniti?
                                Officia consectetur nesciunt consequuntur labore?
                                Expedita ab commodi alias harum modi, repellat rerum qui enim ea recusandae unde aliquam
                                temporibus pariatur non molestias impedit vel quisquam optio suscipit fugit aut
                                laboriosam eius hic facere. Minima!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>