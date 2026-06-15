<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Reader with Camera</title>

    <link href="<?= base_url('assets/template/admin/'); ?>assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css"
        rel="stylesheet">
    <script src="<?php echo base_url('assets/barcode/quagaReader/') ?>jquery-3.6.0.min.js"></script>
    <script src="<?= base_url('assets/barcode/quagaReader/') ?>quagga.min.js"></script>
</head>

<body>
    <h1>Barcode Reader with Camera</h1>

    <button id="start-scan">Start Scan</button>
    <button id="stop-scan" class="btn btn-info">Stop Scan</button>
    <button onclick="history.back()">Kembali</button>
    <button onclick="simpan()">Simpan</button>

    <p>Kode barang: <input type="text" id="kode-barang" value="<?= $kode ?>" readonly>
    <p>Nama barang: <input type="text" id="nama-barang" value="<?= $namaBarang ?>" readonly>
    <p>Kondisi barang: <input type="text" id="kondisi-barang" value="<?= $kondisiBarang ?>" readonly>


    <p>
        Jumlah : <input type="text" id="count-scanned" value="0" readonly>
    </p>

    <div id="scanner-container" style="width: 100%; height: 300px; margin-top: 20px;"></div>

    <script>
        const base_url = "<?= site_url('Barcode/') ?>";
        $(document).ready(function () {
            let isScanning = false; // Untuk mengontrol apakah scanner berjalan
            var countScanned = 0;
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
                console.log('Kode : ' + codeScanned);
                console.log('Jumlah : ' + countScanned);

                if (codeScanned == kodeBarcode) {
                    countScanned += 1;
                    $('#count-scanned').val(countScanned);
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
                $('#count-scanned').val('0'); // Reset jumlah jika dibutuhkan
            });
        }); // end jquery 

        function simpan() {
            let data = {
                kodeBarang: $('#kode-barang').val(),
                jumlahBarang: $('#count-scanned').val(),
                kondisiBarang: $('#kondisi-barang').val(),
            }
            $.ajax({
                type: "POST",
                url: base_url + "simpanScan",
                data: { data: data },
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