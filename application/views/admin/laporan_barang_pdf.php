<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Barang</title>
</head>
<body>

    <style>
        .tabel-pdf {
            width: 95%; /* Sesuaikan lebar tabel */
            margin: auto; /* Membuat tabel berada di tengah */
            border-collapse: collapse;
        }
        .tabel-pdf th{
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        .tabel-pdf td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }

        .tabel-ket {
            width: 90%; /* Sesuaikan lebar tabel */
            margin: auto; /* Membuat tabel berada di tengah */
            border-collapse: collapse;
        }

        .tabel-ket .ket-kiri {
            border: 0px solid black;
            padding: 10px;
            text-align: left;
            width: 60%;
        }

        .tabel-ket .ket-kanan {
            border: 0px solid black;
            padding: 10px;
            text-align: center;
            width: 40%;
        }
    </style>

    <h2 style="text-align: center;">Laporan Cetak Barang</h2>

    <div >
    <table class="tabel-pdf">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jenis Ruang / Sub Ruang</th>
                <th>Jml Semua / Baik / Rsk Ringan / Rsk Berat</th>
                <th>Kebutuhan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($barang as $key => $val) {
                echo '<tr>'.
                        '<td style="text-align:center;">'.$no.'</td>'.
                        '<td>'.$val['kodeBarang'].'</td>'.
                        '<td>'.$val['namaBarang'].'</td>'.
                        '<td>'.$val['namaJenisRuang'].' / '.$val['namaSubRuang'].'</td>'.
                        '<td>'.$val['jmlSemua'].' / '.$val['jmlBaik'].' / '.$val['jmlRskRingan'].' / '.$val['jmlRskBerat'].'</td>'.
                        '<td>'.$val['detailLab'].'</td>'.
                    '</tr>';
                $no++;
            }
            ?>
        </tbody>
    </table>
    </div> 
    <!-- end div table -->
    <br><br><br>
    <?php
    // echo "<pre/>";
    // print_r($barang[0]); 
    // print_r($_SESSION);
    ?>
    <table class="tabel-ket">
        <tr>
            <td class="ket-kiri"></td>
            <td class="ket-kanan">Semarang, <?= date('d-m-Y') ?></td>
        </tr>
        <tr>
            <td class="ket-kiri"></td>
            <td class="ket-kanan"></td>
        </tr>
        <tr>
            <td class="ket-kiri"></td>
            <td class="ket-kanan"></td>
        </tr>
        <tr>
            <td class="ket-kiri"></td>
            <td class="ket-kanan"></td>
        </tr>
        <tr>
            <td class="ket-kiri"></td>
            <td class="ket-kanan"><?= $_SESSION['nama'] ?></td>
        </tr>

    </table>
</body>
</html>