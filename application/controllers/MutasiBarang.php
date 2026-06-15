<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MutasiBarang extends CI_Controller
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
        // is_admin();

        $data['user'] = $_SESSION['user'];
        $this->load->view('admin/meta');
        $this->load->view('admin/header');
        $this->load->view('admin/side');
        $this->load->view('admin/mutasi_barang', $data);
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

            if ($l->persetujuan == 0) {
                $status = '<span class="bg-info text-center"> Usulan</span>';
                $aksi = ' <br/>
                    <div class="form-group">
                        <label for="">Ubah : </label>
                        <select class="ubah-persetujuan" name="" id="setuju-'.$l->idUsulan.'">
                            <option value="" selected>Pilih</option>
                            <option value="1">Setujui</option>
                            <option value="3" >Tolak</option>
                        </select>
                    </div>
                    ';
            } else if ($l->persetujuan == 1) {
                $status = '<span class="bg-success text-center">Disetujui</span>';
                $aksi = ' <br/>
                    <div class="form-group">
                        <label for="">Ubah : </label>
                        <select class="ubah-persetujuan" name="" id="setuju-'.$l->idUsulan.'" )>
                            <option value="" selected>Pilih</option>
                            <option value="1">Setujui</option>
                            <option value="3">Tolak</option>
                        </select>
                    </div>
                    ';
            } else if ($l->persetujuan == 2) {
                $status = '<span class="bg-primary text-center">Disetujui, tervalidasi<span>';
                $aksi = ' <br/>
                    Tidak dapat diubah lagi.
                    ';
            } else if ($l->persetujuan == 3) {
                $status = '<span class="bg-danger text-center">Ditolak</span>';
                $aksi = ' <br/>
                    <div class="form-group">
                        <label for="">Ubah : </label>
                        <select class="ubah-persetujuan" name="" id="setuju-'.$l->idUsulan.'" >
                            <option value="" selected>Pilih</option>
                            <option value="1">Setujui</option>
                            <option value="3">Tolak</option>
                        </select>
                    </div>
                    ';
            } else {
                $status = 'unknown';
            }

            $row[] = $l->jmlBaik;
            $row[] = $l->jmlRskRingan;
            $row[] = $l->jmlRskBerat;
            $row[] = '<h4>' . $status . '</h4>' . $aksi;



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
    //datatables kelola pindah barang
    var $orderPindahBarang = [
        null,
        'namaBarang',
        'namaPengusul',
        'namaPrevJenisRuang',
        'namaNextJenisRuang',
        'jmlBaik',
        'jmlRskRingan',
        'jmlRskBerat',
    ]; //set column field database for datatable orderable
    var $cariPindahBarang = ['namaBarang', 'kodeBarang','namaPengusul','namaPrevJenisRuang']; //set column field database for datatable searchable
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

                if (count($this->cariPindahBarang) - 1 == $i) {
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
//datatables end

public function simpanPersetujuanJs(){
    $pos  = $this->input->post();
    $id = explode('-',$pos['id']);
    $id = $id[1];
    // print_r($id[1]);
    $dtUpdate['persetujuan'] = $pos['persetujuan'];
    $dtUpdate = $this->security->xss_clean($dtUpdate);

    $this->db->where('tb_pindahbarang.id',$id);
    $aksiUpdate = $this->db->update('tb_pindahbarang',$dtUpdate);
    if ($aksiUpdate) {
        $dtRespon['status'] = true;
        echo json_encode($dtRespon);
    }

}
}