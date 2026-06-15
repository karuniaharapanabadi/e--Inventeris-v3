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
                    <i class="mdi mdi-view-dashboard-outline mr-2" style="font-size: 1.4rem;"></i>
                    Dashboard
                </h4>
            </div>
            <div class="col-lg-4 text-lg-right text-center mt-2 mt-lg-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                        <li class="breadcrumb-item">
                            <a href="#" style="color: #bfdbfe; font-weight: 500;">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #fff; font-weight: 600;">
                            Dashboard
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
        <!-- ============================================================== -->
        <!-- Statistik Kartu -->
        <!-- ============================================================== -->
        <div class="row justify-content-center">
            <!-- Pengguna -->
            <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                <div class="card border-0 shadow-sm rounded-lg overflow-hidden" 
                     style="transition: transform 0.3s ease, box-shadow 0.3s ease;"
                     onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 25px rgba(0,0,0,0.15)'"
                     onmouseout="this.style.transform=''; this.style.boxShadow=''">
                    <div class="p-4 text-center" style="background: linear-gradient(135deg, #06b6d4, #0891b2); color: #fff;">
                        <i class="mdi mdi-account-multiple" style="font-size: 3rem; opacity: 0.9;"></i>
                        <h2 class="mt-3 mb-0 font-weight-bold"><?= $jm_pengguna ?></h2>
                        <p class="mb-0 mt-1" style="font-size: 1.1rem; opacity: 0.9;">Pengguna Aktif</p>
                    </div>
                </div>
            </div>

            <!-- Ruangan -->
            <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                <div class="card border-0 shadow-sm rounded-lg overflow-hidden" 
                     style="transition: transform 0.3s ease, box-shadow 0.3s ease;"
                     onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 25px rgba(0,0,0,0.15)'"
                     onmouseout="this.style.transform=''; this.style.boxShadow=''">
                    <div class="p-4 text-center" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff;">
                        <i class="mdi mdi-home-outline" style="font-size: 3rem; opacity: 0.9;"></i>
                        <h2 class="mt-3 mb-0 font-weight-bold"><?= $jm_ruang ?></h2>
                        <p class="mb-0 mt-1" style="font-size: 1.1rem; opacity: 0.9;">Total Ruangan</p>
                    </div>
                </div>
            </div>

            <!-- Usulan Barang -->
            <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                <div class="card border-0 shadow-sm rounded-lg overflow-hidden" 
                     style="transition: transform 0.3s ease, box-shadow 0.3s ease;"
                     onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 25px rgba(0,0,0,0.15)'"
                     onmouseout="this.style.transform=''; this.style.boxShadow=''">
                    <div class="p-4 text-center" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: #fff;">
                        <i class="mdi mdi-package-variant" style="font-size: 3rem; opacity: 0.9;"></i>
                        <h2 class="mt-3 mb-0 font-weight-bold"><?= $jm_barang ?></h2>
                        <p class="mb-0 mt-1" style="font-size: 1.1rem; opacity: 0.9;">Usulan Barang</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- Chat Box -->
        <!-- ============================================================== -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm" 
                     style="border-radius: 16px; overflow: hidden; margin: 0 20px;">
                    <div class="card-header p-4" 
                         style="background: linear-gradient(135deg, #f8fafc, #f1f5f9); border-bottom: 1px solid #e2e8f0;">
                        <h4 class="mb-0" style="font-weight: 700; color: #1e40af;">
                            <i class="mdi mdi-message-processing-outline mr-2" style="color: #3b82f6;"></i>
                            Pengumuman
                            <small class="text-muted ml-2">(Auto-refresh setiap 5 detik)</small>
                        </h4>
                    </div>
                    <div class="card-body p-0">
                        <div class="chat-box" style="height: 320px; overflow-y: auto; padding: 15px;" id="chatContainer">
                            <ul class="chat-list list-unstyled" id="chatList">
                                <!-- Pesan dari AJAX -->
                                <?php 
                                $currentUser = $this->session->userdata('identitas');
                                foreach ($chat as $msg): 
                                    $isMe = ($msg->id_user == $currentUser);
                                ?>
                                <li class="chat-item mb-3 <?= $isMe ? 'text-right' : '' ?>" style="display: flex; flex-direction: <?= $isMe ? 'row-reverse' : 'row' ?>;">
                                    <?php if (!$isMe): ?>
                                    <div class="chat-img mr-3">
                                        <img src="<?= base_url('assets/images/users/1.jpg') ?>" 
                                             alt="user" class="rounded-circle" width="40">
                                    </div>
                                    <?php endif; ?>
                                    <div class="chat-content" style="max-width: 70%;">
                                        <?php if (!$isMe): ?>
                                            <h6 class="font-medium mb-1 text-primary"><?= htmlspecialchars($msg->nama) ?></h6>
                                        <?php endif; ?>
                                        <div class="box p-3 rounded-lg <?= $isMe ? 'bg-primary text-white' : 'bg-light' ?>" 
                                             style="display: inline-block; border-radius: 15px;">
                                            <?= nl2br(htmlspecialchars($msg->pesan)) ?>
                                        </div>
                                        <div class="chat-time mt-1" style="font-size: 0.75rem; color: #94a3b8;">
                                            <span class="timeago" data-time="<?= $msg->waktu ?>"></span>
                                        </div>
                                    </div>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- Form Kirim Pesan -->
                        <?php if (is_akses_pengumuman()) { ?>
                        <form id="formPesan" action="<?= base_url('index.php/tambah/pesan') ?>" method="post">
                            <div class="card-footer bg-white p-3" style="border-top: 1px solid #e2e8f0;">
                                <div class="row align-items-center">
                                    <div class="col-10">
                                        <input type="text" name="pesan" id="inputPesan" 
                                               class="form-control border-0 shadow-none" 
                                               placeholder="Ketik pesan dan tekan Enter..." 
                                               style="font-size: 1rem; padding: 12px;" required>
                                    </div>
                                    <div class="col-2 text-right">
                                        <button type="submit" class="btn btn-primary btn-circle btn-lg" 
                                                style="width: 50px; height: 50px;">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <?php } // end is_akses_pengumuman ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- JavaScript - Auto Refresh Chat + Waktu Relatif -->
