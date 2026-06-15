<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Ruangan</title>
</head>
<body>

    <style>
        .tabel-pdf {
            width: 90%; /* Sesuaikan lebar tabel */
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

    <h2 style="text-align: center;">Laporan Cetak Ruangan</h2>

    <div >
    <table class="tabel-pdf">
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis</th>
                <th>Sub Ruang</th>
                <th>Pengelola</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($ruang as $key => $val) {
                echo '<tr>'.
                        '<td style="text-align:center;">'.$no.'</td>'.
                        '<td>'.$val['namaRuang'].'</td>'.
                        '<td>'.$val['namaSubRuang'].'</td>'.
                        '<td>'.$val['namaPengelola'].'</td>'.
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
    // print_r($ruang[1]); 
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