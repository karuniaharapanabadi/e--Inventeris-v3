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
                <h4 class="page-title">Pindah Barang</h4>
                <div class="ml-auto text-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Pindah Barang</li>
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
                        <h4>Kelola Usulan Pemindahan Barang
                        </h4>

                    </div>
                    <div class="card-body">
                        <table class="table" id="tb-barang">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang / Kode Barang</th>
                                    <th>Pengusul</th>
                                    <th>Ruang / Sub Ruang Sebelumnya</th>
                                    <th>Ruang / Sub Ruang Sesudahnya</th>
                                    <th>Jml Baik</th>
                                    <th>Jml Rsk Ringan</th>
                                    <th>Jml Rsk Berat</th>
                                    <th>Status</th>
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
            var columns = [0, 1, 2,4,5,6,7,8];
            const siteUrl = '<?php echo site_url('AdminPindahBarang/') ?>';
            $(document).ready(function () {
                //datatables
                tabel = $('#tb-barang').DataTable({
                    "processing": true, //Feature control the processing indicator.
                    "serverSide": true, //Feature control DataTables' server-side processing mode.
                    "order": [], //Initial no order.
                    "responsive": true,
                    // Load data for the table's content from an Ajax source
                    "ajax": {
                        "url": siteUrl + "listPindahBarangJs",
                        "type": "POST"
                    },
                    //Set column definition initialisation properties.
                    "columnDefs": [{
                        "targets": [0], //first column / numbering column
                        "orderable": false, //set not orderable
                        className: "tengah"
                    },
                    {
                        "targets": [8], //first column / numbering column
                        "orderable": false, //set not orderable
                        className: "nowrap"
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

                // $('#tb-barang .ubah-persetujuan').change(function (e) { 
                //     e.preventDefault();
                //     var persetujuan = $(this).val();
                //     console.log(persetujuan);
                // });

                $('#tb-barang').on('change', '.ubah-persetujuan', function () {
                    var persetujuan = $(this).val();
                    // var rowData = tabel.row($(this).closest('tr')).data();
                    var persetujuanId = $(this).attr('id');
                    // console.log("Selected Category:", persetujuan,' : ',persetujuanId);
                    // console.log("Row Data:", rowData);
                    if (persetujuan == '') {
                        return;
                    }
                    
                    let dataPersetujuan = {persetujuan : persetujuan,
                    id:persetujuanId};
                    $.ajax({
                        type: "POST",
                        url: siteUrl + 'simpanPersetujuanJs',
                        data: dataPersetujuan,
                        dataType: "JSON",
                        success: function (res) {
                            if (res.status == true) {
                                tabel.ajax.reload(false);
                            }
                            else {
                                // alert(JSON.stringify(res));
                                alert('Ada masalah dengan program.');
                            }
                        }
                    }); // end ajax
                });

            });//jquery end

            // function changePersetujuan(id){
            //     var persetujuan = $('#setuju-'+id).val();
            //     console.log(id);
            //     console.log('persetujuan : '+persetujuan);
            // }
        </script>