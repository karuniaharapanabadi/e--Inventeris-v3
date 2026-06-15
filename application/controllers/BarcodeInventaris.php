<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BarcodeInventaris extends CI_Controller
{

	public function index()
	{
		must_login();

		$data['jm_ruang'] = $this->m_data->ruang()->num_rows();
		$data['jm_pengguna'] = $this->m_data->gtk()->num_rows();
		$data['jm_barang'] = $this->m_data->semuausulan()->num_rows();

		$data['chat'] = $this->m_data->chat()->result();

		$jml = $data['jumlah'] = $this->m_data->chat()->num_rows();

		if ($jml < 11) {
			$i = 0;
		} else {
			$i = $jml - 10;
		}
		$data['i'] = $i;


		$this->load->view('admin/meta');
		$this->load->view('admin/header');
		$this->load->view('admin/side');
		$this->load->view('admin/konten', $data);
		$this->load->view('admin/footer');
		$this->load->view('admin/script');

	}

	public function generate($code)
	{

		$this->load->library('zend');
		$this->zend->load('zend/barcode');
		$barcodeOptions = array(
			'text' => $code,
			'barHeight' => 100,
			'barThinWidth' => 3,
			'fontSize' => 16
		);
		$barcode = Zend_Barcode::draw('code128', 'Image', $barcodeOptions, array('imageType' => 'png'));
		// var_dump($barcode);

		// kosongkan folder
		$this->load->library('folder');
		$this->folder->kosongkan('assets/barcode/img/');

		//temporary save file into data folder
		imagepng($barcode, 'assets\barcode\img\\' . $code . '.png');

		redirect('barcode/view/' . $code);
		// return $code;
	} // end generate barcode

	public function view($code)
	{
		echo '<img src="' . base_url('assets/barcode/img/' . $code . '.png') . '" alt="Gambar barcode">';

	}

	function scan($kondisi, $kode)
	{
		must_login();
		$getBarang = $this->db->query('select * from tb_barang where kodeBarang = "'.$kode.'"')->row_array();

		$data['kondisiBarang'] = urldecode($kondisi);
		$data['kode'] = urldecode($kode);
		$data['namaBarang'] = $getBarang['namaBarang'];
		$data['jenisRuangan'] = $getBarang['jenisRuangan'];
		$data['detailRuangan'] = $getBarang['detailLab'];


		// $this->load->view('admin/meta');
		// $this->load->view('admin/header');
		// $this->load->view('admin/side');
		// $this->load->view('admin/pemindai_barcode', $data);
		// $this->load->view('admin/footer');
		// $this->load->view('admin/script');

		$this->load->view('admin/pemindai_barcode', $data);
	}

	function simpanScan()
	{
		$pos = $_POST['data'];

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

/* End of file Admin.php */
/* Location: ./application/controllers/Admin.php */