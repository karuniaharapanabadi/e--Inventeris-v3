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
                    <i class="mdi mdi-account-cog-outline mr-2" style="font-size: 1.4rem;"></i>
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
                            DTK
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

                <!-- Tombol Tambah -->
                <div class="mb-4 text-center text-md-left" style="padding: 0 20px;">
                    <button type="button" onclick="tambahData()"
                            class="btn btn-success btn-lg"
                            style="border-radius: 50px; padding: 10px 24px; font-weight: 600; box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);">
                        <i class="fa fa-plus mr-2"></i> Tambah DTK
                    </button>
                </div>

                <!-- Card Tabel -->
                <div class="card border-0 shadow-sm" 
                     style="border-radius: 16px; overflow: hidden; margin: 0 20px;">
                    <div class="card-body p-0">
                        <div class="p-4" style="background: linear-gradient(135deg, #f8fafc, #f1f5f9);">
                            <h5 class="card-title mb-0" 
                                style="font-weight: 700; color: #1e40af; font-size: 1.3rem;">
                                <i class="mdi mdi-account-group-outline mr-2" style="color: #3b82f6;"></i>
                                Data Dosen & Tenaga Kependidikan (DTK)
                            </h5>
                        </div>
                        <div class="table-responsive">
                            <table id="tabelKelas" class="table table-hover table-bordered mb-0" 
                                   style="background: #fff;">
                                <thead style="background: linear-gradient(90deg, #1e40af, #3b82f6); color: #fff;">
                                    <tr class="text-center">
                                        <th width="5%" style="font-weight: 600;">No</th>
                                        <th style="font-weight: 600;">Identitas</th>
                                        <th style="font-weight: 600;">Nama</th>
                                        <th width="12%" style="font-weight: 600;">Status</th>
                                        <th style="font-weight: 600;">Level</th>
                                        <th width="22%" style="font-weight: 600;">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($dtk as $dtk): ?>
                                    <tr style="transition: background 0.2s ease;">
                                        <td class="text-center font-weight-medium align-middle"><?= $no++; ?></td>
                                        <td class="align-middle"><?= htmlspecialchars($dtk->identitas) ?></td>
                                        <td class="align-middle"><strong><?= htmlspecialchars($dtk->nama) ?></strong></td>
                                        <td class="text-center align-middle">
                                            <?php if ($dtk->status == '1'): ?>
                                                <a href="<?= base_url('index.php/ubah/statusdtk/') . $dtk->id_ ?>" 
                                                   class="badge badge-success px-3 py-2 toggleStatusDTK"
                                                   data-id="<?= $dtk->id_; ?>"
                                                   data-status="1"
                                                   title="Klik untuk mengubah status"
                                                   style="border-radius: 50px; font-weight: 600; font-size: 0.85rem;">
                                                    <i class="fa fa-check mr-1"></i> Aktif
                                                </a>
                                            <?php else: ?>
                                                <a href="<?= base_url('index.php/ubah/statusdtk/') . $dtk->id_ ?>" 
                                                   class="badge badge-warning px-3 py-2 toggleStatusDTK"
                                                   data-id="<?= $dtk->id_; ?>"
                                                   data-status="0"
                                                   title="Klik untuk mengubah status"
                                                   style="border-radius: 50px; font-weight: 600; font-size: 0.85rem;">
                                                    <i class="fa fa-ban mr-1"></i> Non Aktif
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td class="align-middle">
                                            <?php
                                            if ($dtk->level == '1') echo 'Direktur';
                                            elseif ($dtk->level == '2') echo 'Staf Jajaran Direksi';
                                            elseif ($dtk->level == '8') echo 'DTK';
                                            ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <!-- Hapus -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger hapusDTK mr-2" 
                                                    data-toggle="modal" 
                                                    data-target="#mdHapusDtk"
                                                    data-id="<?= $dtk->id_; ?>" 
                                                    data-namadtk="<?= htmlspecialchars($dtk->nama); ?>"
                                                    style="border-radius: 8px; padding: 6px 12px; font-size: 0.85rem; font-weight: 500; box-shadow: 0 2px 6px rgba(239,68,68,0.3);">
                                                <i class="fa fa-trash mr-1"></i> Hapus
                                            </button>
                                            <!-- Ubah -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-warning ubahDTK" 
                                                    onclick="editData(<?= $dtk->id_; ?>)"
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
        <!-- Modal Tambah & Edit (Satu Modal) -->
        <!-- ============================================================== -->
        <div class="modal fade" id="modal-form" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="modal-header" style="background: linear-gradient(90deg, #10b981, #34d399); color: #fff;">
                        <h5 class="modal-title" id="modalLabel">
                            <i class="fa fa-user-plus mr-2"></i> Tambah Data DTK
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="<?= base_url('index.php/Dtk/simpan') ?>" method="post" id="formDataDTK">
                        <input type="hidden" name="id_dtk" id="id_dtk" value="">
                        <div class="modal-body" style="background: #f8fafc;">
                            <div class="form-group">
                                <label>No Identitas DTK <span class="text-danger">*</span></label>
                                <input type="number" name="identitas" class="form-control" required 
                                       style="border-radius: 10px; padding: 10px;">
                            </div>
                            <div class="form-group">
                                <label>Nama DTK <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" required 
                                       style="border-radius: 10px; padding: 10px;">
                            </div>
                            <div class="form-group">
                                <label>Username (Login) <span class="text-danger">*</span></label>
                                <input type="text" name="xuser" class="form-control" required 
                                       style="border-radius: 10px; padding: 10px;">
                            </div>
                            <div class="form-group">
                                <label>Password (Login) <span class="text-danger">*</span></label>
                                <input type="text" name="xpass" id="xpass" class="form-control" required 
                                       style="border-radius: 10px; padding: 10px;">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password (mode edit)</small>
                            </div>
                            <div class="form-group">
                                <label>Level <span class="text-danger">*</span></label>
                                <select name="level" class="form-control" required 
                                        style="border-radius: 10px; padding: 10px;">
                                    <option value="">- Pilih Level -</option>
                                    <option value="1">Direktur</option>
									<option value="2">Staff Jajaran Direksi</option>
									<option value="3">Wakil Direktur</option>
                                    <option value="8">Dosen / Staf</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                    style="border-radius: 50px; padding: 8px 20px;">Batal</button>
                            <button type="submit" class="btn btn-success"
                                    style="border-radius: 50px; padding: 8px 24px; font-weight: 600;">
                                <i class="fa fa-save mr-2"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- Modal Hapus DTK -->
        <!-- ============================================================== -->
        <div class="modal fade" id="mdHapusDtk" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.2);">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="fa fa-exclamation-triangle mr-2"></i> Konfirmasi Hapus
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="" id="formHapusDTK" method="post">
                        <div class="modal-body">
                            <p class="mb-3">Yakin ingin menghapus DTK <strong id="namaDTK"></strong>?</p>
                            <input type="hidden" name="id">
                            <input type="password" name="xPass" class="form-control" placeholder="Masukkan password" required 
                                   style="border-radius: 8px;">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                    style="border-radius: 50px;">Batal</button>
                            <button type="submit" class="btn btn-danger" id="btnSubmitHapusDTK" data-label-default="<i class=&quot;fa fa-trash mr-1&quot;></i> Hapus"
                                    style="border-radius: 50px; font-weight: 600;">
                                <i class="fa fa-trash mr-1"></i> Hapus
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
function tampilkanToast(jenis, pesan, fallbackPrefix) {
    var isiPesan = String(pesan || '').replace(/<\/?[^>]+(>|$)/g, '').trim();

    if (typeof toastr !== 'undefined') {
        toastr.clear();
        toastr.remove();

        if (typeof toastr[jenis] === 'function') {
            toastr[jenis](isiPesan);
        } else {
            toastr.info(isiPesan);
        }
        return;
    }

    alert((fallbackPrefix || 'Info') + ': ' + isiPesan);
}

