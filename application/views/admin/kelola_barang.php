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
                    <i class="mdi mdi-package-variant-closed mr-2" style="font-size: 1.4rem;"></i>
                    Barang
                </h4>
            </div>
            <div class="col-lg-4 text-lg-right text-center mt-2 mt-lg-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                        <li class="breadcrumb-item">
                            <a href="#" style="color: #bfdbfe; font-weight: 500;">Admin</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #fff; font-weight: 600;">
                            Barang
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

                <!-- Card Tabel -->
                <div class="card border-0 shadow-sm" 
                     style="border-radius: 16px; overflow: hidden; margin: 0 20px;">
                    <div class="card-header p-4" 
                         style="background: linear-gradient(135deg, #f8fafc, #f1f5f9); border-bottom: 1px solid #e2e8f0;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0" style="font-weight: 700; color: #1e40af;">
                                <i class="mdi mdi-database mr-2" style="color: #3b82f6;"></i>
                                Kelola Data Barang
                            </h4>
                            <button type="button" onclick="modalTambah()"
                                    class="btn btn-success btn-lg"
                                    style="border-radius: 50px; padding: 10px 28px; font-weight: 600; box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);">
                                <i class="fa fa-plus mr-2"></i> Tambah Barang
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="tb-barang" style="background: #fff;">
                                <thead style="background: linear-gradient(90deg, #1e40af, #3b82f6); color: #fff;">
                                    <tr class="text-center">
                                        <th width="5%" style="font-weight: 600;">No</th>
                                        <th style="font-weight: 600;">Kode</th>
                                        <th style="font-weight: 600; width: 28%;">Nama Barang</th>
                                        <th style="font-weight: 600;">Jenis Ruang</th>
                                        <th style="font-weight: 600; width: 28%;">Detail Ruang</th>
                                        <th width="18%" style="font-weight: 600;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data dari AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- Modal Tambah & Update Barang -->
        <!-- ============================================================== -->
        <div class="modal fade" id="modal-tambah-update" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(90deg, #10b981, #34d399); color: #fff;">
                        <h5 class="modal-title" id="label-modal">
                            <i class="fa fa-plus-circle mr-2"></i> Tambah Data Barang
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="" method="post" id="form-data-barang">
                        <input type="hidden" name="idBarang" id="id-barang">
                        <div class="modal-body" style="background: #f8fafc;">
                            <!-- Jenis Ruang -->
                            <div class="form-group">
                                <label class="font-weight-bold">Jenis Ruang <span class="text-danger">*</span></label>
                                <select name="jenisRuang" id="jenisRuang" class="form-control" required 
                                        style="border-radius: 10px; padding: 10px;">
                                    <option value="">- Pilih Jenis Ruang -</option>
                                    <?php foreach ($jnsRuang as $value): ?>
                                        <option value="<?= $value['idRuang'] ?>"><?= $value['jnsRuang'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-danger" id="help_jenisRuang"></small>
                            </div>

                            <!-- Detail Lab -->
                            <div class="form-group" id="div-detail-lab" style="display: none;">
                                <label class="font-weight-bold">Detail Laboratorium</label>
                                <select name="detailLab" id="in-detail-lab" class="form-control"
                                        style="border-radius: 10px; padding: 10px;">
                                    <option value="">- Pilih Laboratorium -</option>
                                    <?php foreach ($detailLab as $value): ?>
                                        <option value="<?= $value['lab'] ?>"><?= $value['jnsRuang'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-danger" id="help_detailLab"></small>
                            </div>

                            <!-- Detail Kelas -->
                            <div class="form-group" id="div-detail-kelas" style="display: none;">
                                <label class="font-weight-bold">Detail Kelas</label>
                                <select name="detailKelas" id="in-detail-kelas" class="form-control"
                                        style="border-radius: 10px; padding: 10px;">
                                    <option value="">- Pilih Kelas -</option>
                                    <?php foreach ($kelas as $value): ?>
                                        <option value="<?= $value['id_'] ?>"><?= $value['namaRuang'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-danger" id="help_detailKelas"></small>
                            </div>

                            <!-- Kode Barang -->
                            <div class="form-group">
                                <label class="font-weight-bold">Kode Barang <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="kodeBarang" id="in-kode-barang" class="form-control" required 
                                           placeholder="Contoh: 12345" style="border-radius: 10px 0 0 10px;">
                                    <div class="input-group-append">
                                        <button type="button" onclick="genKodeUnik()" class="btn btn-info"
                                                style="border-radius: 0 10px 10px 0;">
                                            <i class="fa fa-sync"></i>
                                        </button>
                                    </div>
                                </div>
                                <small class="text-muted">Harus unik (5 digit)</small>
                                <small class="text-danger d-block" id="help_kodeBarang"></small>
                            </div>

                            <!-- Nama Barang -->
                            <div class="form-group">
                                <label class="font-weight-bold">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" name="namaBarang" id="in-nama-barang" class="form-control" required 
                                       style="border-radius: 10px; padding: 10px;">
                                <small class="text-muted">Harus unik per ruang</small>
                                <small class="text-danger d-block" id="help_namaBarang"></small>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                    style="border-radius: 50px; padding: 8px 20px;">Batal</button>
                            <button type="submit" class="btn btn-success" id="btnSimpan"
                                    style="border-radius: 50px; padding: 8px 24px; font-weight: 600;">
                                <i class="fa fa-save mr-2"></i> Simpan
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
let tabel;
const urlControl = '<?= site_url('AdminBarang/') ?>';
let urlSimpan = "<?= site_url('tambah/barang') ?>";

function modalTambah() {
    $('#form-data-barang').trigger('reset');
    $('#div-detail-lab, #div-detail-kelas').hide();
    $('.help').text('').removeClass('text-danger');
    $('.form-control').removeClass('is-invalid');
    $('#label-modal').html('<i class="fa fa-plus-circle mr-2"></i> Tambah Data Barang');
    urlSimpan = "<?= site_url('tambah/barang') ?>";
    $('#modal-tambah-update').modal('show');
}

function modalUpdate(kode) {
    $.ajax({
        url: urlControl + 'prevDatajs/' + kode,
        type: 'GET',
        dataType: 'JSON',
        success: function(res) {
            $('#label-modal').html('<i class="fa fa-edit mr-2"></i> Update Data Barang');
            $('#jenisRuang').val(res.jenisRuangan);
            modeJnsRuang(res.jenisRuangan);
            $('#in-detail-lab').val(res.detailLab || '');
            $('#in-detail-kelas').val(res.idRuang || '');
            $('#in-kode-barang').val(res.kodeBarang);
            $('#in-nama-barang').val(res.namaBarang);
            $('#id-barang').val(res.idBarang);
            urlSimpan = "<?= site_url('ubah/barang') ?>";
            $('#modal-tambah-update').modal('show');
        }
    });
}

function genKodeUnik() {
    $.post("<?= site_url('GenerateKode/barangUnikJs') ?>", {}, function(res) {
        if (res.kode) $('#in-kode-barang').val(res.kode);
    }, 'JSON');
}

function modeJnsRuang(val) {
    $('#div-detail-lab, #div-detail-kelas').hide();
    $('#in-detail-lab, #in-detail-kelas').val('');
    if (val == 6) $('#div-detail-lab').slideDown();
    if (val == 7) $('#div-detail-kelas').slideDown();
}

$(document).ready(function() {
    $('#jenisRuang').change(function() { modeJnsRuang($(this).val()); });

    $('#form-data-barang').submit(function(e) {
        e.preventDefault();
        const btn = $('#btnSimpan').html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...').prop('disabled', true);
        $('.help').text('').removeClass('text-danger');
        $('.form-control').removeClass('is-invalid');

        $.ajax({
            url: urlSimpan,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'JSON',
            success: function(res) {
                btn.html('<i class="fa fa-save mr-2"></i> Simpan').prop('disabled', false);
                if (res.valid) {
                    $('#modal-tambah-update').modal('hide');
                    if (typeof toastr !== 'undefined' && res.message) {
                        toastr.success(res.message);
                    }
                    tabel.ajax.reload(null, false);
                } else if (res.info) {
                    $.each(res.info, function(i, v) {
                        $('#help_' + i).text(v).addClass('text-danger');
                        $('#' + i).addClass('is-invalid');
                    });
                } else if (typeof toastr !== 'undefined') {
                    toastr.error(res.message || 'Proses gagal');
                }
            }
        });
    });

    // DataTables
    tabel = $('#tb-barang').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: { url: urlControl + "listBarangJs", type: "POST" },
        columnDefs: [
            { targets: 0, orderable: false, className: "text-center" },
            { targets: [4,5], orderable: false, className: "text-center" }
        ],
        dom: 'Blfrtip',
        lengthMenu: [[10, 25, 50, 100, -1], ['10', '25', '50', '100', 'Semua']],
        buttons: [
            { extend: 'copy', text: '<i class="far fa-copy"></i>', className: 'btn-sm' },
            { extend: 'csv', text: '<i class="far fa-file"></i>', className: 'btn-sm' },
            { extend: 'excel', text: '<i class="far fa-file-excel"></i>', className: 'btn-sm' },
            { extend: 'pdf', text: '<i class="far fa-file-pdf"></i>', className: 'btn-sm' },
            { extend: 'print', text: '<i class="fas fa-print"></i>', className: 'btn-sm' },
            { extend: 'colvis', text: '<i class="fas fa-columns"></i>', className: 'btn-sm' }
        ]
    });

    // Tambahkan tombol aksi di tabel
    tabel.on('draw', function() {
        $('.btn-ubah').off().click(function() {
            modalUpdate($(this).data('kode'));
        });
        $('.btn-hapus').off().click(function() {
            if (confirm('Hapus barang ini?')) {
                $.post(urlControl + 'hapus/' + $(this).data('id'), {}, function() {
                    tabel.ajax.reload();
                });
            }
        });
    });
});
</script>