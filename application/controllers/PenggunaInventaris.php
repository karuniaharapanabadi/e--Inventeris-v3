<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PenggunaInventaris extends CI_Controller
{

    // tampilan barang untuk guru
    public function barang()
    {
        must_login();

        // $data['ruang'] = $this->m_data->ruang()->result();
        // $data['wali'] = $this->m_data->waliKelas()->result();

        $data['kelas'] = $this->db->query('select * from tb_ruang where jenisRuang = 7')->result_array();

        $this->load->view('admin/meta');
        $this->load->view('admin/header');
        $this->load->view('admin/side');
        $this->load->view('pengguna_barang', $data);
        $this->load->view('admin/footer');
        $this->load->view('admin/script');

    }

    public function listBarangJs($mode = 'saya')
    {
        $listRuangPengguna = $this->db->query('select jenisRuang,detailLabo from tb_ruang where pengelola = "' . $_SESSION['identitas'] . '"')->result_array();
        $listJnsRuang = array();
        $listDetailLab = array();
        foreach ($listRuangPengguna as $key => $value) {
            $listJnsRuang[] = $value['jenisRuang'];
            if ($value['detailLabo'] != '') {
                $listDetailLab[] = $value['detailLabo'];
            }
        }
        // echo "<pre/>";
        // print_r($listRuangPengguna);
        // print_r($listJnsRuang);
        // print_r($listDetailLab);
        // echo 'jml detail lab : '.count($listDetailLab);
        //         exit;
        $list = $this->getListBarang($listJnsRuang, $listDetailLab);

        $data = [];
        $no = $_POST['start'];

        foreach ($list as $l) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = $l->kodeBarang;
            $row[] = $l->namaBarang;

            $row[] = $l->jmlBaik;
            $row[] = $l->jmlRskRingan;
            $row[] = $l->jmlRskBerat;
            $row[] = $l->jmlSemua;

            if ($l->detailLab != '') {
                $row[] = $l->namaJenisRuang . ' / ' . $l->namaSubRuang;
            } else if ($l->idRuang != '') {
                // detail ruang kelas
                $row[] = $l->namaJenisRuang . ' / ' . $l->namaSubRuang;
            } else {
                $row[] = $l->namaJenisRuang;
            }

            $row[] = '<a id="modal-pindah" onclick="modalPindah(\'' . $l->kodeBarang . '\',\'' . $l->namaBarang . '\',\'' . $l->jenisRuangan . '\',\'' . $l->detailLab . '\',\'' . $l->idRuang . '\',\'' . $l->jmlBaik . '\',\'' . $l->jmlRskRingan . '\',\'' . $l->jmlRskBerat . '\')" class="btn btn-primary btn-xs" href="#" role="button">Ajukan Pindah</a>';

            $data[] = $row;
        }

        $output = [
            'draw' => $_POST['draw'],
            'recordsTotal' => $this->countAllBarang($listJnsRuang, $listDetailLab),
            'recordsFiltered' => $this->countFilterBarang($listJnsRuang, $listDetailLab),
            'data' => $data,
        ];
        //output to json format
        echo json_encode($output);
    }
    // ## datatables kartu keluarga
    // var $tb_sumbangan_buku = 'tb_sumbangan_buku';
    var $orderBarang = [
        null,
        'namaBarang',
        'jmlSemua',
    ]; //set column field database for datatable orderable
    var $cariBarang = ['namaBarang', 'namaRuang']; //set column field database for datatable searchable
    var $deftOrderBarang = ['namaJenisRuang' => 'asc', 'namaSubRuang' => 'asc', 'namaBarang' => 'desc']; // default order
    function getListBarang($listJnsRuang, $listDetailLab)
    {
        $this->_sqlBarang($listJnsRuang, $listDetailLab);
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    private function _sqlBarang($listJnsRuang, $listDetailLab)
    {

        $this->db->from('tbv_barang');
        $mode = $this->uri->segment(3);
        // echo "mode : $mode";
// echo "<pre/>";print_r($_SESSION['identitas']);
//         exit;
        if ($mode == 'saya') {
            $this->db->where('identitasPengelola',$_SESSION['identitas']);
        }
        // if ($mode == 'saya' and count($listJnsRuang) != 0) {
        //     $this->db->where_in('tb_barang.jenisRuangan', $listJnsRuang);
        // }

        // if ($mode == 'saya' and count($listDetailLab) != 0) {
        //     $this->db->where_in('tb_barang.detailLab', $listDetailLab);
        // }


        // $this->db->join('tb_listRuang', 'tb_listRuang.idRuang = tb_barang.jenisRuangan', 'left');
        // $this->db->join('tb_ruang', 'tb_ruang.id_ = tb_barang.idRuang', 'left');
        // $this->db->select('tb_barang.id_,
        // tb_barang.namaBarang, 
        // tb_barang.kodeBarang,
        // tb_barang.detailLab, 
        // tb_barang.idRuang, 
        // tb_barang.ceksnp as snp,
        // tb_barang.jmlSemua,
        // tb_barang.jmlBaik,
        // tb_barang.jmlRskRingan,
        // tb_barang.jenisRuangan,
        // tb_barang.jmlRskBerat,
        // tb_ruang.namaRuang,
        // tb_listRuang.jnsRuang,
        // (select jnsRuang from tb_listruang where tb_listruang.lab = tb_barang.detailLab limit 1) AS namaLab
        // ');

        $i = 0;
        foreach ($this->cariBarang as $item // loop column
        ) {
            if ($_POST['search']['value']) {
                // if datatable send POST for search
                if ($i === 0) {
                    // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->cariBarang) - 1 == $i) {
                    //last loop
                    $this->db->group_end();
                } //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            // here order processing
            $this->db->order_by(
                $this->orderBarang[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } elseif (isset($this->deftOrderBarang)) {
            $order = $this->deftOrderBarang;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function countFilterBarang($listJnsRuang, $listDetailLab)
    {
        $this->_sqlBarang($listJnsRuang, $listDetailLab);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function countAllBarang($listJnsRuang, $listDetailLab)
    {
        $this->db->from('tb_barang');

        $mode = $this->uri->segment(3);
        // echo "mode : $mode";
        // if ($mode == 'saya' and count($listJnsRuang) != 0) {
        //     $this->db->where_in('tb_barang.jenisRuangan', $listJnsRuang);
        // }

        // if ($mode == 'saya' and count($listDetailLab) != 0) {
        //     $this->db->where_in('tb_barang.detailLab', $listDetailLab);
        // }

        return $this->db->count_all_results();
    }
    //  ## end  datatables
// end tampilan barang dosen.


    // tampilan pindah barang untuk dosen
    public function pindahBarang()
    {
        must_login();

        $data['ruang'] = $this->m_data->ruang()->result();
        $data['wali'] = $this->m_data->waliKelas()->result();

        $this->load->view('admin/meta');
        $this->load->view('admin/header');
        $this->load->view('admin/side');
        $this->load->view('pengguna_mutasi_barang', $data);
        $this->load->view('admin/footer');
        $this->load->view('admin/script');

    }

    public function listPindahBarangJs()
    {
        $list = $this->getListPindahBarang();

        $data = [];
        $no = $_POST['start'];

        foreach ($list as $l) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = $l->namaBarang . ' / ' . $l->kodeBarang;
            $row[] = $l->namaPengusul;
            $row[] = $l->namaPrevJenisRuang . ' / ' . $l->namaPrevSubRuang;
            $row[] = $l->namaNextJenisRuang . ' / ' . $l->namaNextSubRuang;

            $scnBarcodeBaik = '';
            $scnBarcodeRskRingan = '';
            $scnBarcodeRskBerat = '';

            if ($l->persetujuan == 0) {
                $status = 'Usulan menunggu persetujuan';

            } else if ($l->persetujuan == 1) {
                $status = 'Usulan disetutui';
                if ($l->identitasPengusul == $_SESSION['identitas']) {

                    if ($l->validasiBaik == 'N') {
                        $scnBarcodeBaik = '<a href="' . site_url('Dosen/scanQrcodePindah/baik/' . $l->idUsulan) . '" class="btn btn-xs btn-primary">Scan</a>';
                    }
                    if ($l->validasiRskRingan == 'N') {
                        $scnBarcodeRskRingan = '<a href="' . site_url('Dosen/scanQrcodePindah/rskRingan/' . $l->idUsulan) . '" class="btn btn-xs btn-primary">Scan</a>';
                    }
                    if ($l->validasiRskBerat == 'N') {
                        $scnQrcodeRskBerat = '<a href="' . site_url('Dosen/scanBarcodePindah/rskBerat/' . $l->idUsulan) . '" class="btn btn-xs btn-primary">Scan</a>';
                    }
                    
                }

            } else if ($l->persetujuan == 2) {
                $status = 'Usulan disetujui, perpindahan tervalidasi';
            } else if ($l->persetujuan == 3) {
                $status = 'Usulan ditolak';
            } else {
                $status = 'unknown';
            }

            $row[] = $l->jmlBaik . '<br/>' . $scnBarcodeBaik;
            $row[] = $l->jmlRskRingan . '<br/>' . $scnBarcodeRskRingan;
            $row[] = $l->jmlRskBerat . '<br/>' . $scnBarcodeRskBerat;
            $row[] = $status;



            $data[] = $row;
        }

        $output = [
            'draw' => $_POST['draw'],
            'recordsTotal' => $this->countAllPindahBarang(),
            'recordsFiltered' => $this->countFilterPindahBarang(),
            'data' => $data,
        ];
        //output to json format
        echo json_encode($output);
    }
    // ## datatables kartu keluarga
// var $tb_sumbangan_buku = 'tb_sumbangan_buku';
    var $orderPindahBarang = [
        null,
        'namaBarang',
        'jmlSemua',
    ]; //set column field database for datatable orderable
    var $cariPindahBarang = ['namaBarang', 'namaPengusul', 'namaPrevJenisRuang', 'namaNextJenisRuang', 'namaPrevSubRuang', 'namaNextSubRuang']; //set column field database for datatable searchable
    var $deftOrderPindahBarang = ['namaBarang' => 'asc']; // default order
    function getListPindahBarang()
    {
        $this->_sqlPindahBarang();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    private function _sqlPindahBarang()
    {
        $mode = $this->uri->segment(3);
        $this->db->from('tbv_pindahBarang');
        if ($mode == 'saya') {
            $this->db->where('tbv_pindahBarang.identitasPengusul', $_SESSION['identitas']);
        }

        $i = 0;
        foreach ($this->cariPindahBarang as $item // loop column
        ) {
            if ($_POST['search']['value']) {
                // if datatable send POST for search
                if ($i === 0) {
                    // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->cariBarang) - 1 == $i) {
                    //last loop
                    $this->db->group_end();
                } //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            // here order processing
            $this->db->order_by(
                $this->orderPindahBarang[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } elseif (isset($this->deftOrderPindahBarang)) {
            $order = $this->deftOrderPindahBarang;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function countFilterPindahBarang()
    {
        $this->_sqlPindahBarang();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function countAllPindahBarang()
    {
        $this->db->from('tb_barang');
        return $this->db->count_all_results();
    }
    //  ## end  datatables

    public function simpanPindah()
    {
        $pos = $this->input->post();
        $this->_validSimpanPindahJs($pos);
        // echo "<pre/>";print_r($pos);
        //         exit;

        $data['prevJenisRuang'] = $pos['prevJenisRuang'];
        $data['kodebarang'] = $pos['prevKodeBarang'];
        $data['nextJenisRuang'] = $pos['jenisRuang'];
        $data['keterangan'] = $pos['keterangan'];
        $data['jmlBaik'] = $pos['jmlBaik'];
        $data['jmlRskRingan'] = $pos['jmlRskRingan'];
        $data['jmlRskBerat'] = $pos['jmlRskBerat'];
        $data['identitasPengusul'] = $_SESSION['identitas'];
        $data['persetujuan'] = $_SESSION['identitas'];
        $data['validasiBaik'] = 'N';
        $data['validasiRskRingan'] = 'N';
        $data['validasiRskBerat'] = 'N';
        $data['persetujuan'] = '0';

        $data['nextSubRuang'] = '';

        $detailLab = $pos['detailLab'];
        $detailKelas = $pos['detailKelas'];

        if ($detailLab != '' and $detailKelas == '') {
            $data['nextSubRuang'] = $pos['detailLab'];
        } else if ($detailLab == '' and $detailKelas != '') {
            $data['nextSubRuang'] = $pos['detailKelas'];
        }

        if ($pos['prevDetailLab'] != '' and $pos['prevDetailKelas'] == '') {
            $data['prevSubRuang'] = $pos['prevDetailLab'];
        } elseif ($pos['prevDetailLab'] == '' and $pos['prevDetailKelas'] != '') {
            $data['prevSubRuang'] = $pos['prevDetailKelas'];
        }

        $data = $this->security->xss_clean($data);

        $tambah = $this->db->insert('tb_pindahBarang', $data);

        if ($tambah) {
            $this->session->set_flashdata('success_redirect', 'Pengajuan pindah berhasil');

            // redirect('admin/snp','refresh');
        } else {
            $this->session->set_flashdata('error', 'Tambah data gagal');
            // redirect('admin/snp','refresh');
        }
        echo json_encode(array('valid' => true));
    }

    private function _validSimpanPindahJs($post)
    {
        $valid = true;
        $notif = [];

        if ($post['jenisRuang'] == '' || $post['jenisRuang'] == null) {
            $valid = false;
            $notif['info']['jenisRuang'] = 'Jenis ruang harus diisi!';
        } elseif ($post['jenisRuang'] == 6 and $post['detailLab'] == "") {
            $valid = false;
            $notif['info']['detailLab'] = 'Detail lab harus diisi!';
        } elseif ($post['jenisRuang'] == 7 and $post['detailKelas'] == "") {
            $valid = false;
            $notif['info']['detailKelas'] = 'Detail kelas harus diisi!';
        }

        if (strlen($post['prevKodeBarang']) != 7) {
            $valid = false;
            $notif['info']['prevKodeBarang'] =
                'Kode barang harus 7 digit!';
        } elseif (!is_numeric($post['prevKodeBarang'])) {
            $valid = false;
            $notif['info']['prevKodeBarang'] =
                'Kode barang harus angka!';
        } elseif ($post['prevKodeBarang'] == '' || $post['prevKodeBarang'] == null) {
            $valid = false;
            $notif['info']['prevKodeBarang'] =
                'Kode barang harus diisi!';
        }


        if ($post['prevNamaBarang'] == '' || $post['prevNamaBarang'] == null) {
            $valid = false;
            $notif['info']['prevNamaBarang'] = 'Nama barang harus diisi!';
        }

        if ($post['jmlBaik'] == '' || $post['jmlBaik'] == null) {
            $valid = false;
            $notif['info']['jmlBaik'] = 'Jumlah baik harus diisi minimal nol (0)!';
        }

        if ($post['jmlRskRingan'] == '' || $post['jmlRskRingan'] == null) {
            $valid = false;
            $notif['info']['jmlRskRingan'] = 'Jumlah rusak ringan harus diisi minimal nol (0)!';
        }

        if ($post['jmlRskBerat'] == '' || $post['jmlRskBerat'] == null) {
            $valid = false;
            $notif['info']['jmlRskBerat'] = 'Jumlah rusak berat harus diisi minimal nol (0)!';
        }

        if ($post['keterangan'] == '' || $post['keterangan'] == null) {
            $valid = false;
            $notif['info']['keterangan'] = 'Keterangan pemindahan harus diisi minimal nol (0)!';
        }

        if ($valid == false) {
            echo json_encode($notif);
            exit();
        }

    } // end validasi simpan pindah

    function scanBarcodePindah($kondisi,$id)
    {
        must_login();
        // $getBarang = $this->db->query('select * from tb_barang where kodeBarang = "' . $id . '"')->row_array();
        $getPindahBarang = $this->db->query('select * from tbv_pindahBarang where idUsulan = "' . $id . '"')->row_array();

        $data['kondisiBarang'] = ucwords(urldecode($kondisi));
        
        $data['namaBarang'] = $getPindahBarang['namaBarang'];
        $data['jenisRuangan'] = $getPindahBarang['namaNextJenisRuang'];
        $data['detailRuangan'] = $getPindahBarang['namaNextSubRuang'];
        $data['idUsulan'] = $id; // id usulan, bukan id barang
        $data['kode'] = $getPindahBarang['kodeBarang'];
        
        if ($kondisi == 'baik') {
            $data['jmlUsulan'] = $getPindahBarang['jmlBaik'];
        }
        else if($kondisi == 'rskRingan'){
            $data['jmlUsulan'] = $getPindahBarang['jmlRskRingan'];
        }
        else if($kondisi == 'rskBerat'){
            $data['jmlUsulan'] = $getPindahBarang['jmlRskBerat'];
        }
       


        $this->load->view('admin/meta');
        $this->load->view('admin/header');
        // $this->load->view('admin/side');
        $this->load->view('pengguna_scan_barcode_mutasi', $data);
        $this->load->view('admin/footer');
        // $this->load->view('admin/script');

    }

    function scanQrcodePindah($kondisi,$id)
    {
        must_login();
        // $getBarang = $this->db->query('select * from tb_barang where kodeBarang = "' . $id . '"')->row_array();
        $getPindahBarang = $this->db->query('select * from tbv_pindahBarang where idUsulan = "' . $id . '"')->row_array();

        $data['kondisiBarang'] = ucwords(urldecode($kondisi));
        
        $data['namaBarang'] = $getPindahBarang['namaBarang'];
        $data['jenisRuangan'] = $getPindahBarang['namaNextJenisRuang'];
        $data['detailRuangan'] = $getPindahBarang['namaNextSubRuang'];
        $data['idUsulan'] = $id; // id usulan, bukan id barang
        $data['kode'] = $getPindahBarang['kodeBarang'];
        
        if ($kondisi == 'baik') {
            $data['jmlUsulan'] = $getPindahBarang['jmlBaik'];
        }
        else if($kondisi == 'rskRingan'){
            $data['jmlUsulan'] = $getPindahBarang['jmlRskRingan'];
        }
        else if($kondisi == 'rskBerat'){
            $data['jmlUsulan'] = $getPindahBarang['jmlRskBerat'];
        }
       


        $this->load->view('admin/meta');
        $this->load->view('admin/header');
        $this->load->view('admin/side');
        $this->load->view('pengguna_scan_qrcode_mutasi', $data);
        $this->load->view('admin/footer');
        $this->load->view('admin/script');

    }

    public function simpanScanPindahValidasi(){
        $pos = $this->input->post('data');
        // echo "<pre/>";print_r($pos);
        if ($pos['kondisiBarang'] == 'Baik') {
            $dtUpdate['validasiBaik'] = 'Y';
        }else if($pos['kondisiBarang'] == 'RskRingan'){
            $dtUpdate['validasiRskRingan'] = 'Y';
        }else if($pos['kondisiBarang'] == 'RskBerat'){
            $dtUpdate['validasiRskBerat'] = 'Y';
        }

        $this->db->where('tb_pindahBarang.id',$pos['idUsulan']);
        $aksiUpdate = $this->db->update('tb_pindahbarang',$dtUpdate);
        if ($aksiUpdate) {
            $this->cekValidasiPindah($pos['idUsulan']);
            $respon = array('status'=>'sukses');
            echo json_encode($respon);
        }
    }

    private function cekValidasiPindah($idUsulan){
        // untuk menentukan status persetujuan. Jika sudah tervalidasi semua, maka status persetujuan diganti 2. catatan lain silahkan lihat di kolom persetujua. 
        $cekValidasi = $this->db->query('Select * from tb_pindahBarang where id ="'.$idUsulan.'" and validasiBaik = "Y" and validasiRskRingan = "Y" and validasiRskBerat = "Y" ')->num_rows();
        if ($cekValidasi > 0) {
            $dtUpdate['persetujuan'] = '2';
            $this->db->where('id',$idUsulan);
            $this->db->update('tb_pindahBarang',$dtUpdate); 
        }
    }
// end pindah barang dosen.

}