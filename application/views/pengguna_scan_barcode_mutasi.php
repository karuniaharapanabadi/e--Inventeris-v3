<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QrCode Reader with Camera</title>

    <link href="<?= base_url('assets/template/admin/'); ?>assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css"
        rel="stylesheet">
    <!-- <script src="<?php //echo base_url('assets/barcode/quagaReader/') ?>jquery-3.6.0.min.js"></script> -->
    <script src="<?= base_url('assets/barcode/quagaReader/') ?>quagga.min.js"></script>
</head>

<body class="text-center">
    <h1>Barcode Reader with Camera</h1>

    <button id="start-scan" class="btn btn btn-primary m-2">Start Scan</button>
    <button id="stop-scan" class="btn btn btn-danger m-2">Stop Scan</button>
    <button onclick="history.back()" class="btn btn btn-secondary m-2">Kembali</button>
    <button onclick="simpan()" id="btn-simpan" class="btn btn btn-info m-2" disabled>Simpan</button>
    <div class="h4 text-warning" id="info-scan-pemindahan"> Penyimpanan hanya bisa dilakukan setelah jumlah barcode yang
        di scan sama dengan jumlah barang yang diusulkan pindah.</div>
    <hr />
    <input type="hidden" name="idUsulan" id="id-usulan" value="<?= $idUsulan ?>">
    <p>Kode barang: <input type="text" id="kode-barang" value="<?= $kode ?>" readonly>
    <p>Nama barang: <input type="text" id="nama-barang" value="<?= $namaBarang ?>" readonly>
    <p>Kondisi barang: <input type="text" id="kondisi-barang" value="<?= $kondisiBarang ?>" readonly>
    <p>Jumlah Usulan: <input type="text" id="jml-usulan" value="<?= $jmlUsulan ?>" readonly>


    <p>
        Jumlah di scan : <input type="text" id="count-scanned" value="0" readonly>
    </p>

    <div id="scanner-container"
        style="width: 90%; height: 300px; margin-top: 20px; justify-content: center; align-items: center;"></div>

    <script>
        const siteUrl = "<?= site_url('Dosen/') ?>";
        // var jmlDiScan = '';
        const jmlUsulan = '<?= $jmlUsulan ?>';
        var countScanned = 0;

        periksaJumlahScanUsulan();

        $(document).ready(function () {
            let isScanning = false; // Untuk mengontrol apakah scanner berjalan
            
            const kodeBarcode = '<?= $kode ?>';
            let lastScanned = null; // Variabel untuk menyimpan waktu pemindaian terakhir
            const scanDelay = 2000; // Delay dalam milidetik untuk mencegah deteksi ganda

            // Memulai pemindaian
            function startScanner() {
                if (isScanning) return; // Mencegah inisialisasi ganda
                isScanning = true;

                Quagga.init({
                    inputStream: {
                        name: "Live",
                        type: "LiveStream",
                        target: document.querySelector('#scanner-container')
                    },
                    decoder: {
                        readers: ["code_128_reader"], // Pembaca Code 128
                        multiple: false
                    },
                    locate: true,
                    halfSample: true // Menambah performa pada kamera dengan resolusi rendah
                }, function (err) {
                    if (err) {
                        console.log(err);
                        isScanning = false;
                        return;
                    }
                    Quagga.start();
                });

                // Menambahkan Validasi dengan Callback onProcessed untuk Memastikan Barcode Terlihat
                //Callback ini dapat membantu memastikan bahwa barcode yang dideteksi benar-benar sesuai.
                Quagga.onProcessed(function (result) {
                    const drawingCtx = Quagga.canvas.ctx.overlay;
                    const drawingCanvas = Quagga.canvas.dom.overlay;

                    if (result) {
                        if (result.boxes) {
                            drawingCtx.clearRect(0, 0, drawingCanvas.width, drawingCanvas.height);
                            result.boxes.filter(box => box !== result.box)
                                .forEach(box => {
                                    Quagga.ImageDebug.drawPath(box, { x: 0, y: 1 }, drawingCtx, { color: "green", lineWidth: 2 });
                                });
                        }
                    }
                });

                //Filter Hasil Deteksi Berdasarkan Pola Teks

                //Jika hasil deteksi mengandung karakter yang tidak sesuai, Anda bisa menambahkan filter untuk hanya menerima angka atau karakter tertentu.
                Quagga.onDetected(function (result) {
                    var codeScanned = result.codeResult.code;

                    // Filter hasil agar hanya menerima kode numerik
                    if (/^[0-9A-Za-z]+$/.test(codeScanned)) {
                        let currentTime = new Date().getTime();
                        if (lastScanned && (currentTime - lastScanned < scanDelay)) return;

                        lastScanned = currentTime;
                        stopScanner();
                        countingScanned(codeScanned);
                    } else {
                        console.log("Kode tidak valid:", codeScanned);
                    }
                });



                // Saat barcode terdeteksi
                Quagga.onDetected(function (result) {
                    var codeScanned = result.codeResult.code;

                    // Cek waktu untuk mencegah deteksi ganda dalam waktu singkat
                    let currentTime = new Date().getTime();
                    if (lastScanned && (currentTime - lastScanned < scanDelay)) {
                        return; // Abaikan jika deteksi terjadi dalam jangka waktu delay
                    }

                    lastScanned = currentTime; // Perbarui waktu pemindaian terakhir
                    stopScanner();
                    countingScanned(codeScanned);
                });
            } // end start scanner

            function countingScanned(codeScanned) {
                // fungsi hitung jumlah di scan

                if (codeScanned == kodeBarcode) {
                    countScanned += 1;
                    $('#count-scanned').val(countScanned);

                    console.log('Kode : ' + codeScanned);
                    console.log('Jumlah di scan : ' + countScanned);
                    console.log('Jumlah usulan : ' + jmlUsulan);
                    periksaJumlahScanUsulan();
                } else {
                    alert('Kode barcode tidak sesuai.');
                }
            }

            

            // Fungsi untuk menghentikan scanner
            function stopScanner() {
                if (!isScanning) return; // Mencegah penghentian jika belum dimulai
                Quagga.stop(); // Menghentikan Quagga
                isScanning = false;

                // Menghentikan semua track video untuk menutup kamera
                let videoElement = document.querySelector("video");
                if (videoElement && videoElement.srcObject) {
                    let stream = videoElement.srcObject;
                    let tracks = stream.getTracks();
                    tracks.forEach(track => track.stop());
                    videoElement.srcObject = null;
                }
            }

            // Tombol mulai pemindaian
            $('#start-scan').on('click', function () {
                startScanner();
            });

            // Tombol berhenti pemindaian
            $('#stop-scan').on('click', function () {
                stopScanner();
                // $('#count-scanned').val('0'); // Reset jumlah jika dibutuhkan
            });
        }); // end jquery 

        function periksaJumlahScanUsulan(){
                // periksa perbandingan jumlah yang sudah di scan dengan jumlah usulan pemindahan.
                if (countScanned == jmlUsulan) {
                        $('#start-scan').attr("disabled", true);
                        $('#btn-simpan').attr("disabled", false);

                        $('#info-scan-pemindahan').text('Jumlah scan dan jumlan pemindahan sudah sesuai. Tidak dapat melakukan scanning lagi. Silahkan klik tombol simpan.');
                    }
            }

        function simpan() {
            let data = {
                idUsulan: $('#id-usulan').val(),
                kodeBarang: $('#kode-barang').val(),
                jumlahBarang: $('#count-scanned').val(),
                kondisiBarang: $('#kondisi-barang').val(),
            }
            $.ajax({
                type: "POST",
                url: siteUrl + "simpanScanPindahValidasi",
                data: data,
                dataType: "JSON",
                success: function (r) {
                    if (r.status == 'sukses') {
                        window.history.back();
                    }
                }

            }).fail(function (xhr, status, error) {
                //IF request failed.
                var errorMessage = xhr.status + ': ' + xhr.statusText
                alert('Error - ' + errorMessage);
            });
        }

    </script>
</body>

</html>