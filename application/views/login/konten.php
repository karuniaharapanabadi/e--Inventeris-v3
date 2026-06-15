<div class="main-wrapper">
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <div id="ts-error" class="flash_error" data-flash_error="<?php echo $this->session->flashdata('error'); ?>"></div>

    <div class="auth-wrapper d-flex no-block justify-content-center align-items-center" 
         style="background: url('<?= base_url('assets/'); ?>images/background/login.jpg') no-repeat center center fixed; background-size: cover; min-height: 100vh; padding: 20px;">
       
        <div class="auth-box" 
             style="background: rgba(30, 30, 50, 0.85); 
                    backdrop-filter: blur(10px); 
                    border: 1px solid rgba(100, 150, 255, 0.3); 
                    border-radius: 16px; 
                    width: 100%; 
                    max-width: 420px; 
                    padding: 40px 30px; 
                    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4); 
                    color: #fff;">
             
            <div class="text-center mb-4">
                <h3 style="font-weight: 700; color: #64b5f6; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">SISTEM INVENTARIS QRCODE</h3>
                <h5 style="color: #bbdefb; font-weight: 500;">POLITEKNIK BHAKTI SEMESTA SALATIGA</h5>
            </div>

            <div class="text-center mb-4">
                <div style="display: inline-block; 
                            padding: 12px; 
                            background: rgba(255, 255, 255, 0.15); 
                            border-radius: 50%; 
                            backdrop-filter: blur(5px); 
                            transition: all 0.3s ease;">
                    <img width="80" src="<?= base_url('assets/'); ?>images/logo_instansi.png" 
                         alt="logo" 
                         style="border-radius: 50%; 
                                box-shadow: 0 4px 12px rgba(0,0,0,0.3); 
                                transition: transform 0.3s ease;"
                         onmouseover="this.style.transform='scale(1.1)'"
                         onmouseout="this.style.transform='scale(1)'">
                </div>
            </div>

            <form class="form-horizontal" id="loginform" action="<?php echo base_url() ?>" method="post">
                <div class="row">
                    <div class="col-12">
                        <?php echo form_error('xuser', '<small class="text-danger">', '</small>'); ?>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text" 
                                      style="background: #4caf50; color: white; border: none;">
                                    <i class="ti-user"></i>
                                </span>
                            </div>
                            <input type="text" name="xuser" id="xuser" 
                                   class="form-control form-control-lg" 
                                   placeholder="Username" 
                                   value="<?php echo set_value('xuser') ?>"
                                   style="background: rgba(255,255,255,0.1); 
                                          border: 1px solid rgba(100,150,255,0.4); 
                                          color: #fff; 
                                          border-radius: 8px;">
                        </div>

                        <?php echo form_error('xpass', '<small class="text-danger">', '</small>'); ?>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text" 
                                      style="background: #ffb300; color: white; border: none;">
                                    <i class="ti-lock"></i>
                                </span>
                            </div>
                            <input type="password" name="xpass" id="xpass" 
                                   class="form-control form-control-lg form-password" 
                                   placeholder="Password" 
                                   value="<?php echo set_value('xpass') ?>"
                                   style="background: rgba(255,255,255,0.1); 
                                          border: 1px solid rgba(100,150,255,0.4); 
                                          color: #fff; 
                                          border-radius: 8px;">
                        </div>

                        <div class="mb-3">
                            <input type="checkbox" class="form-checkbox" onclick="togglePassword()">
                            <span style="color: #bbdefb; font-size: 0.9rem;"> Tampilkan Password</span>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" 
                            class="btn btn-lg btn-block" 
                            style="background: linear-gradient(90deg, #4caf50, #66bb6a); 
                                   color: white; 
                                   font-weight: 600; 
                                   border: none; 
                                   border-radius: 50px; 
                                   padding: 12px; 
                                   box-shadow: 0 4px 15px rgba(76, 175, 80, 0.4); 
                                   transition: all 0.3s ease;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(76,175,80,0.5)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(76,175,80,0.4)'">
                        <i class="ti-arrow-right mr-2"></i> Login
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordField = document.getElementById('xpass');
    passwordField.type = passwordField.type === 'password' ? 'text' : 'password';
}
</script>

<style>
::placeholder { color: #bbdefb !important; opacity: 0.8; }
.form-control:focus {
    background: rgba(255,255,255,0.15) !important;
    border-color: #64b5f6 !important;
    box-shadow: 0 0 0 0.2rem rgba(100, 150, 255, 0.25) !important;
    color: #fff !important;
}
</style>