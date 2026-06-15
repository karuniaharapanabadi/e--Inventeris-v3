<?php
defined('BASEPATH') or exit('No direct script access allowed');

class KelolaBarang extends CI_Controller
{

    public function index()
    {
        must_login();
        is_admin();

        $data['kelas'] = $this->db->query('select * from tb_ruang where jenisRuang = 7')->result_array(); // 14
        $data['jnsRuang'] = $this->db->query('select * from tb_listruang where idRuang <> \'\' ')->result_array();
        $data['detailLab'] = $this->db->query('select * from tb_listruang where lab <> \'\' ')->result_array();

        $this->load->view('admin/meta');
        $this->load->view('admin/header');
        $this->load->view('admin/side');
        $this->load->view('admin/script');
        $this->load->view('admin/kelola_barang', $data);
        $this->load->view('admin/footer');


    }

    public function prevDatajs($kode)
    {
        // previews data untuk modal update
        $getData = $this->db->query('select * from tb_barang where kodeBarang =' . $kode . '')->row_array();

        $data['namaBarang'] = $getData['namaBarang'];
        $data['kodeBarang'] = $getData['kodeBarang'];
        $data['detailLab'] = $getData['detailLab'];
        $data['idRuang'] = $getData['idRuang'];
        $data['idBarang'] = $getData['id_'];
        $data['jenisRuangan'] = $getData['jenisRuangan'];
        echo json_encode($data);
    }
    public function listBarangJs()
    {
        $list = $this->getListBarang();
        // echo "<pre/>";print_r($list);
        //         exit;
        $data = [];
        $no = $_POST['start'];

        foreach ($list as $l) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = $l->kodeBarang;
            $row[] = $l->namaBarang;

            $row[] = $l->jnsRuang;
            if ($l->detailLab != '') {
                // $getDetaillab = $this->db->query()->row_array();
                $row[] = $l->namaLab;
            } else if ($l->idRuang != '') {
                // detail ruang kelas
                $row[] = $l->namaRuang;
            } else {
                $row[] = '-';
            }

            $row[] = '<a href="' . base_url('index.php/hapus/barang/') . $l->id_ . '" onclick="return confirm(\'Anda akan menghapus' . $l->namaBarang . ' \')"><span class="fa fa-trash"></span> Hapus</a>
            <br/>' .
                '<a href="#" onclick="modalUpdate(' . $l->kodeBarang . ')"><span class="fa fas fa-edit"></span> Update</a><br/>' .
                '<a href="' . base_url('index.php/qr/barang/') . $l->kodeBarang . '" target="blank")><span class="fa fa-qrcode"></span> Qrcode</a>'
            ;

            $data[] = $row;
        }

        $output = [
            'draw' => $_POST['draw'],
            'recordsTotal' => $this->countAllBarang(),
            'recordsFiltered' => $this->countFilterBarang(),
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
        'jnsRuang',
        'detailLab',
    ]; //set column field database for datatable orderable
    var $cariBarang = ['kodeBarang','namaBarang', 'jnsRuang']; //set column field database for datatable searchable
    var $deftOrderBarang = ['namaBarang' => 'asc']; // default order
    function getListBarang()
    {
        $this->_sqlBarang();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    private function _sqlBarang()
    {
        $this->db->from('tb_barang');
        $this->db->join('tb_listRuang', 'tb_listRuang.idRuang = tb_barang.jenisRuangan', 'left');
        $this->db->join('tb_ruang', 'tb_ruang.id_ = tb_barang.idRuang', 'left');
        $this->db->select('tb_barang.id_,
        tb_barang.namaBarang, 
        tb_barang.kodeBarang,
        tb_barang.detailLab, 
        tb_barang.idRuang, 
        tb_ruang.namaRuang,
        tb_listRuang.jnsRuang,
        (select jnsRuang from tb_listruang where tb_listruang.lab = tb_barang.detailLab limit 1) AS namaLab
        ');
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

    function countFilterBarang()
    {
        $this->_sqlBarang();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function countAllBarang()
    {
        $this->db->from('tb_barang');
        return $this->db->count_all_results();
    }
//  ## end  datatables data siswa
}