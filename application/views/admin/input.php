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
 <i class="mdi mdi-keyboard-outline mr-2" style="font-size: 1.4rem;"></i>
 Input
 </h4>
 </div>
 <div class="col-lg-4 text-lg-right text-center mt-2 mt-lg-0">
 <nav aria-label="breadcrumb">
 <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
 <li class="breadcrumb-item">
 <a href="#" style="color: #bfdbfe; font-weight: 500;">Home</a>
 </li>
 <li class="breadcrumb-item active" aria-current="page" style="color: #fff; font-weight: 600;">
 Input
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
 <div class="row justify-content-center">
 <div class="col-lg-8 col-xl-6">

 <!-- Card Form -->
 <div class="card border-0 shadow-sm" 
 style="border-radius: 16px; overflow: hidden;">
 <div class="card-body p-5" 
 style="background: linear-gradient(135deg, #f8fafc, #f1f5f9);">
 <h5 class="card-title text-center mb-4" 
 style="font-weight: 700; color: #1e40af; font-size: 1.4rem;">
 <i class="mdi mdi-home-search-outline mr-2" style="color: #3b82f6;"></i>
 Pilih Ruang untuk Input Sarpras
 </h5>

 <?php echo form_open('admin/input_barang', ['method' => 'get', 'id' => 'formInputRuang']); ?>

 <!-- Jenis Ruang -->
 <div class="form-group">
 <label class="font-weight-bold text-dark">
 <i class="mdi mdi-office-building mr-2" style="color: #3b82f6;"></i>
 Pilih Jenis Ruang
 </label>
 <select name="jenisRuang" id="jenisRuang" class="form-control form-control-lg" required 
 style="border-radius: 12px; padding: 12px 16px; font-size: 1rem; border: 2px solid #e2e8f0; transition: all 0.3s ease;">
 <option value="">- Pilih Jenis Ruang -</option>
 <!-- Admin -->
 <?php if (pg_admin()): ?>
 <?php foreach ($jnsRuang as $value): ?>
 <option value="<?= $value['idRuang'] ?>"><?= $value['jnsRuang'] ?></option>
 <?php endforeach; ?>
 <?php endif; ?>

 <!-- Kepsek -->
 <?php if (pg_kepsek()): ?>
 <option value="1">Ruang Kepala Sekolah</option>
 <?php endif; ?>

 <!-- Wakasek -->
 <?php if (pg_wakasek()): ?>
 <option value="2">Ruang Wakil Kepala Sekolah</option>
 <?php endif; ?>

 <!-- Katas -->
 <?php if (pg_katas()): ?>
 <option value="4">Ruang Tata Laksana Sekolah</option>
 <?php endif; ?>

 <!-- Kapus -->
 <?php if (pg_kapus()): ?>
 <option value="5">Ruang Perpustakaan</option>
 <?php endif; ?>

 <!-- Kalab & Pelab -->
 <?php if (pg_kalab() || pg_pelab()): ?>
 <option value="6">Ruang Laboratorium</option>
 <?php endif; ?>

 <!-- Wali -->
 <?php if (pg_wali()): ?>
 <option value="7">Ruang Kelas</option>
 <?php endif; ?>

 <!-- BK -->
 <?php if (pg_bk()): ?>
 <option value="10">Ruang Bimbingan Konseling</option>
 <?php endif; ?>

 <!-- UKS -->
 <?php if (pg_uks()): ?>
 <option value="11">Ruang UKS</option>
 <?php endif; ?>
 </select>
 </div>

 <!-- Detail Lab (Hidden by default) -->
 <div class="form-group" id="detail-lab" style="display: none;">
 <label class="font-weight-bold text-dark">
 <i class="mdi mdi-flask-outline mr-2" style="color: #f59e0b;"></i>
 Pilih Laboratorium
 </label>
 <select name="detail-lab" id="det" class="form-control form-control-lg" 
 style="border-radius: 12px; padding: 12px 16px; font-size: 1rem; border: 2px solid #e2e8f0;">
 <option value="">- Pilih Laboratorium -</option>
 <?php if (pg_admin() || pg_kalab()): ?>
 <?php foreach ($laboratorium as $labo): ?>
 <option value="<?= $labo->lab ?>"><?= $labo->jnsRuang ?></option>
 <?php endforeach; ?>
 <?php endif; ?>
 <?php if (pg_pelab()): ?>
 <?php foreach ($laboratorium as $labo1): ?>
 <option value="<?= $labo1->detailLabo ?>"><?= $labo1->namaRuang ?></option>
 <?php endforeach; ?>
 <?php endif; ?>
 </select>
 </div>

 <!-- Detail Kelas (Hidden by default) -->
 <div class="form-group" id="detail-kelas" style="display: none;">
 <label class="font-weight-bold text-dark">
 <i class="mdi mdi-google-classroom mr-2" style="color: #10b981;"></i>
 Pilih Kelas
 </label>
 <select name="detail-kls" id="detail-kls" class="form-control form-control-lg" 
 style="border-radius: 12px; padding: 12px 16px; font-size: 1rem; border: 2px solid #e2e8f0;">
 <option value="">- Pilih Kelas -</option>
 <?php foreach ($kelas as $kls): ?>
 <option value="<?= $kls->id_ ?>"><?= $kls->namaRuang ?></option>
 <?php endforeach; ?>
 </select>
 </div>

 <!-- Tombol Tampilkan -->
 <div id="tampil" style="display: none; margin-top: 20px;">
 <button type="submit" class="btn btn-primary btn-block btn-lg"
 style="border-radius: 50px; padding: 14px; font-weight: 600; font-size: 1.1rem; 
 box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4); 
 transition: all 0.3s ease;">
 <i class="fa fa-search mr-2"></i> Tampilkan Data
 </button>
 </div>

 <?php echo form_close(); ?>
 </div>
 </div>
 </div>
 </div>
 </div>
</div>

<!-- ============================================================== -->
<!-- JavaScript - Show/Hide & Animasi Halus -->
<!-- ============================================================== -->
<script>
$(document).ready(function() {
 var $jenisRuang = $('#jenisRuang');
 var $detailLab = $('#detail-lab');
 var $detailKelas = $('#detail-kelas');
 var $tampil = $('#tampil');

 $jenisRuang.on('change', function() {
 var val = $(this).val();

 // Reset
 $detailLab.hide();
 $detailKelas.hide();
 $tampil.hide();

 // Lab
 if (val == '6') {
 $detailLab.slideDown(300);
 $('#det').on('change', function() {
 if ($(this).val() != '') $tampil.slideDown(300);
 });
 }

 // Kelas
 if (val == '7') {
 $detailKelas.slideDown(300);
 $('#detail-kls').on('change', function() {
 if ($(this).val() != '') $tampil.slideDown(300);
 });
 }

 // Tampilkan tombol jika jenis ruang dipilih (kecuali lab/kelas)
 if (val != '' && val != '6' && val != '7') {
 $tampil.slideDown(300);
 }
 });

 // Focus effect pada select
 $('.form-control').on('focus', function() {
 $(this).css('border-color', '#3b82f6');
 }).on('blur', function() {
 $(this).css('border-color', '#e2e8f0');
 });
});
</script>