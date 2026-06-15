<!-- All Jquery & JS (URUTAN INI WAJIB!) -->
<script src="<?= base_url('assets/template/admin/');?>assets/libs/jquery/dist/jquery.min.js"></script>
<script src="<?= base_url('assets/template/admin/');?>assets/libs/popper.js/dist/umd/popper.min.js"></script>
<script src="<?= base_url('assets/template/admin/');?>assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="<?= base_url('assets/template/admin/');?>assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
<script src="<?= base_url('assets/template/admin/');?>assets/extra-libs/sparkline/sparkline.js"></script>
<script src="<?= base_url('assets/template/admin/');?>dist/js/waves.js"></script>
<script src="<?= base_url('assets/template/admin/');?>dist/js/sidebarmenu.js"></script>
<script src="<?= base_url('assets/template/admin/');?>dist/js/custom.min.js"></script>
<script src="<?= base_url('assets/template/admin/');?>assets/extra-libs/multicheck/datatable-checkbox-init.js"></script>
<script src="<?= base_url('assets/template/admin/');?>assets/extra-libs/multicheck/jquery.multicheck.js"></script>
<script src="<?= base_url('assets/template/admin/');?>assets/extra-libs/DataTables/datatables.min.js"></script>
<script src="<?= base_url('assets/template/admin/');?>assets/libs/toastr/build/toastr.min.js"></script>
<script src="<?= base_url('assets/template/admin/');?>assets/libs/inputmask/dist/min/jquery.inputmask.bundle.min.js"></script>
<script src="<?= base_url('assets/template/admin/');?>dist/js/pages/mask/mask.init.js"></script>
<script src="<?= base_url('assets/template/admin/');?>assets/libs/select2/dist/js/select2.full.min.js"></script>
<script src="<?= base_url('assets/template/admin/');?>assets/libs/select2/dist/js/select2.min.js"></script>
<script src="<?= base_url()?>assets/myJs/print.min.js"></script>

<!-- FLASH TOASTR -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof toastr === 'undefined') {
            return;
        }

        toastr.options = {
            closeButton: true,
            progressBar: true,
            preventDuplicates: true,
            newestOnTop: true,
            timeOut: 2200,
            extendedTimeOut: 500,
            tapToDismiss: true
        };

        var errorEl = document.querySelector('.flash_data_error');
        var successEl = document.querySelector('.flash_data_success_redirect');
        var error = errorEl ? (errorEl.getAttribute('data-flash_error') || '').trim() : '';
        var success = successEl ? (successEl.getAttribute('data-flash_success') || '').trim() : '';
        var flashValue = error || success;
        var flashKey = 'inventaris_last_flash_message';

        try {
            if (flashValue && flashValue !== 'null' && sessionStorage.getItem(flashKey) !== flashValue) {
                if (error && error !== 'null') {
                    toastr.error(error);
                }

                if (success && success !== 'null') {
                    toastr.success(success);
                }

                sessionStorage.setItem(flashKey, flashValue);
            }
        } catch (e) {
            if (error && error !== 'null') {
                toastr.error(error);
            }

            if (success && success !== 'null') {
                toastr.success(success);
            }
        }

        if (errorEl) {
            errorEl.setAttribute('data-flash_error', '');
        }

        if (successEl) {
            successEl.setAttribute('data-flash_success', '');
        }

        window.addEventListener('pagehide', function() {
            toastr.clear();
            toastr.remove();
        });

        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                toastr.clear();
                toastr.remove();
            }
        });
    });
</script>
<div class="flash_data_error" data-flash_error="<?= htmlspecialchars((string) $this->session->flashdata('error'), ENT_QUOTES, 'UTF-8'); ?>"></div>
<div class="flash_data_success_redirect" data-flash_success="<?= htmlspecialchars((string) $this->session->flashdata('success_redirect'), ENT_QUOTES, 'UTF-8'); ?>"></div>

<!-- ============================================================== -->
<!-- Topbar header - MODERN & ELEGANT (Hanya HTML + Inline Style) -->
<!-- ============================================================== -->
<header class="topbar" data-navbarbg="skin5" 
        style="background: linear-gradient(90deg, #1a4971, #2c7be5); 
               box-shadow: 0 2px 10px rgba(0,0,0,0.15); 
               border-bottom: 1px solid rgba(255,255,255,0.1);">
    <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        
        <!-- NAVBAR HEADER (Logo + Mobile Toggle) -->
        <div class="navbar-header" data-logobg="skin6" 
             style="background: rgba(255,255,255,0.08); backdrop-filter: blur(8px);">
            
            <!-- Mobile Menu Toggle -->
            <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"
               style="color: #fff; font-size: 1.4rem;">
                <i class="ti-menu ti-close"></i>
            </a>

            <!-- Logo -->
