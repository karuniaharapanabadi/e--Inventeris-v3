<style>
  #tampilan th {
    text-align: center;
    vertical-align: middle;
    padding: 2px;
  }

  #tampilan td {
    padding: 2px;
    vertical-align: middle;
  }

  /* Default: jangan mirror/flip.
     Catatan: beberapa webcam desktop justru keluarnya mirrored.
     Untuk kasus itu, JS akan menambahkan class .desktop-unmirror agar arah gerak kembali normal. */
  #preview {
    transform: none !important;
    -webkit-transform: none !important;
  }
  #preview.desktop-unmirror{
    transform: scaleX(-1) !important;
    -webkit-transform: scaleX(-1) !important;
  }

  /* Toast sederhana untuk notifikasi scan (non-blocking, tanpa tombol OK) */
  #scan-toast {
    position: fixed;
    left: 50%;
    bottom: 18px;
    transform: translateX(-50%);
    z-index: 99999;
    max-width: 92vw;
    padding: 10px 14px;
    border-radius: 12px;
    color: #fff;
    font-size: 14px;
    box-shadow: 0 6px 18px rgba(0,0,0,.2);
    display: none;
  }


  /* ===== Overlay scan frame (lebih halus, rasa alat scanner) ===== */
  #camera-wrap{position:relative; width:100%; max-width:620px; border-radius:16px; overflow:hidden; background:#000;}
  #preview{width:100%; height:auto; display:block; background:#000;}
  /* Vignette/dim di luar bingkai */
  .dim{position:absolute; background:rgba(0,0,0,.52); z-index:3; pointer-events:none;}
  @supports ((-webkit-backdrop-filter: blur(6px)) or (backdrop-filter: blur(6px))) {
    .dim{background:rgba(0,0,0,.24); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);} 
  }
  #scanFrame{position:absolute; left:50%; top:50%; width:min(82%, 360px); aspect-ratio:1/1;
    transform:translate(-50%,-50%); border-radius:18px; z-index:4; pointer-events:none;}
  #scanFrame:before{content:""; position:absolute; inset:0; border:1px solid rgba(255,255,255,.22); border-radius:18px;}
  #scanFrame .corner{position:absolute; width:24px; height:24px; border:3px solid rgba(255,255,255,.92);
    filter: drop-shadow(0 0 8px rgba(255,255,255,.35)); animation: cornerPulse 1.7s ease-in-out infinite;}
  #scanFrame .c1{left:-2px; top:-2px; border-right:none; border-bottom:none; border-top-left-radius:10px;}
  #scanFrame .c2{right:-2px; top:-2px; border-left:none; border-bottom:none; border-top-right-radius:10px;}
  #scanFrame .c3{left:-2px; bottom:-2px; border-right:none; border-top:none; border-bottom-left-radius:10px;}
  #scanFrame .c4{right:-2px; bottom:-2px; border-left:none; border-top:none; border-bottom-right-radius:10px;}
  @keyframes cornerPulse{0%,100%{opacity:.7; transform:scale(1)}50%{opacity:1; transform:scale(1.04)}}

  /* Garis scan (lebih "glow", seperti alat scanner) */
  #scanLine{position:absolute; left:14px; right:14px; height:3px; top:14px;
    background: linear-gradient(90deg, rgba(255,255,255,0), rgba(255,255,255,.95), rgba(255,255,255,0));
    box-shadow:0 0 18px rgba(255,255,255,.55); border-radius:999px;
    animation: scanlineMove 2.1s cubic-bezier(.4,0,.2,1) infinite;}
  @keyframes scanlineMove{0%{top:14px; opacity:.15}50%{top:calc(100% - 18px); opacity:1}100%{top:14px; opacity:.15}}
  /* Hint teks sengaja dihapus (lebih mirip alat scanner) */

  /* Tombol senter (torch) */
  #btnTorch{position:absolute; right:10px; top:10px; z-index:10; border:none; padding:8px 10px;
    border-radius:999px; background:rgba(0,0,0,.55); color:#fff; display:none; align-items:center; gap:8px;
    box-shadow:0 6px 18px rgba(0,0,0,.25);} 
  #btnTorch.on{background:rgba(255,193,7,.95); color:#222;}
  #btnTorch:active{transform: scale(0.98);} 

  /* Mobile: bikin kamera penuh lebar (biar overlay & efek terlihat jelas) */
  @media (max-width: 767.98px){
    #camera-wrap{max-width:none;}
  }
