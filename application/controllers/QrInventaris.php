<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;

class QrInventaris extends CI_Controller {

  public function barang($data="tes")
  {
    // Data yang mau dibuat QR
    // $data = 'https://example.com/dtk/12345';

    // Lokasi simpan file QR
    $dir = FCPATH . 'assets/qrcode/';
    if (!file_exists($dir)) {
        mkdir($dir, 0775, true);
    }

    // NOTE:
    // - PngWriter butuh ekstensi PHP "gd".
    // - Kalau gd belum aktif, akan muncul error:
    //   "Unable to generate image: please check if the GD extension is enabled".
    // Supaya tetap jalan tanpa error, kita fallback ke SVG jika gd tidak tersedia.

    $gdReady = extension_loaded('gd') && function_exists('imagepng');
    $writer  = $gdReady ? new PngWriter() : new SvgWriter();

    $filename = $gdReady ? 'qr_barang.png' : 'qr_barang.svg';
    $filepath = $dir . $filename;

    // Bangun QR Code pakai Endroid
    $result = Builder::create()
        ->writer($writer)
        ->data($data)
        ->size(300)
        ->margin(10)
        ->build();

    // Simpan ke file
    $result->saveToFile($filepath);

    // Tampilkan di browser
    echo '<img src="'.base_url('assets/qrcode/'.$filename).'" alt="QR Code">';
  }

  public function readBarang($kondisi, $kode){
    must_login();
    is_admin();

    $getBarang = $this->db->query('select * from tb_barang where kodeBarang = "'.$kode.'"')->row_array();

		$data['kondisiBarang'] = urldecode($kondisi);
		$data['kode'] = urldecode($kode);
		$data['namaBarang'] = $getBarang['namaBarang'];
		$data['jenisRuangan'] = $getBarang['jenisRuangan'];
		$data['detailRuangan'] = $getBarang['detailLab'];


    $data['judul'] = "Qr Reader";
    $this->load->view('admin/meta');
    $this->load->view('admin/header');
    $this->load->view('admin/side');
    $this->load->view('admin/script');
    $this->load->view('admin/pemindai_qr_barang', $data);
    $this->load->view('admin/footer');
  }

  public function periksaQrCodeAjx(){
    $pos = $this->input->post();
    print_r($pos);
    exit;
    $periksa = $this->db->query();
  }


  function simpanScan()
	{
		$pos = $_POST['data'];
    // echo "<pre/>"; print_r($pos);
    // exit;
			if ($pos['kondisiBarang'] == 'baik') {
				$dtUpdate['jmlBaik'] = $pos['jumlahBarang'];
			} else if ($pos['kondisiBarang'] == 'rusakRingan') {
				$dtUpdate['jmlRskRingan'] = $pos['jumlahBarang'];
			} else if ($pos['kondisiBarang'] == 'rusakBerat') {
				$dtUpdate['jmlRskBerat'] = $pos['jumlahBarang'];
			}
			$this->db->where('kodebarang', $pos['kodeBarang']);
			$aksiUpdate = $this->db->update('tb_barang', $dtUpdate);
			if ($aksiUpdate) {
				$jmlTotal = $this->db->query('SELECT (jmlBaik + jmlRskRingan + jmlRskBerat) AS jmlSemua FROM tb_barang where kodeBarang = "' . $pos['kodeBarang'] . '"')->row_array();
				$dtUpdateTotal['jmlSemua'] = $jmlTotal['jmlSemua'];
				$this->db->where('kodebarang', $pos['kodeBarang']);
				$aksiUpdate = $this->db->update('tb_barang', $dtUpdateTotal);
			}
      
		echo json_encode(array('status' => 'sukses', ));
	}
}