<a class="navbar-brand d-flex align-items-center justify-content-center justify-content-md-start" href="<?= base_url() ?>">
    <!-- Logo Icon -->
    <b class="logo-icon p-l-10">
        <img width="34" src="<?= base_url('assets/');?>images/logo_instansi.png" 
             alt="logo" class="light-logo" 
             style="border-radius: 6px; 
                    box-shadow: 0 2px 6px rgba(0,0,0,0.3); 
                    transition: transform 0.3s ease;"
             onmouseover="this.style.transform='scale(1.1)'"
             onmouseout="this.style.transform='scale(1)'">
    </b>

    <!-- Logo Text - Hanya Muncul Saat Sidebar Full -->
    <span class="logo-text ml-2 hide-when-mini" 
          style="white-space: nowrap; overflow: hidden; transition: all 0.3s ease;">
        <span style="
            font-size: 1.35rem; 
            font-weight: 700; 
            color: #ffffff; 
            text-shadow: 0 1px 3px rgba(0,0,0,0.5); 
            letter-spacing: 0.5px;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        ">e-Inventaris</span>
    </span>
</a>

            <!-- Mobile More Toggle -->
            <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)" 
               data-toggle="collapse" data-target="#navbarSupportedContent"
               style="color: #fff; font-size: 1.3rem;">
                <i class="ti-more"></i>
            </a>
        </div>

        <!-- NAVBAR COLLAPSE -->
        <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
            
            <!-- LEFT NAV -->
            <ul class="navbar-nav float-left mr-auto">
                
                <!-- Sidebar Toggle (Desktop) -->
                <li class="nav-item d-none d-md-block">
                    <a class="nav-link sidebartoggler waves-effect waves-light" 
                       href="javascript:void(0)" data-sidebartype="mini-sidebar"
                       style="color: #fff; font-size: 1.5rem; padding: 0 18px;">
                        <i class="mdi mdi-menu"></i>
                    </a>
                </li>

                <!-- Search Box -->
                <li class="nav-item search-box">
                    <a class="nav-link waves-effect waves-light" href="javascript:void(0)"
                       style="color: #fff;">
                        <i class="ti-search"></i>
                    </a>
                    <form class="app-search position-absolute" 
                          style="background: rgba(255,255,255,0.95); 
                                 border-radius: 50px; 
                                 box-shadow: 0 4px 15px rgba(0,0,0,0.2); 
                                 padding: 5px 15px; 
                                 min-width: 280px;">
                        <input type="text" class="form-control" placeholder="Cari data..." 
                               style="border: none; outline: none; font-size: 0.95rem;">
                        <a class="srh-btn" style="color: #666;"><i class="ti-close"></i></a>
                    </form>
                </li>
            </ul>

            <!-- RIGHT NAV -->
            <ul class="navbar-nav float-right">

                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" 
                       href="#" data-toggle="dropdown" 
                       style="padding: 0 12px; display: flex; align-items: center;">
                        <img src="<?= base_url('assets/template/admin/');?>assets/images/users/1.jpg" 
                             alt="user" class="rounded-circle" width="36"
                             style="border: 2.5px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
                        <span class="ml-2 d-none d-lg-inline-block" 
                              style="color: #fff; font-weight: 500; font-size: 0.95rem;">
                            <?= $this->session->userdata('nama') ?: 'User'; ?>
                        </span>
                    </a>

                    <!-- Dropdown Menu -->
                    <div class="dropdown-menu dropdown-menu-right user-dd animated flipInY"
                         style="background: #fff; 
                                border: none; 
                                border-radius: 12px; 
                                box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
                                min-width: 220px; 
                                overflow: hidden;">
                        
                        <!-- User Info -->
                        <div class="d-flex align-items-center p-3" 
                             style="background: linear-gradient(135deg, #667eea, #764ba2); color: #fff;">
                            <img src="<?= base_url('assets/template/admin/');?>assets/images/users/1.jpg" 
                                 class="rounded-circle" width="50">
                            <div class="ml-3">
                                <h6 class="mb-0"><?= $this->session->userdata('nama') ?></h6>
                                <small><?= $this->session->userdata('level') ?></small>
                            </div>
                        </div>

                        <a class="dropdown-item" href="<?= base_url('index.php/admin/profile') ?>"
                           style="color: #333; padding: 12px 20px; border-bottom: 1px solid #eee;">
                            <i class="ti-user mr-2" style="color: #667eea;"></i> Profil Saya
                        </a>

                        <a class="dropdown-item text-danger" href="<?= base_url('index.php/login/logout') ?>"
                           style="color: #e74c3c; padding: 12px 20px; font-weight: 500;">
                            <i class="fa fa-power-off mr-2"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>