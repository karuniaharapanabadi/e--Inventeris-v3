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
                <h4 class="page-title">Laporan Barang</h4>
                <div class="ml-auto text-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Laporan</a></li>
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
                        <h4>Laporan Barang
                        </h4>
                        <a href="<?= site_url('AdminLapBarang/printPdf') ?>" target="_blank" class="btn btn-info">Cetak <i class="mdi mdi-printer"></i> </a>
                    </div>
                    <div class="card-body" id="area-cetak">
                        <table class="table" id="tb-barang">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang </th>
                                    <th>Jenis Ruang </th>
                                    <th>Sub Ruang </th>
                                    <th>Jml Semua</th>
                                    <th>Jml Baik</th>
                                    <th>Jml Rsk Ringan</th>
                                    <th>Jml Rsk Berat</th>
                                    <th>Kebutuhan</th>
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


        <script>
            let tabel;
            var title = '<?= 'Data Pindah Barang' . $_SESSION['nama'] ?>';
            var filename = '<?= 'Data Pindah Barang' . $_SESSION['nama'] ?>';
            var columns = [0, 1, 2, 4, 5, 6, 7, 8];
            const siteUrl = '<?php echo site_url('AdminLapBarang/') ?>';
            $(document).ready(function () {
                //datatables
                tabel = $('#tb-barang').DataTable({
                    "processing": true, //Feature control the processing indicator.
                    "serverSide": true, //Feature control DataTables' server-side processing mode.
                    "order": [], //Initial no order.
                    "responsive": true,
                    // Load data for the table's content from an Ajax source
                    "ajax": {
                        "url": siteUrl + "listLapBarangJs",
                        "type": "POST"
                    },
                    //Set column definition initialisation properties.
                    "columnDefs": [{
                        "targets": [0], //first column / numbering column
                        "orderable": false, //set not orderable
                        className: "text-center"
                    },
                    {
                        "targets": [8], //first column / numbering column
                        "orderable": true, //set not orderable
                        className: "text-center"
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

                const url_cari = '<?= urldecode($this->uri->segment(4)) ?>';
                if (url_cari !== '') {
                    tabel.search(url_cari).draw();
                }


                //end datatables


                $('#btn-cetak-laporan').click(function (e) {
                    e.preventDefault();
                    printJS({
                        printable: 'tb-barang', // Menggunakan ID elemen
                        type: 'html'
                    });

                });

            });//jquery end

        </script>