$(document).ready(function() {

    // Submit Form (Tambah & Edit)
    $('#formDataDTK').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');
        var submitBtn = form.find('.btn-success');
        submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: url,
            data: form.serialize(),
            dataType: "json",
            success: function(response) {
                submitBtn.html('<i class="fa fa-save mr-2"></i> Simpan Data').prop('disabled', false);
                if (response.status === 'success') {
                    $('#modal-form').modal('hide');
                    $('#id_dtk').val('');
                    tampilkanToast('success', response.message || 'Data DTK berhasil disimpan.', 'Sukses');
                    setTimeout(function() {
                        location.reload();
                    }, 1200);
                } else {
                    var pesanError = (response.errors || response.message || 'Proses gagal')
                        .replace(/<\/?[^>]+(>|$)/g, '')
                        .trim();

                    tampilkanToast('warning', pesanError, 'Peringatan');
                }
            },
            error: function() {
                submitBtn.html('<i class="fa fa-save mr-2"></i> Simpan Data').prop('disabled', false);
                tampilkanToast('error', 'Terjadi kesalahan server.', 'Error');
            }
        });
    });

    // Hapus DTK
    $('#tabelKelas').on('click', '.hapusDTK', function() {
        if (typeof toastr !== 'undefined') {
            toastr.clear();
            toastr.remove();
        }

        var id = $(this).data('id');
        var nama = $(this).data('namadtk');
        $('#formHapusDTK [name="id"]').val(id);
        $('#namaDTK').text(nama);
        $('#formHapusDTK').attr('action', '<?= base_url('index.php/admin/dtk/doHapus/') ?>' + id);
        $('#mdHapusDtk').modal('show');
    });


    // Submit hapus DTK tanpa redirect penuh agar notifikasi tidak terbawa ke halaman lain
    $('#formHapusDTK').on('submit', function(e) {
        e.preventDefault();

        if (typeof toastr !== 'undefined') {
            toastr.clear();
            toastr.remove();
        }

        var form = $(this);
        var submitBtn = $('#btnSubmitHapusDTK');
        var labelDefault = submitBtn.attr('data-label-default') || '<i class="fa fa-trash mr-1"></i> Hapus';

        submitBtn.html('<i class="fa fa-spinner fa-spin mr-1"></i> Memproses...').prop('disabled', true);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                var pesan = String(response && response.message ? response.message : 'Proses hapus DTK gagal.')
                    .replace(/<\/?[^>]+(>|$)/g, '')
                    .trim();

                if (response && response.status === 'success') {
                    tampilkanToast('success', pesan || 'Data DTK berhasil dihapus.', 'Sukses');

                    form[0].reset();
                    $('#mdHapusDtk').modal('hide');

                    setTimeout(function() {
                        location.reload();
                    }, 700);
                } else {
                    form.find('input[name="xPass"]').val('').focus();
                    tampilkanToast('warning', pesan || 'Password konfirmasi salah. Data DTK tidak dihapus.', 'Peringatan');
                }
            },
            error: function() {
                form.find('input[name="xPass"]').val('').focus();
                tampilkanToast('error', 'Terjadi kesalahan saat menghapus data DTK.', 'Error');
            },
            complete: function() {
                submitBtn.html(labelDefault).prop('disabled', false);
            }
        });
    });

    $('#mdHapusDtk').on('hidden.bs.modal', function() {
        var form = $('#formHapusDTK');
        form[0].reset();
        $('#namaDTK').text('');
        $('#btnSubmitHapusDTK').html($('#btnSubmitHapusDTK').attr('data-label-default')).prop('disabled', false);
    });

    // Ubah status aktif/nonaktif tanpa reload halaman
    $('#tabelKelas').on('click', '.toggleStatusDTK', function(e) {
        e.preventDefault();

        var badge = $(this);
        if (badge.data('loading') === true) {
            return;
        }

        var url = badge.attr('href');
        var statusSekarang = String(badge.data('status'));
        var labelProses = statusSekarang === '1' ? 'Menonaktifkan...' : 'Mengaktifkan...';
        var htmlAwal = badge.html();

        badge.data('loading', true);
        badge.css('pointer-events', 'none');
        badge.html('<i class="fa fa-spinner fa-spin mr-1"></i> ' + labelProses);

        $.ajax({
            url: url,
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    var statusBaru = String(response.data.status_baru);

                    badge.data('status', statusBaru);
                    badge.removeClass('badge-success badge-warning');

                    if (statusBaru === '1') {
                        badge.addClass('badge-success');
                        badge.html('<i class="fa fa-check mr-1"></i> Aktif');
                    } else {
                        badge.addClass('badge-warning');
                        badge.html('<i class="fa fa-ban mr-1"></i> Non Aktif');
                    }

                    tampilkanToast('success', response.message || 'Status DTK berhasil diperbarui.', 'Sukses');
                } else {
                    badge.html(htmlAwal);

                    var pesan = (response.message || 'Status DTK gagal diperbarui.')
                        .replace(/<\/?[^>]+(>|$)/g, '')
                        .trim();

                    tampilkanToast('warning', pesan, 'Peringatan');
                }
            },
            error: function() {
                badge.html(htmlAwal);
                tampilkanToast('error', 'Terjadi kesalahan saat mengubah status DTK.', 'Error');
            },
            complete: function() {
                badge.data('loading', false);
                badge.css('pointer-events', '');
            }
        });
    });

});

