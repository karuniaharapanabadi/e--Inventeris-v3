<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PenyimpananData extends CI_Controller
{

	function ruang()
	{
		$this->form_validation->set_rules('kodeRuang', 'Kode Ruang', 'trim|required|alpha_dash|is_unique[tb_ruang.kodeRuang]',
			['required' => 'Kode Ruang tidak boleh kososng', 'alpha_dash' => 'Kode Ruang tidak boleh mengandung spasi', 'is_unique' => 'Kode Ruang sudah digunakan']
		);
		$this->form_validation->set_rules('namaRuang', 'Nama Ruang', 'trim|required|is_unique[tb_ruang.namaRuang]',
			['is_unique' => 'Nama Ruang sudah digunakan', 'required' => 'Nama Ruang tidak boleh kosong']
		);


		if ($this->form_validation->run() == FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('admin/ruang', 'refresh');
		} else {
			$detailLab = $this->input->post('detailLab');

			if ($detailLab == '') {
				$data = [
					'jenisRuang' => $this->input->post('jenisRuang', TRUE),
					'kodeRuang' => $this->input->post('kodeRuang', TRUE),
					'namaRuang' => $this->input->post('namaRuang', TRUE),
					'pengelola' => $this->input->post('pengelola', TRUE),
				];
			} else {
				$data = [
					'jenisRuang' => $this->input->post('jenisRuang', TRUE),
					'kodeRuang' => $this->input->post('kodeRuang', TRUE),
					'namaRuang' => $this->input->post('namaRuang', TRUE),
					'pengelola' => $this->input->post('pengelola', TRUE),
					'detailLabo' => $this->input->post('detailLab', TRUE),
				];
			}

			$tambah = $this->m_tambah->ruang($data);
			if ($tambah) {
				$this->session->set_flashdata('success_redirect', 'Tambah data berhasil');
				redirect('admin/ruang', 'refresh');
			} else {
				$this->session->set_flashdata('error', 'Tambah data gagal');
				redirect('admin/ruang', 'refresh');
			}
		}
	}

	

	function barang()
	{
		$this->_validasi_barangnsp();
		$detailLab = $this->input->post('detailLab');
		$detailKelas = $this->input->post('detailKelas');
		if ($detailLab == '' and $detailKelas == '') {
			$data = [
				'jenisRuangan' => $this->input->post('jenisRuang', TRUE),
				'kodeBarang' => $this->input->post('kodeBarang', TRUE),
				'namaBarang' => $this->input->post('namaBarang', TRUE),
			];
		} else if($detailLab != '' and $detailKelas == '') {
			$data = [
				'jenisRuangan' => $this->input->post('jenisRuang', TRUE),
				'detailLab' => $this->input->post('detailLab', TRUE),
				'kodeBarang' => $this->input->post('kodeBarang', TRUE),
				'namaBarang' => $this->input->post('namaBarang', TRUE),
			];
		}else if($detailLab == '' and $detailKelas != '') {
			$data = [
				'jenisRuangan' => $this->input->post('jenisRuang', TRUE),
				'idRuang' => $this->input->post('detailKelas', TRUE),
				'kodeBarang' => $this->input->post('kodeBarang', TRUE),
				'namaBarang' => $this->input->post('namaBarang', TRUE),
			];
		}

		$tambah = $this->m_tambah->barang('tb_barang', $data);

		if ($tambah) {
			echo json_encode(array('valid' => true, 'message' => 'Tambah data berhasil'));
		} else {
			echo json_encode(array('valid' => false, 'message' => 'Tambah data gagal'));
		}
	}

	private function _validasi_barangnsp()
	{
		$post = $this->input->post();

		$valid = true;
		$notif = [];

		$is_uniq_kode_barang = $this->db->query("select count(*) as jmlKode from tb_barang where kodeBarang = \"" . $post['kodeBarang'] . "\"")->row_array();

		$is_uniq_nama_barang = $this->db->query("select count(*) as jmlNama from tb_barang where namaBarang = \"" . $post['namaBarang'] . "\" and jenisRuangan = \"" . $post['jenisRuang'] . "\"")->row_array();

		// echo "<pre/>";print_r($is_uniq_nama_barang);
		// 		exit;

		if ($post['jenisRuang'] == '' || $post['jenisRuang'] == null) {
			$valid = false;
			$notif['info']['jenisRuang'] = 'Jenis ruang harus diisi!';
		} elseif ($post['jenisRuang'] == 6 and $post['detailLab'] == "") {
			$valid = false;
			$notif['info']['detailLab'] = 'Detail lab harus diisi!';
		}elseif ($post['jenisRuang'] == 7 and $post['detailKelas'] == "") {
			$valid = false;
			$notif['info']['detailKelas'] = 'Detail kelas harus diisi!';
		}

		if (strlen($post['kodeBarang']) != 7) {
			$valid = false;
			$notif['info']['kodeBarang'] =
				'Kode barang harus 7 digit!';
		} elseif (!is_numeric($post['kodeBarang'])) {
			$valid = false;
			$notif['info']['kodeBarang'] =
				'Kode barang harus angka!';
		} elseif ($is_uniq_kode_barang['jmlKode'] > 0) {
			$valid = false;
			$notif['info']['kodeBarang'] =
				'Kode barang sudah digunakan, harus unuik!';
		} elseif ($post['kodeBarang'] == '' || $post['kodeBarang'] == null) {
			$valid = false;
			$notif['info']['kodeBarang'] =
				'Kode barang harus diisi!';
		}


		if ($post['namaBarang'] == '' || $post['namaBarang'] == null) {
			$valid = false;
			$notif['info']['namaBarang'] = 'Nama barang harus diisi!';
		}
		if ($is_uniq_nama_barang['jmlNama'] > 0) {
			$valid = false;
			$notif['info']['namaBarang'] = 'Nama barang harus unik setiap ruangan!';
		}

		if ($valid == false) {
			echo json_encode($notif);
			exit();
		}
	}
	
	function simpan()
	{
		$namaBarang = $this->input->post('namaBarang');
		$kodeBarang = $this->input->post('kodeBarang');
		$jenisRuangan = $this->input->post('jenisRuangan');
		$detailLab = $this->input->post('detailLab');
		$jmlSemua = $this->input->post('jmlSemua');
		$jmlBaik = $this->input->post('jmlBaik');
		$jmlRskRingan = $this->input->post('jmlRskRingan');
		$jmlRskBerat = $this->input->post('jmlRskBerat');
		$jmlPerlu = $this->input->post('jmlPerlu');
		$jmlSelisih = $this->input->post('jmlSelisih');
		$detailKelas = $this->input->post('detailKelas');

		if ($jmlSemua) {
			# jika ada data yang diinput
			$data = array();
			for ($i = 0; $i < count($jmlSemua); $i++) {
				$tambah = [
					'detailKelas' => $detailKelas,
					'namaBarang' => $namaBarang[$i],
					'kodeBarang' => $kodeBarang[$i],
					'jenisRuangan' => $jenisRuangan,
					'detailLab' => $detailLab,
					'jmlSemua' => $jmlSemua[$i],
					'jmlBaik' => $jmlBaik[$i],
					'jmlRskRingan' => $jmlRskRingan[$i],
					'jmlRskBerat' => $jmlRskBerat[$i],
					'jmlPerlu' => $jmlPerlu[$i],

				];

				array_push($data, $tambah);
			}

			$simpandata = $this->db->insert_batch('tb_datarekap', $data);

			if ($simpandata && $detailLab != '') {
				$this->session->set_flashdata('success_redirect', 'Data berhasil disimpan');
				redirect('admin/tampila/' . $jenisRuangan . '/' . $detailLab, 'refresh');
			} elseif ($simpandata && $detailKelas != '') {
				$this->session->set_flashdata('success_redirect', 'Data berhasil disimpan');
				redirect('admin/tampilc/' . $jenisRuangan . '/' . $detailKelas, 'refresh');
			} elseif ($simpandata && $detailLab == '' && $detailKelas == '') {
				$this->session->set_flashdata('success_redirect', 'Data berhasil disimpan');
				redirect('admin/tampilb/' . $jenisRuangan, 'refresh');
			} else {
				$this->session->set_flashdata('error', 'Data gagal disimpan');
				redirect('admin/input', 'refresh');
			}

		} else {
			# jika tidak ada data diinput
			$this->session->set_flashdata('error', 'Tidak ada data tersimpan');
			redirect('admin/input', 'refresh');
		}






	}

	function update()
	{
		$namaBarang = $this->input->post('namaBarang');
		$kodeBarang = $this->input->post('kodeBarang');
		$jenisRuangan = $this->input->post('jenisRuangan');
		$detailLab = $this->input->post('detailLab');
		$jmlSemua = $this->input->post('jmlSemua');
		$jmlBaik = $this->input->post('jmlBaik');
		$jmlRskRingan = $this->input->post('jmlRskRingan');
		$jmlRskBerat = $this->input->post('jmlRskBerat');
		$jmlPerlu = $this->input->post('jmlPerlu');
		$jmlSelisih = $this->input->post('jmlSelisih');
		$detailKelas = $this->input->post('detailKelas');
		$id_ku = $this->input->post('id_ku');

		$data = array();
		for ($i = 0; $i < count($jmlSemua); $i++) {
			$tambah = [
				'id_' => $id_ku[$i],
				'namaBarang' => $namaBarang[$i],
				'kodeBarang' => $kodeBarang[$i],
				'jenisRuangan' => $jenisRuangan,
				'detailLab' => $detailLab,
				'jmlSemua' => $jmlSemua[$i],
				'jmlBaik' => $jmlBaik[$i],
				'jmlRskRingan' => $jmlRskRingan[$i],
				'jmlRskBerat' => $jmlRskBerat[$i],
				'jmlPerlu' => $jmlPerlu[$i],
			];

			array_push($data, $tambah);
		}

		$simpandata = $this->db->update_batch('tb_datarekap', $data, 'id_');


		if ($simpandata && $detailLab != '') {
			$this->session->set_flashdata('success_redirect', 'Data berhasil disimpan');
			redirect('admin/tampila/' . $jenisRuangan . '/' . $detailLab, 'refresh');
		} elseif ($simpandata && $detailKelas != '') {
			$this->session->set_flashdata('success_redirect', 'Data berhasil disimpan');
			redirect('admin/tampilc/' . $jenisRuangan . '/' . $detailKelas, 'refresh');
		} elseif ($simpandata && $detailLab == '' && $detailKelas == '') {
			$this->session->set_flashdata('success_redirect', 'Data berhasil disimpan');
			redirect('admin/tampilb/' . $jenisRuangan, 'refresh');
		} else {
			$this->session->set_flashdata('error', 'Data gagal disimpan');
			redirect('admin/input', 'refresh');
		}


	}

	function usulanBarang()
	{
		$jmlHarga = (($this->input->post('kiraHarga')) * ($this->input->post('jmlBarang')));
		$data = [
			'namaBarang' => $this->input->post('namaBarang'),
			'jmlBarang' => $this->input->post('jmlBarang'),
			'kiraHarga' => $this->input->post('kiraHarga'),
			'keperluan' => $this->input->post('keperluan'),
			'id_pengusul' => $this->session->userdata('identitas'),
			'jmlHarga' => $jmlHarga,
		];

		$simpan = $this->m_tambah->usulanBarang($data);

		if ($simpan) {
			$this->session->set_flashdata('success_redirect', 'Tambah data berhasil');
			redirect('admin/usulan_barang', 'refresh');
		} else {
			$this->session->set_flashdata('error', 'Tambah data gagal');
			redirect('admin/usulan_barang', 'refresh');
		}
	}

	function pesan()
	{
		$pesan = $this->input->post('pesan', TRUE);
		$id_user = $this->session->userdata('identitas');
		$waktu = date('Y-m-d H:m:s');

		$data = [
			'pesan' => $pesan,
			'id_user' => $id_user,
			'waktu' => $waktu,
		];

		$simpan = $this->m_tambah->pesan('tb_obrolan', $data);

		if ($simpan) {
			redirect('admin', 'refresh');
		} else {
			redirect('admin', 'refresh');
		}

	}

}

/* End of file Tambah.php */
/* Location: ./application/controllers/Tambah.php */