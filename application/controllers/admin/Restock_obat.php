<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Restock_obat extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_obat');
        $this->load->model('M_restock_obat');
        $this->load->model('M_akun');
    }
    public function index()
    {
        $data['title'] = 'Obat Restock';
        $data['active'] = 'in';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['ro'] = $this->M_restock_obat->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/restock_obat/v_data', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    public function select()
    {
        $data['title'] = 'Obat Restock';
        $data['active'] = 'in';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['ob'] = $this->M_obat->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/restock_obat/v_select', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    public function add($id_obat)
    {
        $data['title'] = 'Obat Restock';
        $data['active'] = 'in';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('id_obat' => $id_obat);
        $data['ob'] = $this->M_obat->data_id($where);

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/restock_obat/v_add', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }
    public function insert()
    {
        date_default_timezone_set('Asia/Manila');

        $id_obat = $this->input->post('id_obat');
        $tgl_masuk = $this->input->post('tgl_masuk');
        $jumlah = $this->input->post('jumlah');
        $catatan_ro = $this->input->post('catatan_ro');
        $stok = $this->input->post('stok');

        $data = array(
            'id_obat' => $id_obat,
            'tgl_masuk' => $tgl_masuk,
            'jumlah' => $jumlah,
            'catatan_ro' => $catatan_ro,
            'status_ro' => 'Konfirmasi',
        );

        $this->M_restock_obat->insert($data, 'restock_obat');
        $this->add_stock($id_obat, $stok, $jumlah);
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di tambahkan</div>');
        redirect('admin/restock_obat');
    }
    private function add_stock($id_obat, $stok, $jumlah)
    {
        $tambah_stok = $stok + $jumlah;

        $data = array(
            'stok' => $tambah_stok,
            // 'tgl_pembaruan' => date('Y-m-d')
        );

        $where = array('id_obat' => $id_obat);
        $this->M_obat->update($where, $data, 'obat');
    }

    public function reject()
    {
        $id_ro = $this->input->post('id_ro');
        $id_obat = $this->input->post('id_obat');
        $jumlah = $this->input->post('jumlah');
        $stok = $this->input->post('stok');

        $data = array('status_ro' => 'Batal');

        $where = array('id_ro' => $id_ro);

        $this->M_restock_obat->update($where, $data, 'restock_obat');
        $this->reduce_stock($id_obat, $stok, $jumlah);
        $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"><i class="fas fa-times"></i><i class="fas fa-times"></i> Transaksi berhasil dibatalkan</div>');
        redirect('admin/restock_obat');
    }
    private function reduce_stock($id_obat, $stok, $jumlah)
    {
        $kurang_stok = $stok - $jumlah;

        $data = array(
            'stok' => $kurang_stok,
            // 'tgl_pembaruan' => date('Y-m-d')
        );

        $where = array('id_obat' => $id_obat);
        $this->M_obat->update($where, $data, 'obat');
    }

    public function delete($id_ro)
    {
        $where = array('id_ro' => $id_ro);
        $this->M_restock_obat->delete($where, 'restock_obat');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di hapus</div>');
        redirect('admin/restock_obat');
    }

    public function file()
    {
        $data['title'] = 'Laporan Transaksi Obat Restock';
        $data['active'] = 'in';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');

        if ($tgl_awal <= $tgl_akhir) {
            $data['ro'] = $this->M_restock_obat->select_date($tgl_awal, $tgl_akhir);

            $this->load->view('admin/restock_obat/v_print', $data, $tgl_awal, $tgl_akhir);
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"><i class="fas fa-calendar"></i> Tanggal awal harus lebih kecil dari pada tanggal akhir!!! <i class="fas fa-times"></i><i class="fas fa-times"></i></div>');
            redirect('admin/restock_obat/');
        }
    }
}
