<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ModelPenyimpanan extends CI_Model {

	function ruang($data)
	{
		return $this->db->insert('tb_ruang', $data);
	}

	function dtk($data)
	{
		return $this->db->insert('tb_pengguna', $data);
	}

	function barang($table, $data)
	{
		return $this->db->insert($table, $data);
	}


	function usulanBarang($data)
	{
		return $this->db->insert('tb_usulan', $data);
	}

	function pesan($table, $data)
	{
		return $this->db->insert($table, $data);
	}

}

/* End of file ModelPenyimpanan.php */
/* Location: ./application/models/ModelPenyimpanan.php */