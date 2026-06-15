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
                <h4 class="page-title">Barang</h4>
                <div class="ml-auto text-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Dosen</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Barang</li>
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
            <?php
            // echo "<pre/>";print_r($_SESSION);
//         exit;
            ?>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">


                        <div class="form-group">
                            <div class="row">


                                <h4 for="input" class="col-sm-2 control-label">Mode Tampilan :</h4>
                                <div class="col-sm-4">
                                    <select name="selectTampil" id="select-tampil" class="form-control">
                                        <option value="saya">Tanggung jawab saya</option>
                                        <option value="semua">Semua</option>
                                    </select>
                                    </select>
                                </div>

                            </div>
                        </div>


                        <h4>Barang dalam tanggung jawab dosen :
                            <?= $_SESSION['nama'] ?>
                        </h4>
                    </div>
                    <div class="card-body">
                        <table class="table" id="tb-barang">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Jml Baik</th>
                                    <th>Jml Rsk Ringan</th>
                                    <th>Jml Rsk Berat</th>
                                    <th>Jml Semua</th>
                                    <th>Ruang / Sub Ruang</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- end row -->



            <!-- ============================================================== -->
            <!-- End PAge Content -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Right sidebar -->
            <!-- ============================================================== -->
            <!-- .right-sidebar -->
            <!-- ============================================================== -->
            <!-- End Right sidebar -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Container fluid  -->
        <!-- ============================================================== -->


        <!-- Modal -->
        <div class="modal fade" id="modal-pindah-barang" tabindex="-1" role="dialog" aria-labelledby="modelTitleId"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Usulan pemindahan barang</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <form action="" method="post" id="form-pindah">
                                <!-- <input type="hidden" name="idBarang" id="id-barang"> -->

                                <div class="form-group">
                                    <label for="prev-kode-barang">Kode barang</label>
                                    <input type="text" class="form-control" name="prevKodeBarang" id="prev-kode-barang"
                                        aria-describedby="helpId" placeholder="" readonly>
                                    <small id="" class="form-text text-muted">Nama barang yang akan dipindah.</small>
                                </div>

                                <div class="form-group">
                                    <label for="prev-nama-barang">Nama barang</label>
                                    <input type="text" class="form-control" name="prevNamaBarang" id="prev-nama-barang"
                                        aria-describedby="helpId" placeholder="" readonly>
                                    <small id="" class="form-text text-muted">Nama barang yang akan dipindah.</small>
                                </div>

                                <div class="form-group">
                                    <label for="prevJenisRuang">Jenis Ruang Saat ini :</label>
                                    <select name="prevJenisRuang" id="prevJenisRuang" class="form-control" required=""
                                        readonly>
                                        <option value="">- Pilih Jenis Ruang -</option>
                                        <option value="1">Ruang Kepala Sekolah</option>
                                        <option value="2">Ruang Wakil Kepala Sekolah</option>
                                        <option value="3">Ruang Tata Usaha</option>
                                        <option value="4">Ruang Kepala Lab/Perpus</option>
                                        <option value="5">Ruang Perpustakaan</option>
                                        <option value="6">Ruang Laboratorium</option>
                                        <option value="7">Ruang Kelas</option>
                                        <option value="8">Ruang Dosen</option>
                                        <option value="9">Tempat Ibadah</option>
                                        <option value="10">Ruang Bimbingan Konseling</option>
                                        <option value="11">Ruang UKS</option>
                                        <option value="12">Ruang Osis</option>
                                        <option value="13">Toilet</option>
                                        <option value="14">Gudang</option>
                                    </select>
                                    <div class="help" id="help_prevJenisRuang"></div>
                                </div>

                                <div class="form-group" id="div-prev-detail-lab" style="display: none">
                                    <label for="in-prev-detail-lab">Detail Lab saat ini :</label>
                                    <select name="prevDetailLab" id="in-prev-detail-lab" class="form-control" readonly>
                                        <option value="">- Pilih Laboratorium-</option>
                                        <option value="1">Laboratorium Biologi</option>
                                        <option value="2">Laboratorium Kimia</option>
                                        <option value="3">Laboratorium Fisika</option>
                                        <option value="4">Laboratorium Bahasa</option>
                                        <option value="5">Laboratorium Komputer</option>
                                        <option value="6">Laboratorium IPS</option>
                                    </select>
                                    <div class="help" id="help_prevDetailLab"></div>
                                </div>

                                <div class="form-group" id="div-prev-detail-kelas" style="display: none">
                                    <label for="in-prev-detail-kelas">Detail kelas saat ini : </label>
                                    <select name="prevDetailKelas" id="in-prev-detail-kelas" class="form-control"
                                        readonly>
                                        <option value="">- Pilih Kelas-</option>
                                        <?php
                                        foreach ($kelas as $key => $value) {
                                            echo '<option value="' . $value['id_'] . '">' . $value['namaRuang'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <div class="help" id="help_prevDetailKelas"></div>
                                </div>

                                <h4>Tempat tujuan pemindahan :</h4>
                                <div class="form-group">
                                    <label for="jenisRuang">Jenis Ruang Tujuan : </label>
                                    <select name="jenisRuang" id="jenisRuang" class="form-control" required="">
                                        <option value="">- Pilih Jenis Ruang -</option>
                                        <option value="1">Ruang Kepala Sekolah</option>
                                        <option value="2">Ruang Wakil Kepala Sekolah</option>
                                        <option value="3">Ruang Tata Usaha</option>
                                        <option value="4">Ruang Kepala Lab/Perpus</option>
                                        <option value="5">Ruang Perpustakaan</option>
                                        <option value="6">Ruang Laboratorium</option>
                                        <option value="7">Ruang Kelas</option>
                                        <option value="8">Ruang Dosen</option>
                                        <option value="9">Tempat Ibadah</option>
                                        <option value="10">Ruang Bimbingan Konseling</option>
                                        <option value="11">Ruang UKS</option>
                                        <option value="12">Ruang Osis</option>
                                        <option value="13">Toilet</option>
                                        <option value="14">Gudang</option>
                                    </select>
                                    <div class="help" id="help_jenisRuang"></div>
                                </div>

                                <div class="form-group" id="div-detail-lab" style="display: none">
                                    <label for="in-detail-lab">Tujuan detail Lab.</label>
                                    <select name="detailLab" id="in-detail-lab" class="form-control">
                                        <option value="">- Pilih Laboratorium-</option>
                                        <option value="1">Laboratorium Biologi</option>
                                        <option value="2">Laboratorium Kimia</option>
                                        <option value="3">Laboratorium Fisika</option>
                                        <option value="4">Laboratorium Bahasa</option>
                                        <option value="5">Laboratorium Komputer</option>
                                        <option value="6">Laboratorium IPS</option>
                                    </select>
                                    <div class="help" id="help_detailLab"></div>
                                </div>

                                <div class="form-group" id="div-detail-kelas" style="display: none">
                                    <label for="detailKelas">Tujuan detail kelas</label>
                                    <select name="detailKelas" id="detailKelas" class="form-control">
                                        <option value="">- Pilih Kelas-</option>
                                        <!-- <option value="semua">Semua</option> -->
                                        <?php
                                        foreach ($kelas as $key => $value) {
                                            echo '<option value="' . $value['id_'] . '">' . $value['namaRuang'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <div class="help" id="help_detailKelas"></div>
                                </div>

                                <div class="form-group">
                                    <label for="jmlBaik">Jml Baik</label>
                                    <input type="number" class="form-control" name="jmlBaik" id="jmlBaik"
                                        aria-describedby="helpId" placeholder="" min="0" max="">
                                    <small id="" class="form-text text-muted">Maksimal sesuai jumlah yang ada.</small>
                                    <div class="help" id="help_jmlBaik"></div>
                                </div>

                                <div class="form-group">
                                    <label for="jmlRskRingan">Jml Rusak Ringan</label>
                                    <input type="number" class="form-control" name="jmlRskRingan" id="jmlRskRingan"
                                        aria-describedby="helpId" placeholder="" min="0" max="">
                                    <small id="" class="form-text text-muted">Maksimal sesuai jumlah yang ada.</small>
                                    <div class="help" id="help_jmlRskRingan"></div>
                                </div>

                                <div class="form-group">
                                    <label for="jmlRskBerat">Jml Rusak Berat</label>
                                    <input type="number" class="form-control" name="jmlRskBerat" id="jmlRskBerat"
                                        aria-describedby="helpId" placeholder="" min="0" max="">
                                    <small id="" class="form-text text-muted">Maksimal sesuai jumlah yang ada.</small>
                                    <div class="help" id="help_jmlRskBerat"></div>
                                </div>

                                <div class="form-group">
                                    <label for="keterangan">Keterangan singkat pemindahan</label>
                                    <input type="text" class="form-control" name="keterangan" id="keterangan"
                                        aria-describedby="helpId" placeholder="">
                                    <small id="helpId" class="form-text text-muted">Keterangan singkat tujuan
                                        pemindahan.</small>
                                    <div class="help" id="help_keterangan"></div>
                                </div>


                            </form>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="btn-simpan-pindah">Save</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $('#exampleModal').on('show.bs.modal', event => {
                var button = $(event.relatedTarget);
                var modal = $(this);
                // Use above variables to manipulate the DOM

            });
        </script>
        <script>
            let tabel;
            var title = '<?= 'Data barang' . $_SESSION['nama'] ?>';
            var filename = '<?= 'Data barang' . $_SESSION['nama'] ?>';
            var columns = [0, 1, 2];
            const siteUrl = '<?php echo site_url('dosen/') ?>';
            var urlTabel = siteUrl + "listBarangJs/saya";
            $(document).ready(function () {
                //datatables
                tabel = $('#tb-barang').DataTable({
                    "processing": true, //Feature control the processing indicator.
                    "serverSide": true, //Feature control DataTables' server-side processing mode.
                    "order": [], //Initial no order.
                    "responsive": true,
                    // Load data for the table's content from an Ajax source
                    "ajax": {
                        "url": urlTabel,
                        "type": "POST"
                    },
                    //Set column definition initialisation properties.
                    "columnDefs": [{
                        "targets": [0], //first column / numbering column
                        "orderable": false, //set not orderable
                        className: "text-center"
                    },
                    {
                        "targets": [2], //first column / numbering column
                        "orderable": false, //set not orderable
                        className: "text-left"
                    },
                    ],

                    select: true,
                    dom: 'Blfrtip',
                    lengthMenu: [
                        [10, 5, 1, 100, -1],
                        ['10 Baris', '5 Baris', '1 Baris', '100 Baris', 'Tampil Semua']
                    ],
                    scrollX: true,
                    dom: '<"row"<"col-sm-12 col-md-3"l><"col-sm-12 col-md-6"B><"col-sm-12 col-md-3"f>>' +
                        '<"row"<"col-sm-12"tr>>' +
                        '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    buttons: [
                        {
                            extend: 'copy',
                            text: '<i class="far fa-copy"></i> Copy',
                            titleAttr: 'Copy',
                            className: 'btn btn-default btn-sm',
                            exportOptions: {
                                columns: columns
                            },
                            title: title,
                            footer: true,
                        },
                        {
                            extend: 'csv',
                            title: title,
                            text: '<i class="far fa-file"></i> CSV',
                            titleAttr: 'CSV',
                            className: 'btn btn-default btn-sm',
                            exportOptions: {
                                columns: columns
                            },
                            filename: filename,
                            footer: true,
                        },
                        {
                            extend: 'excel',
                            title: title,
                            text: '<i class="far fa-file-excel"></i> Excel',
                            titleAttr: 'Excel',
                            className: 'btn btn-default btn-sm',
                            exportOptions: {
                                columns: columns
                            },
                            filename: filename,
                            footer: true,
                        },
                        {
                            extend: 'pdf',
                            title: title,
                            oriented: 'potrait',
                            pageSize: 'LEGAL',
                            download: 'open',
                            text: '<i class="far fa-file-pdf"></i> PDF',
                            titleAttr: 'PDF',
                            className: 'btn btn-default btn-sm',
                            exportOptions: {
                                columns: columns
                            },
                            filename: filename,
                            footer: true,
                        },
                        {
                            extend: 'print',
                            title: title,
                            text: '<i class="fas fa-print"></i> Print',
                            titleAttr: 'Print',
                            className: 'btn btn-default btn-sm',
                            exportOptions: {
                                columns: columns
                            },
                            footer: true,
                        },
                        {
                            extend: 'colvis',
                            title: title,
                            text: '<i class="fas fa-columns"></i> Colvis',
                            titleAttr: 'Colvis',
                            className: 'btn btn-default btn-sm',
                            exportOptions: {
                                columns: columns
                            },
                            footer: true,
                        },
                    ],
                });

                // const url_cari = '<?php //echo urldecode($this->uri->segment(4)) ?>';
                // if (url_cari !== '') {
                //     tabel.search(url_cari).draw();
                // }

                
                $('#select-tampil').change(function (e) {
                    // event seleksi mode tampilan barang
                    e.preventDefault();
                    var mode = $(this).val();
                    urlTabel = siteUrl + "listBarangJs/" + mode;
                    // console.log(urlTabel);
                    tabel.ajax.url(urlTabel).load();
                });
                //end datatables

                $('#jenisRuang').change(function (e) {
                    e.preventDefault();
                    var jenisRuang = $(this).val();
                    modeJnsRuang(jenisRuang);
                });

                $('#btn-simpan-pindah').click(function (e) {
                    e.preventDefault();
                    var formData = $('#form-pindah').serialize();
                    $.ajax({
                        type: "POST",
                        url: siteUrl + 'simpanPindah',
                        data: formData,
                        dataType: "JSON",
                        success: function (res) {

                            $(".help").removeClass('text-danger');
                            $(".form-control").removeClass('is-invalid');
                            $(".help").text("");

                            if (res.valid == true) {
                                if (typeof toastr !== 'undefined' && res.message) {
                                    toastr.success(res.message);
                                }
                                setTimeout(function() {
                                    location.href = siteUrl + 'barang';
                                }, 500);
                            }
                            else if (res.info) {
                                $.each(res.info, function (index, val) {
                                    $("#help_" + index).addClass('text-danger');
                                    $("#" + index).addClass('is-invalid');
                                    $("#help_" + index).text(val);
                                })
                            } else if (typeof toastr !== 'undefined') {
                                toastr.error(res.message || 'Proses gagal');
                            }
                        }
                    }); // end ajax

                });

                $('#prevJenisRuang').change(function (e) {
                    e.preventDefault();
                    // menjaga agar previews jenisRuang tidak berubah nilainya
                    $('#prevJenisRuang').val(jnsRuangNow);
                });

                $('#in-prev-detail-lab').change(function (e) {
                    e.preventDefault();
                    // menjaga agar previews detail lab tidak berubah nilainya
                    $('#in-prev-detail-lab').val(detailLabNow);
                });

                $('#in-prev-detail-kelas').change(function (e) {
                    e.preventDefault();
                    // menjaga agar previews detail kelas tidak berubah nilainya
                    $('#in-prev-detail-kelas').val(idRuangNow);
                });

            }); // end jquery

            var jnsRuangNow = "";
            var idRuangNow = '';
            var detailLabNow = "";
            function modalPindah(kodeBarang, namaBarang, jnsRuang, detailLab, idRuang, jmlBaik, jmlRskRingan, jmlRskBerat) {
                // console.log('baik : ' + jmlBaik);
                // console.log('ringan : ' + jmlRskRingan);
                // console.log('berat : ' + jmlRskBerat);
                jnsRuangNow = jnsRuang;
                idRuangNow = idRuang;
                detailLabNow = detailLab;

                $('#prev-kode-barang').val(kodeBarang);
                $('#prev-nama-barang').val(namaBarang);
                $('#prevJenisRuang').val(jnsRuang);
                $('#jmlBaik').attr('max', jmlBaik);
                $('#jmlRskRingan').attr('max', jmlRskRingan);
                $('#jmlRskBerat').attr('max', jmlRskBerat);
                if (detailLab != '' && idRuang == '') {
                    $('#div-prev-detail-lab').show();
                    $('#div-prev-detail-kelas').hide();
                    $('#in-prev-detail-lab').val(detailLab);
                    $('#in-prev-detail-kelas').val("");
                } else if (idRuang != '' && detailLab == '') {
                    $('#div-prev-detail-lab').hide();
                    $('#div-prev-detail-kelas').show();
                    $('#in-prev-detail-lab').val("");
                    $('#in-prev-detail-kelas').val(idRuang);
                } else {
                    $('#div-prev-detail-lab').hide();
                    $('#div-prev-detail-kelas').hide();
                    $('#in-prev-detail-lab').val("");
                    $('#in-prev-detail-kelas').val("");
                }
                $('#modal-pindah-barang').modal('show');
            }

            function modeJnsRuang(jenisRuang) {
                if (jenisRuang == 6) {
                    $('#div-detail-lab').show();
                    $('#div-detail-kelas').hide();
                    $('#detailKelas').val('');
                }
                else if (jenisRuang == 7) {
                    $('#div-detail-kelas').show();
                    $('#div-detail-lab').hide();
                    $('#in-detail-lab').val('');
                }
                else {
                    $('#div-detail-lab').hide();
                    $('#div-detail-kelas').hide();
                    $('#detailKelas').val('');
                    $('#in-detail-lab').val('');
                }
            }
        </script>