</style>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script> -->
<!-- <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script> -->
<script src="<?php echo base_url('assets/QrCodeReader/instascan.min.js'); ?>"></script>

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
        <h4 class="page-title">Input Sarpras</h4>
        <div class="ml-auto text-right">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Input Sarpras</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
  <!-- ============================================================== -->
  <!-- End Bread crumb and right sidebar toggle -->
  <!-- ============================================================== -->

  <div class="container-fluid">
    <!-- ============================================================== -->
    <!-- Start Page Content -->
    <!-- ============================================================== -->
    <h1>QRCODE READER</h1>
    <div class="row">

      <div class="col-12 col-md-6">

        <div id="camera-hint" style="margin:8px 0; font-size:13px;"></div>
        <div id="scan-toast" aria-live="polite"></div>

        <div id="camera-wrap">
          <video id="preview" playsinline muted></video>

          <button id="btnTorch" type="button" title="Senter">🔦 <span>Senter</span></button>

          <div id="dimTop" class="dim"></div>
          <div id="dimLeft" class="dim"></div>
          <div id="dimRight" class="dim"></div>
          <div id="dimBottom" class="dim"></div>

          <div id="scanFrame">
            <div class="corner c1"></div>
            <div class="corner c2"></div>
            <div class="corner c3"></div>
            <div class="corner c4"></div>
            <div id="scanLine"></div>
          </div>
        </div>
        <script type="text/javascript">
          var countScanned = 0;

          // =========================
          // Beep helper (success/fail)
          // - Success: dua nada naik (lebih "positive")
          // - Fail   : dua nada turun (warning)
          // Catatan: beberapa browser mobile butuh interaksi user dulu agar audio boleh diputar.
          // Kita "unlock" audio saat user menyentuh layar pertama kali.
          // =========================
          let _audioCtx = null;
          function _getAudioCtx() {
            if (!_audioCtx) {
              const AC = window.AudioContext || window.webkitAudioContext;
              if (!AC) return null;
              _audioCtx = new AC();
            }
            return _audioCtx;
          }

          function _unlockAudioOnce() {
            const ctx = _getAudioCtx();
            if (!ctx) return;
            if (ctx.state === 'suspended') {
              ctx.resume().catch(function() {});
            }
            window.removeEventListener('touchstart', _unlockAudioOnce, true);
            window.removeEventListener('click', _unlockAudioOnce, true);
          }
          window.addEventListener('touchstart', _unlockAudioOnce, true);
          window.addEventListener('click', _unlockAudioOnce, true);

          function _beep(freq, durationMs, type, gain) {
            const ctx = _getAudioCtx();
            if (!ctx) return;
            try {
              const o = ctx.createOscillator();
              const g = ctx.createGain();
              o.type = type || 'sine';
              o.frequency.value = freq;
              g.gain.value = gain || 0.08;
              o.connect(g);
              g.connect(ctx.destination);
              o.start();
              setTimeout(function() {
                o.stop();
              }, durationMs);
            } catch (e) {
              // ignore audio errors
            }
          }

          function beepSuccess() {
            // dua nada naik
            _beep(880, 80, 'sine', 0.08);
            setTimeout(function() {
              _beep(1320, 90, 'sine', 0.08);
            }, 90);
            // Getar lebih terasa seperti alat scanner
            if (navigator.vibrate) navigator.vibrate([45, 30, 45]);
          }

          function beepFail() {
            // dua nada turun (lebih "warning")
            _beep(220, 120, 'square', 0.06);
            setTimeout(function() {
              _beep(160, 140, 'square', 0.06);
            }, 130);
            if (navigator.vibrate) navigator.vibrate([60, 40, 60]);
          }

          // Notifikasi non-blocking (mengganti alert, supaya beep/getar tidak "nunggu OK")
          function showScanToast(message, kind) {
            var el = document.getElementById('scan-toast');
            if (!el) return;
            el.textContent = message;
            // warna indikator
            if (kind === 'success') el.style.background = 'rgba(27,94,32,.92)';
            else if (kind === 'error') el.style.background = 'rgba(176,0,32,.92)';
            else el.style.background = 'rgba(0,0,0,.78)';

            el.style.display = 'block';
            clearTimeout(window.__scanToastTimer);
            window.__scanToastTimer = setTimeout(function() {
              el.style.display = 'none';
            }, 1600);

          }


          // ===== Scan overlay layout (dim/blur luar bingkai) =====
          function layoutScanOverlay() {
            var wrap = document.getElementById('camera-wrap');
            var frame = document.getElementById('scanFrame');
            var top = document.getElementById('dimTop');
            var left = document.getElementById('dimLeft');
            var right = document.getElementById('dimRight');
            var bottom = document.getElementById('dimBottom');
            if (!wrap || !frame || !top || !left || !right || !bottom) return;

            var w = wrap.clientWidth;
            var h = wrap.clientHeight;
            if (!w || !h) return;

            var fr = frame.getBoundingClientRect();
            var wr = wrap.getBoundingClientRect();
            var fx = fr.left - wr.left;
            var fy = fr.top - wr.top;
            var fw = fr.width;
            var fh = fr.height;

            // top
            top.style.left = '0px';
            top.style.top = '0px';
            top.style.width = w + 'px';
            top.style.height = Math.max(0, fy) + 'px';
            // left
            left.style.left = '0px';
            left.style.top = Math.max(0, fy) + 'px';
            left.style.width = Math.max(0, fx) + 'px';
            left.style.height = Math.max(0, fh) + 'px';
            // right
            right.style.left = Math.max(0, fx + fw) + 'px';
            right.style.top = Math.max(0, fy) + 'px';
            right.style.width = Math.max(0, w - (fx + fw)) + 'px';
            right.style.height = Math.max(0, fh) + 'px';
            // bottom
            bottom.style.left = '0px';
            bottom.style.top = Math.max(0, fy + fh) + 'px';
            bottom.style.width = w + 'px';
            bottom.style.height = Math.max(0, h - (fy + fh)) + 'px';
          }

          // ===== Torch + Auto Zoom (best effort) =====
          let _videoTrack = null;
          let _torchOn = false;

          async function _syncTrackAndEnhance() {
            const video = document.getElementById('preview');
            if (!video) return;
            const stream = video.srcObject;
            if (!stream || !stream.getVideoTracks) return;
            const tracks = stream.getVideoTracks();
            if (!tracks || !tracks.length) return;
            _videoTrack = tracks[0];

            // Auto zoom (kalau didukung)
            try {
              const caps = _videoTrack.getCapabilities ? _videoTrack.getCapabilities() : {};
              if (caps && typeof caps.zoom !== 'undefined') {
                const min = (caps.zoom && typeof caps.zoom.min !== 'undefined') ? caps.zoom.min : 1;
                const max = (caps.zoom && typeof caps.zoom.max !== 'undefined') ? caps.zoom.max : 1;
                // target zoom 2x (atau semampunya)
                const target = Math.min(max, Math.max(min, 2));
                await _videoTrack.applyConstraints({ advanced: [{ zoom: target }] });
              }
            } catch (e) {
              // ignore zoom errors
            }

            // Torch button (kalau didukung)
            try {
              const caps = _videoTrack.getCapabilities ? _videoTrack.getCapabilities() : {};
              const btn = document.getElementById('btnTorch');
              // Catatan: Torch biasanya hanya boleh di HTTPS (secure context) dan jika device mendukung.
              if (btn && caps && caps.torch && window.isSecureContext) {
                btn.style.display = 'flex';
                btn.classList.toggle('on', _torchOn);
                btn.onclick = async function() {
                  _torchOn = !_torchOn;
                  try {
                    await _videoTrack.applyConstraints({ advanced: [{ torch: _torchOn }] });
                  } catch (e) {
                    // kalau gagal, kembalikan state
                    _torchOn = !_torchOn;
                  }
                  btn.classList.toggle('on', _torchOn);
                };
              } else if (btn) {
                btn.style.display = 'none';
              }
            } catch (e) {
              // ignore torch errors
            }
          }


          const site_url = "<?= site_url('Qr') ?>";
          const kodeBarang = "<?= $kode ?>";
          const kondisiBarang = "<?= $kondisiBarang ?>";

          let scanner = new Instascan.Scanner({
            video: document.getElementById('preview')
          });

          scanner.addListener('scan', function(content) {
            // alert(content + ' berhasil di scan!');
            if (content == kodeBarang) {
              beepSuccess();
              showScanToast('Scan barang dengan kode ' + kodeBarang + ' berhasil.', 'success');
              countScanned++;
              document.getElementById("count-scanned").value = countScanned;
            } else {
              beepFail();
              showScanToast('Scan gagal. QR tidak sesuai dengan kode ' + kodeBarang + '.', 'error');
            }

          });

          (function() {
            var hintEl = document.getElementById('camera-hint');
            // Banyak browser mobile mensyaratkan HTTPS untuk akses kamera (kecuali localhost).
            var isLocalhost = (location.hostname === 'localhost' || location.hostname === '127.0.0.1');
            if (!window.isSecureContext && !isLocalhost) {
              if (hintEl) {
                hintEl.innerHTML = '<b>Kamera tidak bisa dibuka.</b><br>Browser mobile biasanya hanya mengizinkan kamera jika URL memakai <b>HTTPS</b>. Untuk testing lokal via IP, gunakan tunnel HTTPS (mis. ngrok/Cloudflare) atau aktifkan flag Chrome: <code>chrome://flags/#unsafely-treat-insecure-origin-as-secure</code> lalu tambahkan origin ini: <code>' + location.origin + '</code>.';
                hintEl.style.color = '#b00020';
              }
            } else {
              if (hintEl) {
                hintEl.textContent = 'Meminta izin kamera...';
                hintEl.style.color = '#333';
              }
            }

            Instascan.Camera.getCameras().then(function(cameras) {
              if (cameras.length > 0) {
                // Helper: coba nyalakan kamera satu per satu sampai berhasil.
                function startWithFallback(cameraList) {
                  var idx = 0;
                  function tryNext(lastErr) {
                    if (idx >= cameraList.length) {
                      // Semua gagal
                      throw lastErr || new Error('Tidak bisa mengakses kamera');
                    }
                    var cam = cameraList[idx++];
                    return scanner.start(cam).catch(function(err){
                      // Lanjut coba kamera berikutnya
                      return tryNext(err);
                    });
                  }
                  return tryNext(null);
                }

                // Prioritaskan kamera belakang (environment) jika tersedia.
                // Di desktop/laptop, label kamera kadang kosong sampai izin diberikan.
                var preferred = cameras.find(function(c) {
                  return (c && c.name && /back|rear|environment/i.test(c.name));
                });

                // Urutan percobaan:
                // 1) kamera belakang (kalau ada)
                // 2) kamera pertama (umumnya webcam)
                // 3) sisanya
                var ordered = [];
                if (preferred) ordered.push(preferred);
                if (cameras[0] && ordered.indexOf(cameras[0]) === -1) ordered.push(cameras[0]);
                cameras.forEach(function(c){ if (ordered.indexOf(c) === -1) ordered.push(c); });

                startWithFallback(ordered).then(function(){
                  if (hintEl) {
                    hintEl.textContent = 'Kamera aktif. Arahkan QR ke kamera.';
                    hintEl.style.color = '#1b5e20';
                  }

                  // Beberapa webcam desktop tampil mirrored (gerak kiri/kanan jadi terbalik).
                  // Untuk desktop/laptop, kita flip balik agar arah gerak normal.
                  try {
                    var isMobileUA = /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent);
                    var pv = document.getElementById('preview');
                    if (pv && !isMobileUA) pv.classList.add('desktop-unmirror');
                  } catch(e) {}

                  // Siapkan overlay & fitur kamera (zoom/torch) setelah stream siap
                  setTimeout(function(){
                    layoutScanOverlay();
                    _syncTrackAndEnhance();
                  }, 250);

                  window.addEventListener('resize', function(){
                    setTimeout(layoutScanOverlay, 150);
                  });
                  var v = document.getElementById('preview');
                  if (v) {
                    v.addEventListener('loadedmetadata', function(){
                      setTimeout(layoutScanOverlay, 150);
                    });
                  }
                }).catch(function(err){
                  console.error(err);
                  if (hintEl) {
                    var extra = '';
                    // NotReadableError biasanya karena kamera sedang dipakai aplikasi lain.
                    if (err && (err.name === 'NotReadableError' || /NotReadableError/i.test(err.message || ''))) {
                      extra = '<br><small>Catatan: error ini biasanya terjadi jika kamera sedang dipakai aplikasi lain (Zoom/Meet/Teams/Camera), atau izin kamera diblokir. Tutup aplikasi lain lalu refresh halaman.</small>';
                    }
                    hintEl.innerHTML = '<b>Gagal menyalakan kamera.</b> Pastikan izin kamera diaktifkan untuk situs ini. Detail: <code>' + (err && err.message ? err.message : err) + '</code>' + extra;
                    hintEl.style.color = '#b00020';
                  }
                });
              } else {
                console.error('No cameras found.');
                if (hintEl) {
                  hintEl.textContent = 'Tidak ada kamera yang terdeteksi di perangkat ini.';
                  hintEl.style.color = '#b00020';
                }
              }
            }).catch(function(e) {
              console.error(e);
              if (hintEl) {
                hintEl.innerHTML = '<b>Gagal mengakses daftar kamera.</b> Detail: <code>' + (e && e.message ? e.message : e) + '</code>';
                hintEl.style.color = '#b00020';
              }
            });
          })();
        </script>
        <button type="button" class="btn btn-secondary" onclick="window.history.back()">⬅️ Kembali </button>
      </div>

      <div class="col-12 col-md-6">
        <div class="container">
          <!-- <form id="form-data-barang"> -->
          <div class="row">
            <div class="col-12 mb-3">
              <div class="form-group">
                <label for="kode-barang">KODE BARANG:</label>
                <input class="form-control" type="text" id="kode-barang" value="<?= $kode ?>" readonly>
              </div>
            </div>

            <div class="col-12 mb-3">
              <div class="form-group">
                <label for="nama-barang">Nama barang:</label>
                <input class="form-control" type="text" id="nama-barang" value="<?= $namaBarang ?>" readonly>
              </div>
            </div>

            <div class="col-12 mb-3">
              <div class="form-group">
                <label for="kondisi-barang">Kondisi barang:</label>
                <input class="form-control" type="text" id="kondisi-barang" value="<?= $kondisiBarang ?>" readonly>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 col-12 mb-3">
              <div class="form-group">
                <label for="count-scanned">Jumlah Scanned:</label>
                <input class="form-control" type="text" id="count-scanned" value="0" readonly>
              </div>
            </div>
            <div class="col-md-6 d-none d-md-block">
            </div>
          </div>

          <hr>

          <div class="row">
            <div class="col-12 mb-3">
              <button type="button" id="btnSimpan" class="btn btn-primary" onclick="simpan()">Simpan</button>
            </div>
          </div>
          <!-- </form> -->
        </div>
      </div>

    </div>
    <!-- ============================================================== -->
    <!-- End PAge Content -->
    <!-- ============================================================== -->
  </div>

  <script>
    // fungsi simpan 
    function simpan() {
      // alert(site_url);
      let data = {
        kodeBarang: $('#kode-barang').val(),
        jumlahBarang: $('#count-scanned').val(),
        kondisiBarang: $('#kondisi-barang').val(),
      }

      $.ajax({
        type: "POST",
        url: site_url + "/simpanScan",
        data: {
          data: data
        },
        dataType: "JSON",
        success: function(r) {
          if (r.status == 'sukses') {
            window.history.back();
          }
        }

      }).fail(function(xhr, status, error) {
        //IF request failed.
        var errorMessage = xhr.status + ': ' + xhr.statusText
        console.log('Error - ' + errorMessage);
      });
    } // end fungsi simpan
  </script>