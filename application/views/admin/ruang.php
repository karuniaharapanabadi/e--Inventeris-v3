<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Breadcrumb -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb" 
         style="background: linear-gradient(135deg, #1e40af, #3b82f6); 
                padding: 20px 25px; 
                border-radius: 12px; 
                margin: 20px; 
                box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
                color: #fff;">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h4 class="page-title mb-0" style="font-weight: 700; color: #fff; text-shadow: 0 1px 3px rgba(0,0,0,0.3);">
                    <i class="mdi mdi-cog-outline mr-2" style="font-size: 1.4rem;"></i>
                    Settings
                </h4>
            </div>
            <div class="col-lg-4 text-lg-right text-center mt-2 mt-lg-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                        <li class="breadcrumb-item">
                            <a href="#" style="color: #bfdbfe; font-weight: 500;">Settings</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #fff; font-weight: 600;">
                            Ruang
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- Container Fluid -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <!-- Tombol Aksi -->
                <div class="mb-4 text-center text-md-left" style="padding: 0 20px;">
                    <button type="button" data-toggle="modal" data-target="#modal-tambah-ruang"
                            class="btn btn-success btn-lg mr-3"
                            style="border-radius: 50px; padding: 10px 24px; font-weight: 600; box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);">
                        <i class="fa fa-plus mr-2"></i> Tambah Ruang
                    </button>
                    <button type="button" data-toggle="modal" data-target="#modal-hapus"
                            class="btn btn-danger btn-lg"
                            style="border-radius: 50px; padding: 10px 24px; font-weight: 600; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);">
                        <i class="fa fa-trash mr-2"></i> Hapus Semua
                    </button>
                </div>

                <!-- Card Tabel -->
                <div class="card border-0 shadow-sm" 
                     style="border-radius: 16px; overflow: hidden; margin: 0 20px;">
                    <div class="card-body p-0">
                        <div class="p-4" style="background: linear-gradient(135deg, #f8fafc, #f1f5f9);">
                            <h5 class="card-title mb-0" 
                                style="font-weight: 700; color: #1e40af; font-size: 1.3rem;">
                                <i class="mdi mdi-home-outline mr-2" style="color: #3b82f6;"></i>
                                Data Ruang
                            </h5>
                        </div>
                        <div class="table-responsive">
                            <table id="tabelKelas" class="table table-hover table-bordered mb-0" 
                                   style="background: #fff;">
                                <thead style="background: linear-gradient(90deg, #1e40af, #3b82f6); color: #fff;">
                                    <tr class="text-center">
                                        <th width="5%" style="font-weight: 600;">No</th>
                                        <th style="font-weight: 600;">Jenis Ruang</th>
                                        <th style="font-weight: 600;">Nama Ruang</th>
                                        <th style="font-weight: 600;">Pengelola</th>
                                        <th width="20%" style="font-weight: 600;">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($ruang as $rg): ?>
                                    <tr style="transition: background 0.2s ease;">
                                        <td class="text-center font-weight-medium align-middle"><?= $no++; ?></td>
                                        <td class="align-middle"><?= htmlspecialchars($rg->jnsRuang) ?></td>
                                        <td class="align-middle"><strong><?= htmlspecialchars($rg->namaRuang) ?></strong></td>
                                        <td class="align-middle"><?= htmlspecialchars($rg->nama) ?></td>
                                        <td class="text-center align-middle">
                                            <!-- Hapus -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger hapusRuang mr-2" 
                                                    data-toggle="modal" 
                                                    data-target="#mHapusRuang"
                                                    data-id="<?= $rg->id_; ?>" 
                                                    data-namaRuang="<?= htmlspecialchars($rg->namaRuang); ?>"
                                                    style="border-radius: 8px; padding: 6px 12px; font-size: 0.85rem; font-weight: 500; box-shadow: 0 2px 6px rgba(239,68,68,0.3);">
                                                <i class="fa fa-trash mr-1"></i> Hapus
                                            </button>
                                            <!-- Ubah -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-warning ubahRuang" 
                                                    data-id="<?= $rg->id_; ?>"
                                                    style="border-radius: 8px; padding: 6px 12px; font-size: 0.85rem; font-weight: 500; box-shadow: 0 2px 6px rgba(255,193,7,0.3);">
                                                <i class="fa fa-edit mr-1"></i> Ubah
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- Modal Tambah Ruang -->
        <!-- ============================================================== -->
        <div class="modal fade" id="modal-tambah-ruang" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(90deg, #10b981, #34d399); color: #fff;">
                        <h5 class="modal-title">
                            <i class="fa fa-plus-circle mr-2"></i> Tambah Data Ruang
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="<?= base_url('index.php/tambah/ruang') ?>" method="post" id="formTambahRuang">
                        <div class="modal-body" style="background: #f8fafc;">
                            <div class="form-group">
                                <label>Jenis Ruang <span class="text-danger">*</span></label>
                                <select name="jenisRuang" id="jenis-ruang-tambah" class="form-control" required 
                                        style="border-radius: 10px; padding: 10px;">
                                    <option value="">- Pilih Jenis Ruang -</option>
                                    <?php foreach ($jnsRuang as $value): ?>
                                        <option value="<?= $value['idRuang'] ?>"><?= $value['jnsRuang'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group" id="div-lab-tambah" style="display: none;">
                                <label>Detail Laboratorium</label>
                                <select name="detailLab" id="detail-lab-tambah" class="form-control"
                                        style="border-radius: 10px; padding: 10px;">
                                    <option value="">- Pilih Laboratorium -</option>
                                    <?php foreach ($detailLab as $value): ?>
                                        <option value="<?= $value['lab'] ?>"><?= $value['jnsRuang'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Kode Ruang <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="kodeRuang" id="kode-ruang-tambah" class="form-control" required 
                                           style="border-radius: 10px 0 0 10px;">
                                    <div class="input-group-append">
                                        <button type="button" id="generate-kode" class="btn btn-info"
                                                style="border-radius: 0 10px 10px 0;">
                                            <i class="fa fa-sync"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Nama Ruang <span class="text-danger">*</span></label>
                                <input type="text" name="namaRuang" class="form-control" required 
                                       style="border-radius: 10px; padding: 10px;">
                            </div>

                            <div class="form-group">
                                <label>Pengelola Ruang</label>
                                <select name="pengelola" class="select2 form-control custom-select"
                                        style="width: 100%; border-radius: 10px;">
                                    <option value="">- Pilih Pengelola -</option>
                                    <?php foreach ($wali as $wl): ?>
                                        <option value="<?= $wl->identitas ?>"><?= $wl->nama ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                    style="border-radius: 50px; padding: 8px 20px;">Tutup</button>
                            <button type="submit" class="btn btn-success"
                                    style="border-radius: 50px; padding: 8px 24px; font-weight: 600;">
                                <i class="fa fa-save mr-2"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- Modal Ubah Ruang -->
        <!-- ============================================================== -->
        <div class="modal fade" id="modalUbahRuang" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(90deg, #f59e0b, #fbbf24); color: #fff;">
                        <h5 class="modal-title">
                            <i class="fa fa-edit mr-2"></i> Ubah Data Ruang
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="<?= base_url('index.php/ubah/ruang') ?>" method="post" id="formUbahRuang">
                        <div class="modal-body" style="background: #f8fafc;">
                            <input type="hidden" name="idRuang" />
                            <div class="form-group">
                                <label>Jenis Ruang</label>
                                <select name="jenisRuang" id="jenis-ruang-ubah" class="form-control" required
                                        style="border-radius: 10px; padding: 10px;">
                                    <option value="">- Pilih Jenis Ruang -</option>
                                    <?php foreach ($jnsRuang as $value): ?>
                                        <option value="<?= $value['idRuang'] ?>"><?= $value['jnsRuang'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group" id="detail-lab-ubah" style="display: none;">
                                <label>Detail Laboratorium</label>
                                <select name="detailLab" class="form-control"
                                        style="border-radius: 10px; padding: 10px;">
                                    <option value="">- Pilih Laboratorium -</option>
                                    <?php foreach ($detailLab as $value): ?>
                                        <option value="<?= $value['lab'] ?>"><?= $value['jnsRuang'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Kode Ruang</label>
                                <input type="text" name="kodeRuang" class="form-control" required
                                       style="border-radius: 10px; padding: 10px;">
                            </div>
                            <div class="form-group">
                                <label>Nama Ruang</label>
                                <input type="text" name="namaRuang" class="form-control" required
                                       style="border-radius: 10px; padding: 10px;">
                            </div>
                            <div class="form-group">
                                <label>Pengelola Ruang</label>
                                <select name="pengelola" class="form-control"
                                        style="width: 100%; border-radius: 10px;">
                                    <option value="">- Pilih Pengelola -</option>
                                    <?php foreach ($wali as $wl): ?>
                                        <option value="<?= $wl->identitas ?>"><?= $wl->nama ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                    style="border-radius: 50px;">Tutup</button>
                            <button type="submit" class="btn btn-warning"
                                    style="border-radius: 50px; font-weight: 600;">
                                <i class="fa fa-save mr-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- Modal Hapus Ruang -->
        <!-- ============================================================== -->
        <div class="modal fade" id="mHapusRuang" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.2);">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="fa fa-exclamation-triangle mr-2"></i> Konfirmasi Hapus
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="<?= base_url('index.php/hapus/ruang') ?>" id="formHapusRuang" method="post">
                        <div class="modal-body">
                            <p class="mb-3">Yakin ingin menghapus ruang <strong id="namaRuangHapus"></strong>?</p>
                            <input type="hidden" name="id">
                            <input type="password" name="xPass" class="form-control" placeholder="Masukkan password" required 
                                   style="border-radius: 8px;">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                    style="border-radius: 50px;">Batal</button>
                            <button type="submit" class="btn btn-danger"
                                    style="border-radius: 50px; font-weight: 600;">
                                <i class="fa fa-trash mr-1"></i> Hapus
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- Modal Hapus Semua -->
        <!-- ============================================================== -->
        <div class="modal fade" id="modal-hapus" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.2);">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="fa fa-trash-alt mr-2"></i> Hapus Semua Ruang
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="<?= base_url('index.php/hapus/semuaRuang') ?>" id="formHapusSemuaRuang" method="post">
                        <div class="modal-body">
                            <p class="mb-3">Yakin ingin menghapus <strong>SEMUA RUANG</strong>?</p>
                            <input type="password" name="xPass" class="form-control" placeholder="Masukkan password" required 
                                   style="border-radius: 8px;">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                    style="border-radius: 50px;">Batal</button>
                            <button type="submit" class="btn btn-danger"
                                    style="border-radius: 50px; font-weight: 600;">
                                <i class="fa fa-trash mr-1"></i> Hapus Semua
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- JavaScript - Semua Fungsi Berjalan -->
<!-- ============================================================== -->
<script>
$(document).ready(function () {
    // Hapus Ruang
    $('#tabelKelas').on('click', '.hapusRuang', function () {
        var id = $(this).data('id');
        var namaRuang = $(this).data('namaruang');
        $('#formHapusRuang [name="id"]').val(id);
        $('#namaRuangHapus').text(namaRuang);
        $('#mHapusRuang').modal('show');
    });

    // Ubah Ruang
    $('#tabelKelas').on('click', '.ubahRuang', function () {
        var id = $(this).data('id');
        
        $.ajax({
            url: '<?= base_url('index.php/get/ubahRuang') ?>',
            type: 'post',
            data: { id: id },
            dataType: 'json',
            success: function (data) {
                var d = data[0];
                $('#formUbahRuang [name="idRuang"]').val(d.id_);
                $('#formUbahRuang [name="jenisRuang"]').val(d.jenisRuang);
                $('#formUbahRuang [name="kodeRuang"]').val(d.kodeRuang);
                $('#formUbahRuang [name="namaRuang"]').val(d.namaRuang);
                $('#formUbahRuang [name="pengelola"]').val(d.pengelola);

                if (d.jenisRuang == 6) {
                    $('#detail-lab-ubah').show();
                    $('#formUbahRuang [name="detailLab"]').val(d.detailLabo || '');
                } else {
                    $('#detail-lab-ubah').hide();
                    $('#formUbahRuang [name="detailLab"]').val('');
                }

                $('#modalUbahRuang').modal('show');
            }
        });
    });

    // Generate Kode
    $('#generate-kode').click(function () {
        $.ajax({
            url: "<?= site_url('GenerateKode/ruangUnikJs') ?>",
            type: "POST",
            dataType: "JSON",
            success: function (res) {
                if (res.status == 'ok') {
                    $('#kode-ruang-tambah').val(res.kode);
                }
            }
        });
    });

    // Show/Hide Detail Lab (Tambah)
    $('#jenis-ruang-tambah').on('change', function () {
        if ($(this).val() == 6) {
            $('#div-lab-tambah').slideDown();
        } else {
            $('#div-lab-tambah').slideUp();
            $('#detail-lab-tambah').val('');
        }
    });

    // Show/Hide Detail Lab (Ubah)
    $('#jenis-ruang-ubah').on('change', function () {
        if ($(this).val() == 6) {
            $('#detail-lab-ubah').slideDown();
        } else {
            $('#detail-lab-ubah').slideUp();
            $('#formUbahRuang [name="detailLab"]').val('');
        }
    });
});
</script>