<!-- ============================================================== -->
<script>
// Format waktu relatif (X menit lalu)
function timeAgo(time) {
    const now = new Date();
    const past = new Date(time);
    const diff = Math.floor((now - past) / 1000);
    if (diff < 60) return 'Baru saja';
    if (diff < 3600) return Math.floor(diff/60) + ' menit lalu';
    if (diff < 86400) return Math.floor(diff/3600) + ' jam lalu';
    return Math.floor(diff/86400) + ' hari lalu';
}

// Update waktu relatif
function updateTimeAgo() {
    $('.timeago').each(function() {
        const time = $(this).data('time');
        $(this).text(timeAgo(time));
    });
}

// Muat ulang chat
function loadChat() {
    $.get('<?= base_url("index.php/get/chat") ?>', function(data) {
        $('#chatList').html(data);
        updateTimeAgo();
        const chatContainer = $('#chatContainer');
        if (chatContainer.scrollTop() + chatContainer.innerHeight() >= chatContainer[0].scrollHeight - 50) {
            chatContainer.scrollTop(chatContainer[0].scrollHeight);
        }
    });
}

// Kirim pesan
$('#formPesan').submit(function(e) {
    e.preventDefault();
    const btn = $(this).find('button');
    const input = $('#inputPesan');
    const pesan = input.val().trim();
    if (!pesan) return;

    btn.html('<i class="fa fa-spinner fa-spin"></i>').prop('disabled', true);
    $.post($(this).attr('action'), { pesan: pesan }, function() {
        input.val('');
        btn.html('<i class="fas fa-paper-plane"></i>').prop('disabled', false);
        loadChat();
    }).fail(function() {
        alert('Gagal mengirim pesan.');
        btn.html('<i class="fas fa-paper-plane"></i>').prop('disabled', false);
    });
});

// Enter = kirim
$('#inputPesan').keypress(function(e) {
    if (e.which == 13) {
        $('#formPesan').submit();
        return false;
    }
});

// Auto refresh setiap 5 detik
setInterval(loadChat, 5000);
$(document).ready(function() {
    updateTimeAgo();
    setInterval(updateTimeAgo, 60000); // Update setiap menit
    loadChat();
});
</script>