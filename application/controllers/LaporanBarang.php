<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LaporanBarang extends CI_Controller
{

    public function __construct()
    {
        parent::__construct(); // Call the CI_Controller constructor
        // Load any models, libraries, or helpers you need
        // $this->load->model('my_model');
        // $this->load->helper('url');
        // $this->load->library('session');
    }

    public function index()
    {
        must_login();

        $data['user'] = $_SESSION['user'];
        $this->load->view('admin/meta');
        $this->load->view('admin/header');
        $this->load->view('admin/side');
        $this->load->view('admin/laporan_barang', $data);
        $this->load->view('admin/footer');
        $this->load->view('admin/script');

    }

    public function listLapBarangJs()
    {
        $list = $this->getListLapBarang();

        $data = [];
        $no = $_POST['start'];

        foreach ($list as $l) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = $l->kodeBarang;
            $row[] = $l->namaBarang ;
            $row[] = $l->namaJenisRuang;
            $row[] = $l->namaSubRuang;
            $row[] = $l->jmlSemua;
            $row[] = $l->jmlBaik;
            $row[] = $l->jmlRskRingan;
            $row[] = $l->jmlRskBerat;
            $row[] = $l->jmlPerlu;

            $data[] = $row;
        }

        $output = [
            'draw' => $_POST['draw'],
            'recordsTotal' => $this->countAllLapBarang(),
            'recordsFiltered' => $this->countFilterLapBarang(),
            'data' => $data,
        ];
        //output to json format
        echo json_encode($output);
    }
    //datatables kelola pindah barang
    var $orderLapBarang = [
        null,
        'kodeBarang',
        'namaBarang',
        'namaJenisRuang',
        'namaSubRuang',
        'jmlSemua',
        'jmlBaik',
        'jmlRskRingan',
        'jmlRskBerat',
        'jmlPerlu',
    ]; //set column field database for datatable orderable
    var $cariLapBarang = ['namaBarang', 'kodeBarang','namaJenisRuang','namaSubRuang']; //set column field database for datatable searchable
    var $deftOrderLapBarang = ['namaBarang' => 'asc']; // default order
    function getListLapBarang()
    {
        $this->_sqlLapBarang();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    private function _sqlLapBarang()
    {
        $mode = $this->uri->segment(3);
        $this->db->from('tbv_laporanBarang');
        if ($mode == 'saya') {
            $this->db->where('tbv_laporanBarang.identitasPengusul', $_SESSION['identitas']);
        }

        $i = 0;
        foreach ($this->cariLapBarang as $item // loop column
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

                if (count($this->cariLapBarang) - 1 == $i) {
                    //last loop
                    $this->db->group_end();
                } //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            // here order processing
            $this->db->order_by(
                $this->orderLapBarang[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } elseif (isset($this->deftOrderLapBarang)) {
            $order = $this->deftOrderLapBarang;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function countFilterLapBarang()
    {
        $this->_sqlLapBarang();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function countAllLapBarang()
    {
        $this->db->from('tbv_laporanBarang');
        return $this->db->count_all_results();
    }
//datatables end

// public function simpanPersetujuanJs(){
//     $pos  = $this->input->post();
//     $id = explode('-',$pos['id']);
//     $id = $id[1];
//     // print_r($id[1]);
//     $dtUpdate['persetujuan'] = $pos['persetujuan'];
//     $dtUpdate = $this->security->xss_clean($dtUpdate);

//     $this->db->where('tb_laporanBarang.id',$id);
//     $aksiUpdate = $this->db->update('tb_laporanbarang',$dtUpdate);
//     if ($aksiUpdate) {
//         $dtRespon['status'] = true;
//         echo json_encode($dtRespon);
//     }

// }

public function printPdf(){
    $this->db->order_by('jmlPerlu');
    $barang = $this->db->get('tbv_laporanBarang')->result_array();
    $data['barang'] = $barang;
    $this->load->library('pdf');
    $this->pdf->setPaper('A4','potrait');
    $this->pdf->filename = "Cetak laporan barang".time();
    $this->pdf->set_option('isRemoteEnabled', true);//untuk dapat menampilkan gambar
    $this->pdf->load_view('admin/laporan_barang_pdf',$data);
}

}