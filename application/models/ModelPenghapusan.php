<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ModelPenghapusan extends CI_Model {

	function ruang($id)
	{
		$this->db->where('id_', $id);
		$hapus = $this->db->delete('tb_ruang');
		if ($hapus) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function dtk($id)
	{
		$this->db->where('id_', $id);
		$hapus = $this->db->delete('tb_pengguna');
		if ($hapus) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function semuaRuang()
	{
		return $this->db->truncate('tb_ruang');
	}

	function semuadtk()
	{
		$this->db->where_not_in('level', '100');
		return $this->db->delete('tb_pengguna');
	}

	function semuaBarang()
	{
		return $this->db->truncate('tb_barang');
	}

	function semuaBarangnon()
	{
		$this->db->where('ceksnp', '2');
		$hapus = $this->db->delete('tb_datarekap');
		if ($hapus) {
			return TRUE;
		} else {
			return FALSE;
		}
	}
}

/* End of file ModelPenghapusan.php */
/* Location: ./application/models/ModelPenghapusan.php */