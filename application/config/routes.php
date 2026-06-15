<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['admin/dtk'] = 'DataTenagaKependidikan/index';
$route['admin/dtk/simpan'] = 'DataTenagaKependidikan/simpan';
$route['admin/dtk/doHapus/(:num)'] = 'DataTenagaKependidikan/doHapus/$1';
$route['admin/dtk/get_data_edit/(:num)'] = 'DataTenagaKependidikan/get_data_edit/$1';

$route['admin/input'] = 'admin/input';
// $route['admin/input/tampil'] = 'admin/inputTampil';


$route['admin/barang'] = 'KelolaBarang/index';
$route['admin/laporan-barang'] = 'LaporanBarang/index';
$route['admin/laporan-ruang'] = 'LaporanRuang/index';
$route['admin/mutasi-barang'] = 'MutasiBarang/index';
$route['admin/barcode'] = 'BarcodeInventaris/index';
$route['admin/qr'] = 'QrInventaris/index';
$route['admin/pengguna'] = 'DataTenagaKependidikan/index';

# kompatibilitas rute lama
$route['adminBarang'] = 'KelolaBarang/index';
$route['adminLapBarang'] = 'LaporanBarang/index';
$route['adminLapRuang'] = 'LaporanRuang/index';
$route['adminPindahBarang'] = 'MutasiBarang/index';
$route['barcode'] = 'BarcodeInventaris/index';
$route['qr'] = 'QrInventaris/index';

$route['barcode/(:any)'] = 'BarcodeInventaris/$1';
$route['barcode/(:any)/(:any)'] = 'BarcodeInventaris/$1/$2';
$route['barcode/(:any)/(:any)/(:any)'] = 'BarcodeInventaris/$1/$2/$3';
$route['qr/(:any)'] = 'QrInventaris/$1';
$route['qr/(:any)/(:any)'] = 'QrInventaris/$1/$2';
$route['qr/(:any)/(:any)/(:any)'] = 'QrInventaris/$1/$2/$3';
$route['dtk'] = 'DataTenagaKependidikan/index';
$route['generatekode/(:any)'] = 'GeneratorKode/$1';
$route['get/(:any)'] = 'DataReferensi/$1';
$route['hapus/dtk/(:num)'] = 'DataTenagaKependidikan/doHapus/$1';
$route['Hapus/dtk/(:num)'] = 'DataTenagaKependidikan/doHapus/$1';
$route['hapus/(:any)'] = 'PenghapusanData/$1';
$route['hapus/(:any)/(:any)'] = 'PenghapusanData/$1/$2';
$route['tambah/(:any)'] = 'PenyimpananData/$1';
$route['ubah/(:any)'] = 'PembaruanData/$1';
$route['ubah/(:any)/(:any)'] = 'PembaruanData/$1/$2';
$route['dosen/(:any)'] = 'PenggunaInventaris/$1';


$route['admin/input_barang'] = 'admin/inputTampil';
$route['admin/usulan_barang'] = 'admin/usul';
$route['admin/barang_non_standar'] = 'admin/nonsnp';
$route['admin/kelola_usulan'] = 'admin/kelolausul';
$route['admin/pratinjau_barang'] = 'admin/prevbarang';
$route['admin/pratinjau_usulan'] = 'admin/prevusul';
$route['admin/cetak_barang'] = 'admin/printbarang';
$route['admin/cetak_usulan'] = 'admin/printusul';


# kompatibilitas rute lama berbasis nama controller/metode (case-sensitive di Linux)
$route['AdminBarang'] = 'KelolaBarang/index';
$route['AdminBarang/(:any)'] = 'KelolaBarang/$1';
$route['AdminBarang/(:any)/(:any)'] = 'KelolaBarang/$1/$2';
$route['AdminLapBarang'] = 'LaporanBarang/index';
$route['AdminLapBarang/(:any)'] = 'LaporanBarang/$1';
$route['AdminLapBarang/(:any)/(:any)'] = 'LaporanBarang/$1/$2';

$route['AdminlapRuang'] = 'LaporanRuang/index';
$route['AdminlapRuang/(:any)'] = 'LaporanRuang/$1';
$route['AdminlapRuang/(:any)/(:any)'] = 'LaporanRuang/$1/$2';
$route['AdminLapRuang'] = 'LaporanRuang/index';
$route['AdminLapRuang/(:any)'] = 'LaporanRuang/$1';
$route['AdminLapRuang/(:any)/(:any)'] = 'LaporanRuang/$1/$2';
$route['AdminPindahBarang'] = 'MutasiBarang/index';
$route['AdminPindahBarang/(:any)'] = 'MutasiBarang/$1';
$route['AdminPindahBarang/(:any)/(:any)'] = 'MutasiBarang/$1/$2';
$route['GenerateKode/(:any)'] = 'GeneratorKode/$1';
$route['GenerateKode/(:any)/(:any)'] = 'GeneratorKode/$1/$2';
$route['Get/(:any)'] = 'DataReferensi/$1';
$route['Get/(:any)/(:any)'] = 'DataReferensi/$1/$2';
$route['Hapus/(:any)'] = 'PenghapusanData/$1';
$route['Hapus/(:any)/(:any)'] = 'PenghapusanData/$1/$2';
$route['Tambah/(:any)'] = 'PenyimpananData/$1';
$route['Tambah/(:any)/(:any)'] = 'PenyimpananData/$1/$2';
$route['Ubah/(:any)'] = 'PembaruanData/$1';
$route['Ubah/(:any)/(:any)'] = 'PembaruanData/$1/$2';
$route['Barcode'] = 'BarcodeInventaris/index';
$route['Barcode/(:any)'] = 'BarcodeInventaris/$1';
$route['Barcode/(:any)/(:any)'] = 'BarcodeInventaris/$1/$2';
$route['Barcode/(:any)/(:any)/(:any)'] = 'BarcodeInventaris/$1/$2/$3';
$route['Qr'] = 'QrInventaris/index';
$route['Qr/(:any)'] = 'QrInventaris/$1';
$route['Qr/(:any)/(:any)'] = 'QrInventaris/$1/$2';
$route['Qr/(:any)/(:any)/(:any)'] = 'QrInventaris/$1/$2/$3';
$route['Dtk'] = 'DataTenagaKependidikan/index';
$route['Dtk/(:any)'] = 'DataTenagaKependidikan/$1';
$route['Dtk/(:any)/(:any)'] = 'DataTenagaKependidikan/$1/$2';
$route['Dosen'] = 'PenggunaInventaris/index';
$route['Dosen/(:any)'] = 'PenggunaInventaris/$1';
$route['Dosen/(:any)/(:any)'] = 'PenggunaInventaris/$1/$2';

