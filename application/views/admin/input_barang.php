<style>
    #tampilan th {
        text-align: center;
        vertical-align: middle;
        padding: 2px;
    }

    #tampilan td {
        padding: 2px;
        vertical-align: middle;
    }
</style>
<!-- ============================================================== -->
<!-- Page wrapper  -->
<!-- ============================================================== -->
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title">Input</h4>
                <div class="ml-auto text-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Input</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Container fluid  -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="row">

            <div class="col-12">
                <?php echo form_open('admin/input_barang', ['method' => 'get']); ?>
                <div>
                    <div class="form-group">
                        <label for="jenisRuang">Pilih Data Ruang</label>
                        <select name="jenisRuang" id="jenisRuang" class="form-control" required="">
                            <option value="">- Pilih Jenis Ruang -</option>
                            <!-- Jika login sebagai administrator -->
                            <?php if (pg_admin()): ?>
                                <?php
                                foreach ($jnsRuang as $key => $value) {
                                    echo "<option value=\"" . $value['idRuang'] . "\">" . $value['jnsRuang'] . "</option>";
                                }
                                ?>
                            <?php endif; ?>

                            <!-- Jika login sebagai Kepala Sekolah -->
                            <?php if (pg_kepsek()): ?>
                                <option value="1">Ruang Kepala Sekolah</option>
                            <?php endif; ?>

                            <!-- Jika login sebagai Wakil Kepala Sekolah -->
                            <?php if (pg_wakasek()): ?>
                                <option value="2">Ruang Wakil Kepala Sekolah</option>
                            <?php endif; ?>

                            <!-- Jika login sebagai Katas-->
                            <?php if (pg_katas()): ?>
                                <option value="4">Ruang Tata Laksana Sekolah</option>
                            <?php endif; ?>

                            <!-- Jika login sebagai Kepala Perpustakaan -->
                            <?php if (pg_kapus()): ?>
                                <option value="5">Ruang Perpustakaan</option>
                            <?php endif; ?>

                            <!-- Jika login sebagai Kepala Laboratorium -->
                            <?php if (pg_kalab()): ?>
                                <option value="6">Ruang Laboratorium</option>
                            <?php endif; ?>

                            <!-- Jika login sebagai Pengelola Laboratorium -->
                            <?php if (pg_pelab()): ?>
                                <option value="6">Ruang Laboratorium</option>
                            <?php endif; ?>

                            <!-- Jika login sebagai Wali kelas -->
                            <?php if (pg_wali()): ?>
                                <option value="7">Ruang Kelas</option>
                            <?php endif; ?>

                            <!-- Jika login sebagai Guru BK -->
                            <?php if (pg_bk()): ?>
                                <option value="10">Ruang Bimbingan Konseling</option>
                            <?php endif; ?>

                            <!-- Jika login sebagai Pengelola UKS -->
                            <?php if (pg_uks()): ?>
                                <option value="11">Ruang UKS</option>
                            <?php endif; ?>

                            <!-- Jika login sebagai Kepala Laboratorium -->
                            <?php if (pg_osis()): ?>
                                <option value="12">Ruang Osis</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="form-group" style="display: none" id="detail-lab">
                        <label for="detail-lab">Pilih Laboratorium</label>
                        <select name="detail-lab" id="det" class="form-control">
                            <option value="">- Pilih Laboratorium-</option>
                            <?php if (pg_admin() || pg_kalab()): ?>
                                <?php foreach ($laboratorium as $labo): ?>
                                    <option value="<?= $labo->lab; ?>"><?php echo $labo->jnsRuang ?></option>
                                <?php endforeach; ?>
                            <?php endif ?>

                            <?php if (pg_pelab()): ?>
                                <?php foreach ($laboratorium as $labo1): ?>
                                    <option value="<?= $labo1->detailLabo; ?>"><?php echo $labo1->namaRuang ?></option>
                                <?php endforeach; ?>
                            <?php endif ?>
                        </select>
                    </div>

                    <div class="form-group" style="display: none" id="detail-kelas">
                        <label for="detail-kls">Pilih Kelas</label>
                        <select name="detail-kls" id="detail-kls" class="form-control">
                            <option value="">- Pilih kelas-</option>
                            <?php foreach ($kelas as $kls): ?>
                                <option value="<?= $kls->id_ ?>"><?= $kls->namaRuang ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body" id="tampil" style="display: none">
                        <button type="submit" class="btn btn-primary btn-block">Tampilkan Data</button>
                    </div>
                </div>
                <?php echo form_close(); ?>

                <?php
                // if ($sudah == '') {
                //     echo form_open('tambah/simpan');
                // } else {
                //     echo form_open('tambah/update');
                // }


                ?>
                <div class="card">
                    <div class="card-header">
                        <h4>Data
                            <?php echo $namaRuang; ?>
                        </h4>
                        <div style="float: right; position: relative; margin-top: -30px ">

                            <!-- <button type="submit" class="btn btn-primary"><span class="mdi mdi-content-save"></span> Simpan</button> -->
                        </div>

                    </div>
                    <div class="card-body">
                        <table class="table table-bordered" id="tampilan">
                            <thead style="background-color: #F3F3F3;">
                                <tr style="font-weight: bolder;">
                                    <th rowspan="2">Nama Barang</th>
                                    <th colspan="4">Kondisi Saat Ini</th>
                                    <th>Kebutuhan</th>
                                </tr>
                                <tr>
                                    <th width="110px">Jml Seluruhnya</th>
                                    <th width="110px">Jml Baik </th>
                                    <th width="110px">Jml Rusak Ringan</th>
                                    <th width="110px">Jml Rusak Berat</th>
                                    <th width="110px">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($barang as $brg): ?>
                                    <tr>
                                        <td style="padding-left: 10px">
                                            <?= $brg->namaBarang; ?>

                                            <input type="hidden" name="namaBarang[]" value="<?= $brg->namaBarang ?>">
                                            <input type="hidden" name="kodeBarang[]" value="<?= $brg->kodeBarang ?>">
                                            <input type="hidden" name="jenisRuangan" value="<?= $brg->jenisRuangan ?>">
                                            <input type="hidden" name="detailLab" value="<?= $brg->detailLab ?>">
                                            <?php if ($detailKelas != '') {
                                                echo '<input type="hidden" name="detailKelas" value="' . $detailKelas . '">';
                                            } ?>

                                        </td>

                                        <td style="text-align: center;">

                                            <?php
                                            // if ($sudah == '1') {
                                            echo $brg->jmlSemua;
                                            // } 
                                            ?>

                                        </td>

                                        <td style="text-align: center;">

                                            <?php
                                            // if ($sudah == '1') {
                                            echo $brg->jmlBaik;
                                            // } 
                                            ?>
                                            <br />
                                            <a href="<?= site_url('Qr/readBarang/baik/' . $brg->kodeBarang) ?>"
                                                class="btn btn-xs btn-primary">Scan</a>

                                        </td>

                                        <td style="text-align: center">
                                            <?php
                                            // if ($sudah == '1') {
                                            echo $brg->jmlRskRingan;
                                            // } 
                                            ?>
                                            <br />
                                            <a href="<?= site_url('Qr/readBarang/rusakRingan/' . $brg->kodeBarang) ?>"
                                                class="btn btn-xs btn-primary">Scan</a>
                                        </td>
                                        <td style="text-align: center">
                                            <?php
                                            // if ($sudah == '1') {
                                            echo $brg->jmlRskBerat;
                                            // } 
                                            ?>
                                            <br />
                                            <a href="<?= site_url('Qr/readBarang/rusakBerat/' . $brg->kodeBarang) ?>"
                                                class="btn btn-xs btn-primary">Scan</a>
                                        </td>

                                        <td style="text-align: center">
                                            <input type="number" name="jmlPerlu[]" id="perlu-<?= $brg->id_ ?>"
                                                class="form-control" style="text-align: center" <?php
                                                                                                echo 'value="' .
                                                                                                    $brg->jmlPerlu
                                                                                                    . '"';
                                                                                                ?> min="0">
                                            <button type="button" class="btn btn-success btn-xs"
                                                onclick="simpanPerlu('<?= $brg->id_ ?>')">Simpan</button>
                                        </td>

                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <!-- <button type="submit" class="btn btn-primary"><span class="mdi mdi-content-save"></span>
                            Simpan</button> -->
                    </div>
                </div>
                <?php //echo form_close(); 
                ?>

            </div>

        </div>
        <!-- ============================================================== -->
        <!-- End PAge Content -->
        <!-- ============================================================== -->
    </div>
    <script>
        function simpanPerlu(id) {
            let jmlPerlu = $('#perlu-' + id).val();
            // alert('id: '+id+', Perlu : '+ jmlPerlu);
            $.ajax({
                type: "POST",
                url: "<?= site_url('ubah/jmlPerluJs') ?>",
                data: {
                    id: id,
                    jmlPerlu: jmlPerlu
                },
                dataType: "JSON",
                success: function(data) {
                    console.log(JSON.stringify(data));
                    if (data.status == 'ok') {
                        location.reload();
                    }
                }
            });
        }
    </script>

    <script>
        var tampil = document.getElementById('tampil');
        var det = document.getElementById('det');


        $('#jenisRuang').on('change', function() {
            var jenisRuang = $(this).val();

            if ((jenisRuang != '') && (jenisRuang != '6')) {
                tampil.style.display = 'block';
            }
        });

        $('#det').on('change', function() {
            tampil.style.display = 'block';

        });
    </script>

    <script>
        var detaillab = document.getElementById('detail-lab');
        var detailKelas = document.getElementById('detail-kelas')

        $('#jenisRuang').on('change', function() {
            var jenisruang = $(this).val();

            if (jenisruang == '6') {
                detaillab.style.display = 'block';
            } else {
                detaillab.style.display = 'none';
            }

            if (jenisruang == '7') {
                detailKelas.style.display = 'block';
            } else {
                detailKelas.style.display = 'none';
            }

        })
    </script>