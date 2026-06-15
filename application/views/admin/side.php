<aside class="left-sidebar" data-sidebarbg="skin5" 
       style="background: linear-gradient(90deg, #1a4971, #2c7be5); 
               box-shadow: 0 2px 10px rgba(0,0,0,0.15); 
               border-bottom: 1px solid rgba(255,255,255,0.1);">
    
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav" class="p-t-30">

                <!-- Logo Mini di Sidebar (Opsional) -->
                <!-- <li class="sidebar-item p-3 text-center d-none d-lg-block">
                    <div style="display: inline-flex; align-items: center; gap: 10px;">
                        <img width="28" src="<?= base_url('assets/');?>images/logo_instansi.png" 
                             alt="logo" style="border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.3);">
                        <span style="color: #fff; font-weight: 700; font-size: 1.1rem; 
                                     text-shadow: 0 1px 3px rgba(0,0,0,0.5); 
                                     font-family: 'Poppins', sans-serif;">
                            E-Inventaris
                        </span>
                    </div>
                </li> -->

                <!-- Dashboard -->
                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark d-flex align-items-center 
                              <?= ($this->uri->segment(2) == '' || $this->uri->segment(2) == 'index') ? 'active' : '' ?>"
                       href="<?= base_url('index.php/admin') ?>" 
                       style="border-radius: 10px; margin: 5px 10px; padding: 12px 15px; 
                              transition: all 0.3s ease; color: #bbdefb;"
                       onmouseover="this.style.background='rgba(100,150,255,0.25)'; this.style.transform='translateX(5px)'"
                       onmouseout="this.style.background=''; this.style.transform=''">
                        <i class="mdi mdi-view-dashboard" style="font-size: 1.4rem; color: #64b5f6;"></i>
                        <span class="hide-menu ml-3" style="font-weight: 500;">Dashboard</span>
                    </a>
                </li>

                <?php if (pg_admin()): ?>

                    <!-- Setting Dropdown -->
                    <li class="sidebar-item">
                        <a class="sidebar-link has-arrow waves-effect waves-dark d-flex align-items-center"
                           href="javascript:void(0)" aria-expanded="false"
                           style="border-radius: 10px; margin: 5px 10px; padding: 12px 15px; 
                                  transition: all 0.3s ease; color: #bbdefb;"
                           onmouseover="this.style.background='rgba(100,150,255,0.25)'; this.style.transform='translateX(5px)'"
                           onmouseout="this.style.background=''; this.style.transform=''">
                            <i class="mdi mdi-settings" style="font-size: 1.4rem; color: #4caf50;"></i>
                            <span class="hide-menu ml-3" style="font-weight: 500;">Setting</span>
                        </a>
                        <ul aria-expanded="false" class="collapse first-level" 
                            style="background: rgba(0,0,0,0.15); border-radius: 8px; margin: 0 15px; padding: 5px 0;">
                            <li class="sidebar-item">
                                <a href="<?= base_url('index.php/admin/ruang') ?>" class="sidebar-link d-flex align-items-center"
                                   style="padding: 10px 20px; border-radius: 8px; color: #e0e0e0; 
                                          transition: all 0.2s ease;"
                                   onmouseover="this.style.background='rgba(255,255,255,0.15)'; this.style.color='#fff'"
                                   onmouseout="this.style.background=''; this.style.color=''">
                                    <i class="mdi mdi-kodi" style="font-size: 1.2rem; color: #ff9800;"></i>
                                    <span class="hide-menu ml-2">Ruang</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a href="<?= base_url('index.php/admin/dtk') ?>" class="sidebar-link d-flex align-items-center"
                                   style="padding: 10px 20px; border-radius: 8px; color: #e0e0e0;"
                                   onmouseover="this.style.background='rgba(255,255,255,0.15)'; this.style.color='#fff'"
                                   onmouseout="this.style.background=''; this.style.color=''">
                                    <i class="mdi mdi-human-male-female" style="font-size: 1.2rem; color: #9c27b0;"></i>
                                    <span class="hide-menu ml-2">DTK</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a href="<?= base_url('index.php/adminBarang') ?>" class="sidebar-link d-flex align-items-center"
                                   style="padding: 10px 20px; border-radius: 8px; color: #e0e0e0;"
                                   onmouseover="this.style.background='rgba(255,255,255,0.15)'; this.style.color='#fff'"
                                   onmouseout="this.style.background=''; this.style.color=''">
                                    <i class="mdi mdi-animation" style="font-size: 1.2rem; color: #2196f3;"></i>
                                    <span class="hide-menu ml-2">Barang</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Input Sarpras -->
                    <?php 
                    $sidebarInputSarprasLi = (isset($sidebar) && $sidebar == 'inputSarpras') ? 'selected' : '';
                    $sidebarInputSarprasA = (isset($sidebar) && $sidebar == 'inputSarpras') ? 'active' : '';
                    ?>
                    <li class="sidebar-item <?= $sidebarInputSarprasLi ?>">
                        <a class="sidebar-link waves-effect waves-dark d-flex align-items-center <?= $sidebarInputSarprasA ?>"
                           href="<?= site_url('admin/input') ?>"
                           style="border-radius: 10px; margin: 5px 10px; padding: 12px 15px; 
                                  transition: all 0.3s ease; color: #bbdefb;"
                           onmouseover="this.style.background='rgba(100,150,255,0.25)'; this.style.transform='translateX(5px)'"
                           onmouseout="this.style.background=''; this.style.transform=''">
                            <i class="mdi mdi-arrow-up-bold-hexagon-outline" style="font-size: 1.4rem; color: #ff5722;"></i>
                            <span class="hide-menu ml-3" style="font-weight: 500;">Input Sarpras</span>
                        </a>
                    </li>

                <?php endif; ?>

                <?php if (pg_guru()): ?>
                    <li class="sidebar-item">
                        <a class="sidebar-link waves-effect waves-dark d-flex align-items-center"
                           href="<?= base_url('index.php/Dosen/barang') ?>"
                           style="border-radius: 10px; margin: 5px 10px; padding: 12px 15px; 
                                  transition: all 0.3s ease; color: #bbdefb;"
                           onmouseover="this.style.background='rgba(100,150,255,0.25)'; this.style.transform='translateX(5px)'"
                           onmouseout="this.style.background=''; this.style.transform=''">
                            <i class="mdi mdi-airplay" style="font-size: 1.4rem; color: #00bcd4;"></i>
                            <span class="hide-menu ml-3" style="font-weight: 500;">Barang</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link waves-effect waves-dark d-flex align-items-center"
                           href="<?= base_url('index.php/Dosen/pindahBarang') ?>"
                           style="border-radius: 10px; margin: 5px 10px; padding: 12px 15px; 
                                  transition: all 0.3s ease; color: #bbdefb;"
                           onmouseover="this.style.background='rgba(100,150,255,0.25)'; this.style.transform='translateX(5px)'"
                           onmouseout="this.style.background=''; this.style.transform=''">
                            <i class="mdi mdi-swap-horizontal" style="font-size: 1.4rem; color: #ff9800;"></i>
                            <span class="hide-menu ml-3" style="font-weight: 500;">Pindah Barang</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (pg_admin() || pg_kepsek()): ?>
                    <li class="sidebar-item">
                        <a class="sidebar-link waves-effect waves-dark d-flex align-items-center"
                           href="<?= site_url('AdminPindahBarang') ?>"
                           style="border-radius: 10px; margin: 5px 10px; padding: 12px 15px; 
                                  transition: all 0.3s ease; color: #bbdefb;"
                           onmouseover="this.style.background='rgba(100,150,255,0.25)'; this.style.transform='translateX(5px)'"
                           onmouseout="this.style.background=''; this.style.transform=''">
                            <i class="mdi mdi-airplay" style="font-size: 1.4rem; color: #9c27b0;"></i>
                            <span class="hide-menu ml-3" style="font-weight: 500;">Kelola Pindah Barang</span>
                        </a>
                    </li>

                    <!-- Laporan Dropdown -->
                    <li class="sidebar-item">
                        <a class="sidebar-link has-arrow waves-effect waves-dark d-flex align-items-center"
                           href="javascript:void(0)" aria-expanded="false"
                           style="border-radius: 10px; margin: 5px 10px; padding: 12px 15px; 
                                  transition: all 0.3s ease; color: #bbdefb;"
                           onmouseover="this.style.background='rgba(100,150,255,0.25)'; this.style.transform='translateX(5px)'"
                           onmouseout="this.style.background=''; this.style.transform=''">
                            <i class="mdi mdi-file-document" style="font-size: 1.4rem; color: #e91e63;"></i>
                            <span class="hide-menu ml-3" style="font-weight: 500;">Laporan</span>
                        </a>
                        <ul aria-expanded="false" class="collapse first-level"
                            style="background: rgba(0,0,0,0.15); border-radius: 8px; margin: 0 15px; padding: 5px 0;">
                            <li class="sidebar-item">
                                <a href="<?= site_url('AdminLapRuang') ?>" class="sidebar-link d-flex align-items-center"
                                   style="padding: 10px 20px; border-radius: 8px; color: #e0e0e0;"
                                   onmouseover="this.style.background='rgba(255,255,255,0.15)'; this.style.color='#fff'"
                                   onmouseout="this.style.background=''; this.style.color=''">
                                    <i class="mdi mdi-kodi" style="font-size: 1.2rem; color: #ff9800;"></i>
                                    <span class="hide-menu ml-2">Ruang</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a href="<?= site_url('AdminLapBarang') ?>" class="sidebar-link d-flex align-items-center"
                                   style="padding: 10px 20px; border-radius: 8px; color: #e0e0e0;"
                                   onmouseover="this.style.background='rgba(255,255,255,0.15)'; this.style.color='#fff'"
                                   onmouseout="this.style.background=''; this.style.color=''">
                                    <i class="mdi mdi-animation" style="font-size: 1.2rem; color: #2196f3;"></i>
                                    <span class="hide-menu ml-2">Barang</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

            </ul>
        </nav>
    </div>
</aside>