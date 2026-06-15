<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DataTenagaKependidikan extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    must_login();
    is_admin();

    // Load database dan library yang dibutuhkan
    $this->load->database();
    $this->load->library('form_validation');

    // Set pesan error custom untuk validasi
    $this->form_validation->set_error_delimiters('<p>', '</p>');
  }

  public function index()
  {
    must_login();
    is_admin();

    $data['dtk'] = $this->m_data->gtk()->result();
    $data['wali'] = $this->m_data->waliKelas()->result();

    $this->load->view('admin/meta');
    $this->load->view('admin/header');
    $this->load->view('admin/side');
    $this->load->view('admin/data_tenaga_kependidikan', $data);
    $this->load->view('admin/footer');
    $this->load->view('admin/script');
  }


  /**
     * Method utama untuk memproses Tambah atau Edit data DTK.
     * Dipanggil oleh AJAX dari form modal.
     */
    public function simpan() {
      if (!$this->input->is_ajax_request()) {
          exit('Akses langsung tidak diizinkan.');
      }

      $id_dtk = $this->input->post('id_dtk'); // Field tersembunyi untuk mode edit
      $is_update = !empty($id_dtk); // Cek apakah ini mode update

      // --- 1. SET ATURAN VALIDASI ---
      
      // Aturan Unik: Sesuaikan dengan mode (Tambah/Edit)
      
      // PENTING: Ganti 'tb_pengguna.identitas', 'tb_pengguna.nama', dan 'tb_pengguna.xuser' 
      //         dengan nama tabel dan kolom yang sebenarnya di database Anda.
      
      // UNIK untuk No Identitas
      $identitas_unique = $is_update ? 
          'required|numeric|callback_unique_check['.$id_dtk.','.$this->input->post('identitas').',identitas]' :
          'required|numeric|is_unique[tb_pengguna.identitas]';
          
      // UNIK untuk Nama
      $nama_unique = $is_update ? 
          'required|max_length[100]|callback_unique_check['.$id_dtk.','.$this->input->post('nama').',nama]' :
          'required|max_length[100]|is_unique[tb_pengguna.nama]';
          
      // UNIK untuk Username
      $username_unique = $is_update ? 
          'required|min_length[5]|callback_unique_check['.$id_dtk.','.$this->input->post('xuser').',xuser]' :
          'required|min_length[5]|is_unique[tb_pengguna.xuser]';


      $this->form_validation->set_rules('identitas', 'No Identitas DTK', $identitas_unique,
          ['is_unique' => 'No Identitas DTK sudah terdaftar. Silakan gunakan ID lain.', 'numeric' => '%s harus berupa angka.']);

      $this->form_validation->set_rules('nama', 'Nama DTK', $nama_unique,
          ['is_unique' => 'Nama DTK sudah terdaftar. Silakan gunakan nama lain.']);

      $this->form_validation->set_rules('xuser', 'Username', $username_unique,
          ['is_unique' => 'Username sudah digunakan. Silakan gunakan username lain.', 'min_length' => '%s minimal 5 karakter.']);
      
      // Password hanya required jika mode tambah atau jika mode edit tapi password diisi
      if (!$is_update || ($is_update && !empty($this->input->post('xpass')))) {
          $this->form_validation->set_rules('xpass', 'Password', 'required|min_length[4]',
              ['required' => '%s harus diisi.', 'min_length' => '%s minimal 4 karakter.']);
      }
          
      $this->form_validation->set_rules('level', 'Level', 'required',
          ['required' => '%s harus dipilih.']);
      
      // --- 2. JALANKAN VALIDASI ---
      if ($this->form_validation->run() == FALSE) {
          $response = [
              'status' => 'error',
              'errors' => trim(strip_tags(validation_errors())),
          ];
          
      } else {
          // --- 3. PROSES SIMPAN/UPDATE DATA ---

          $data = [
              'identitas' => $this->input->post('identitas'),
              'nama'      => $this->input->post('nama'),
              'level'     => $this->input->post('level'),
              'xuser'  => $this->input->post('xuser'),
          ];
          
          // Tambahkan/Update password hanya jika diisi atau mode tambah
          if (!empty($this->input->post('xpass'))) {
              $data['xpass'] = password_hash($this->input->post('xpass'), PASSWORD_DEFAULT);
          }

          if ($is_update) {
              // UPDATE DATA
              $this->db->where('id_', $id_dtk); // Ganti 'id_' dengan ID kolom primary key
              $result = $this->db->update('tb_pengguna', $data);
              $action_msg = 'diubah';
          } else {
              // TAMBAH DATA BARU
              $data['created_at'] = date('Y-m-d H:i:s');
              $result = $this->db->insert('tb_pengguna', $data);
              $action_msg = 'ditambahkan';
          }

          if ($result) {
              $response = ['status' => 'success', 'message' => 'Data DTK berhasil ' . $action_msg . '!'];
          } else {
              $response = ['status' => 'error', 'message' => 'Gagal menyimpan data ke database.'];
          }
      }

      // Kirim response dalam format JSON
      $this->output
           ->set_content_type('application/json')
           ->set_output(json_encode($response));
  }
  
  /**
   * Callback function untuk validasi unique pada saat mode EDIT.
   * Digunakan untuk mengabaikan data lama saat update.
   * @param string $str Nilai input yang akan divalidasi
   * @param string $params Parameter: ID data, nilai saat ini, nama kolom
   */
  public function unique_check($str, $params) {
      // $params = ID_data, Current_Value, Column_Name
      list($id_dtk, $current_value, $column_name) = explode(',', $params);

      // Cari di database selain ID data ini, apakah ada nilai yang sama
      $this->db->where($column_name, $str);
      $this->db->where('id_ !=', $id_dtk); // Ganti 'id_' dengan ID kolom primary key
      $query = $this->db->get('tb_pengguna');

      if ($query->num_rows() > 0) {
          $pesan = '%s ini sudah terdaftar.';

          if ($column_name === 'identitas') {
              $pesan = 'No Identitas DTK sudah terdaftar. Silakan gunakan ID lain.';
          } elseif ($column_name === 'nama') {
              $pesan = 'Nama DTK sudah terdaftar. Silakan gunakan nama lain.';
          } elseif ($column_name === 'xuser') {
              $pesan = 'Username sudah digunakan. Silakan gunakan username lain.';
          }

          $this->form_validation->set_message('unique_check', $pesan);
          return FALSE;
      }
      return TRUE;
  }
  
  /**
   * Method untuk mengambil data DTK berdasarkan ID untuk ditampilkan di form EDIT.
   * URL: index.php/tambah/get_data_dtk/[id]
   */
  public function get_data_edit($id) {
      if (!$this->input->is_ajax_request()) {
          exit('Akses langsung tidak diizinkan.');
      }

      // Ganti 'id_' dengan ID kolom primary key
      $data = $this->db->get_where('tb_pengguna', ['id_' => $id])->row();

      if ($data) {
          $this->output
               ->set_content_type('application/json')
               ->set_output(json_encode(['status' => 'success', 'data' => $data]));
      } else {
          $this->output
               ->set_content_type('application/json')
               ->set_output(json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']));
      }
  }


  private function respondDeleteDtk($is_ajax, $status, $message)
  {
        if ($is_ajax) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status' => $status,
                    'message' => $message
                ]));
            return;
        }

        $flash_key = ($status === 'success') ? 'success_redirect' : 'error';
        $this->session->set_flashdata($flash_key, $message);
        redirect('admin/dtk', 'refresh');
  }

  function doHapus($id = null)
	{
        must_login();
        is_admin();

        $is_ajax = $this->input->is_ajax_request();

        if ($this->input->method(TRUE) !== 'POST') {
            $this->respondDeleteDtk($is_ajax, 'error', 'Metode permintaan tidak valid untuk menghapus data DTK.');
            return;
        }

        $id_post = (int) $this->input->post('id');
        $id_target = !empty($id_post) ? $id_post : (int) $id;
        $xpass = trim((string) $this->input->post('xPass'));
        $user_login = (string) $this->session->userdata('user');
        $pengguna_login = $this->db->get_where('tb_pengguna', ['xuser' => $user_login])->row_array();

        if ($id_target <= 0) {
            $this->respondDeleteDtk($is_ajax, 'error', 'Data DTK yang akan dihapus tidak valid.');
            return;
        }

        if ($xpass === '') {
            $this->respondDeleteDtk($is_ajax, 'error', 'Password konfirmasi tidak boleh kosong.');
            return;
        }

        if (!$pengguna_login || empty($pengguna_login['xpass'])) {
            $this->respondDeleteDtk($is_ajax, 'error', 'Verifikasi pengguna gagal. Silakan login ulang lalu coba lagi.');
            return;
        }

        if (!password_verify($xpass, $pengguna_login['xpass'])) {
            $this->respondDeleteDtk($is_ajax, 'error', 'Password konfirmasi salah. Data DTK tidak dihapus.');
            return;
        }

        $target = $this->db->get_where('tb_pengguna', ['id_' => $id_target])->row_array();
        if (!$target) {
            $this->respondDeleteDtk($is_ajax, 'error', 'Data DTK tidak ditemukan atau sudah terhapus.');
            return;
        }

        $hapus = $this->m_hapus->dtk($id_target);

        if ($hapus) {
            $this->respondDeleteDtk($is_ajax, 'success', 'Data DTK berhasil dihapus.');
        } else {
            $this->respondDeleteDtk($is_ajax, 'error', 'Data DTK gagal dihapus.');
        }
	}

}

