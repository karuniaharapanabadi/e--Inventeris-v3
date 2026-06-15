<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PembaruanData extends CI_Controller {

	function ruang()
	{
		$id = $this->input->post('idRuang');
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
				'detailLabo' => $detailLab,
			];
		}
		
		$ubah = $this->m_ubah->ubahRuang('tb_ruang',$id,$data);

		if ($ubah) {
			$this->session->set_flashdata('success_redirect', 'Ubah data berhasil');
			redirect('admin/ruang','refresh');
		} else {
			$this->session->set_flashdata('error', 'Ubah data gagal');
			redirect('admin/ruang','refresh');
		}
	}

	function dtk()
	{
		$id = $this->input->post('iddtk');
		$xpass = $this->input->post('xPass');

		if ($xpass == '') {
			$data = [
				'identitas' => $this->input->post('identitas', TRUE),
				'nama' => $this->input->post('nama', TRUE),
				'xuser' => $this->input->post('xuser', TRUE),
				'level' => $this->input->post('level', TRUE),
			];
		} else {
			$data = [
				'identitas' => $this->input->post('identitas', TRUE),
				'nama' => $this->input->post('nama', TRUE),
				'xuser' => $this->input->post('xuser', TRUE),
				'level' => $this->input->post('level', TRUE),
				'xpass' => password_hash($this->input->post('xpass', TRUE), PASSWORD_DEFAULT),

			];
		}
		

		$ubah = $this->m_ubah->ubahdtk('tb_pengguna',$id,$data);

		if ($ubah) {
			$this->session->set_flashdata('success_redirect', 'Ubah data berhasil');
			redirect('admin/dtk','refresh');
		} else {
			$this->session->set_flashdata('error', 'Ubah data gagal');
			redirect('admin/dtk','refresh');
		}
	}

	function statusdtk($id)
	{
		$pengguna = $this->db->get_where('tb_pengguna', ['id_' => $id])->row_array();

		if (!$pengguna) {
			if ($this->input->is_ajax_request()) {
				return $this->output
					->set_content_type('application/json')
					->set_output(json_encode([
						'status' => 'error',
						'message' => 'Data DTK tidak ditemukan.'
					]));
			}

			$this->session->set_flashdata('error', 'Data DTK tidak ditemukan');
			redirect('admin/dtk','refresh');
			return;
		}

		$statusBaru = ($pengguna['status'] == '1') ? '0' : '1';
		$data = [
			'status' => $statusBaru,
		];

		$ubah = $this->m_ubah->statusdtk('tb_pengguna', $data, $id);

		if ($this->input->is_ajax_request()) {
			if ($ubah) {
				$pesan = ($statusBaru === '1')
					? 'Status DTK berhasil diaktifkan.'
					: 'Status DTK berhasil dinonaktifkan.';

				return $this->output
					->set_content_type('application/json')
					->set_output(json_encode([
						'status' => 'success',
						'message' => $pesan,
						'data' => [
							'id' => $id,
							'status_baru' => $statusBaru
						]
					]));
			}

			return $this->output
				->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'error',
					'message' => 'Ubah status gagal.'
				]));
		}

		if ($ubah) {
			$this->session->set_flashdata('success_redirect', 'Ubah status berhasil');
			redirect('admin/dtk','refresh');
		} else {
			$this->session->set_flashdata('error', 'Ubah status gagal');
			redirect('admin/dtk','refresh');
		}
	}

	function profile()
	{
		$id_ = $this->input->post('id');
		$pass = $this->input->post('password');

		if ($pass !='') {
			$xpass = password_hash($pass, PASSWORD_DEFAULT);

			$data = [
				'nama' => $this->input->post('namaLengkap'),
				'identitas' => $this->input->post('identitas'),
				'xuser' => $this->input->post('username'),
				'xpass' => $xpass,
			];

		} elseif ($pass == '') {
			$data = [
				'nama' => $this->input->post('namaLengkap'),
				'identitas' => $this->input->post('identitas'),
				'xuser' => $this->input->post('username'),
			];
		}

		$ubah = $this->m_ubah->profile('tb_pengguna', $id_, $data);

		if ($ubah) {
			$pengelola = $this->input->post('identitas');
			$x = ['pengelola' => $pengelola];
			$change = $this->m_ubah->pengelolaruang('tb_ruang', $x ,$pengelola);

			if ($change) {
				$this->session->set_flashdata('success_redirect', 'Ubah data personal berhasil');
				redirect('admin/profile','refresh');
			} else {
				$this->session->set_flashdata('error', 'Ubah data personal berhasil, namun anda perlu menghubungi administrator untuk mengubah data penanggung jawab ruang');
				redirect('admin/profile','refresh');
			}
			
		} else {
			$this->session->set_flashdata('error', 'Ubah data personal gagal');
			redirect('admin/profile','refresh');
		}

		
	}

	function tolak($id_) 
	{
		$object = ['status' => '0'];
		$this->db->where('id_', $id_);
		$ubah = $this->db->update('tb_usulan', $object);

		if ($ubah) {
			$this->session->set_flashdata('success_redirect', 'Ubah status berhasil');
			redirect('admin/kelola_usulan','refresh');
		} else {
			$this->session->set_flashdata('error', 'Ubah status gagal');
			redirect('admin/kelola_usulan','refresh');
		}
	}

	function setuju($id_) 
	{
		$object = ['status' => '3'];
		$this->db->where('id_', $id_);
		$ubah = $this->db->update('tb_usulan', $object);

		if ($ubah) {
			$this->session->set_flashdata('success_redirect', 'Ubah status berhasil');
			redirect('admin/kelola_usulan','refresh');
		} else {
			$this->session->set_flashdata('error', 'Ubah status gagal');
			redirect('admin/kelola_usulan','refresh');
		}
	}

	function cek()
	{
		$setuju = $this->input->post('setuju'); // tombol setuju
		$tolak = $this->input->post('tolak'); // tombol tolak
		$reset = $this->input->post('reset'); // tombol reset
		$rekom = $this->input->post('rekom'); // tombol reset


		$cek = $this->input->post('cek');

		if ($cek) {
			if (isset($setuju)) {
				# jika tombol setuju ditekan
				$object = ['status' => '3'];
				$i = 0;
				foreach ($cek as $key) {
					$id_ = $key;
					$i++;
					$ubah = $this->m_ubah->cek($object, $id_);
				}
			} elseif (isset($tolak)) {
				# jika tombol tolak ditekan
				$object = ['status' => '0'];
				$i = 0;
				foreach ($cek as $kei) {
					$id_ = $kei;
					$i++;
					$ubah = $this->m_ubah->cek($object, $id_);
				}
			} elseif (isset($reset)) {
				# jika tombol tolak ditekan
				$object = ['status' => '1'];
				$i = 0;
				foreach ($cek as $ke) {
					$id_ = $ke;
					$i++;
					$ubah = $this->m_ubah->cek($object, $id_);
				}
			} elseif (isset($rekom)) {
				# jika tombol tolak ditekan
				$object = ['status' => '2'];
				$i = 0;
				foreach ($cek as $kes) {
					$id_ = $kes;
					$i++;
					$ubah = $this->m_ubah->cek($object, $id_);
				}
			}
			
		} else {
			# jika tidak ada data dicentang
			$this->session->set_flashdata('error', 'Tidak ada data terpilih');
			redirect('admin/kelola_usulan','refresh');
		}
		
		if ($ubah) {
			$this->session->set_flashdata('success_redirect', 'Ubah status berhasil');
			redirect('admin/kelola_usulan','refresh');
		} else {
			$this->session->set_flashdata('error', 'Ubah status gagal');
			redirect('admin/kelola_usulan','refresh');
		}
		
		

		
		// echo "<pre>";
		// echo(count($cek));
		// echo "</pre>";


	}

	function jmlPerluJs(){
		$pos = $this->input->post();
		// echo "<pre/>";print_r($pos);
		// 				exit;
		$dtUpdate['jmlPerlu'] = $pos['jmlPerlu'];
		$this->db->where('id_',$pos['id']);
		$aksiUpdate = $this->db->update('tb_barang',$dtUpdate);
		if ($aksiUpdate) {
			echo json_encode(array('status'=>'ok'));
		}
	}



function barang()
	{
		$this->_validasiUbahBarang();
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


		$id = $this->input->post('idBarang', TRUE);

		$this->db->where('id_',$id);
		$update = $this->db->update('tb_barang', $data);

		if ($update) {
			echo json_encode(array('valid' => true, 'message' => 'Update data berhasil'));
		} else {
			echo json_encode(array('valid' => false, 'message' => 'Update data gagal'));
		}
	}

	private function _validasiUbahBarang()
	{
		$post = $this->input->post();

		// echo "<pre/>";print_r($post); exit;

		$valid = true;
		$notif = [];

		$is_uniq_kode_barang = $this->db->query("select count(*) as jmlKode from tb_barang where kodeBarang = \"" . $post['kodeBarang'] . "\" and id_ <> '".$post['idBarang']."'")->row_array();

		$is_uniq_nama_barang = $this->db->query("select count(*) as jmlNama from tb_barang where namaBarang = \"" . $post['namaBarang'] . "\" and jenisRuangan = \"" . $post['jenisRuang'] . "\" and id_ <> '".$post['idBarang']."'")->row_array();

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

} // end kelas
/* End of file ModelPembaruan.php */
/* Location: ./application/controllers/Ubah.php */