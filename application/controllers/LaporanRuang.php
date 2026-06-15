<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LaporanRuang extends CI_Controller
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
        $this->load->view('admin/laporan_ruang', $data);
        $this->load->view('admin/footer');
        $this->load->view('admin/script');

    }

    public function listLapRuangJs()
    {
        $list = $this->getListLapRuang();

        $data = [];
        $no = $_POST['start'];

        foreach ($list as $l) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = $l->namaJenisRuang;
            $row[] = $l->namaSubRuang;
            $row[] = $l->namaPengelola;

            $data[] = $row;
        }

        $output = [
            'draw' => $_POST['draw'],
            'recordsTotal' => $this->countAllLapRuang(),
            'recordsFiltered' => $this->countFilterLapRuang(),
            'data' => $data,
        ];
        //output to json format
        echo json_encode($output);
    }
    //datatables kelola pindah barang
    var $orderLapRuang = [
        null,
        'namaJenisRuang',
        'namaSubRuang',
        'namaPengelola',
    ]; //set column field database for datatable orderable
    var $cariLapRuang = ['namaJenisRuang', 'namaSubRuang','namaPengelola']; //set column field database for datatable searchable
    var $deftOrderLapRuang = ['namaJenisRuang' => 'asc']; // default order
    function getListLapRuang()
    {
        $this->_sqlLapRuang();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    private function _sqlLapRuang()
    {

        $this->db->from('tbv_laporanRuang');

        $i = 0;
        foreach ($this->cariLapRuang as $item // loop column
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

                if (count($this->cariLapRuang) - 1 == $i) {
                    //last loop
                    $this->db->group_end();
                } //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            // here order processing
            $this->db->order_by(
                $this->orderLapRuang[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } elseif (isset($this->deftOrderLapRuang)) {
            $order = $this->deftOrderLapRuang;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function countFilterLapRuang()
    {
        $this->_sqlLapRuang();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function countAllLapRuang()
    {
        $this->db->from('tbv_laporanRuang');
        return $this->db->count_all_results();
    }
//datatables end

public function printPdf(){
    $data['ruang'] = $this->db->get('tbv_laporanRuang')->result_array();
    $this->load->library('pdf');
    $this->pdf->setPaper('A4','potrait');
    $this->pdf->filename = "Cetak laporan ruang".time();
    $this->pdf->set_option('isRemoteEnabled', true);//untuk dapat menampilkan gambar
    $this->pdf->load_view('admin/laporan_ruang_pdf',$data);
}

}