// Tambah Data
function tambahData() {
    $('#formDataDTK')[0].reset();
    $('#id_dtk').val('');
    $('#modalLabel').text('Tambah Data DTK');
    $('#xpass').prop('required', true);
    $('#formDataDTK').attr('action', '<?= base_url('index.php/Dtk/simpan') ?>');
    $('#modal-form').modal('show');
}

// Edit Data
function editData(id_dtk) {
    $('#formDataDTK')[0].reset();
    $('#id_dtk').val(id_dtk);
    $('#modalLabel').text('Edit Data DTK');
    $('#xpass').prop('required', false);
    $('#formDataDTK').attr('action', '<?= base_url('index.php/Dtk/simpan') ?>');

    if (typeof toastr !== 'undefined') {
        toastr.clear();
        toastr.remove();
    }

    $.ajax({
        url: "<?= base_url('index.php/admin/dtk/get_data_edit/') ?>" + id_dtk,
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                var d = response.data;
                $('input[name="identitas"]').val(d.identitas);
                $('input[name="nama"]').val(d.nama);
                $('input[name="xuser"]').val(d.xuser);
                $('select[name="level"]').val(d.level);
                $('#modal-form').modal('show');
            } else {
                tampilkanToast('warning', response.message || 'Data DTK tidak ditemukan.', 'Peringatan');
            }
        }
    });
}
</script>