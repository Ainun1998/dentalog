<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kas_keluar extends CI_Controller
{
    // Method yang berfungsi sebagai penyimpanan variabel global
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_kas_keluar');
    }

    // Method yang berfungsi sebagai function default pada class Kas Keluar
    // Bagian ini juga sebagai halaman default pada class Kas Keluar
    public function index()
    {
        $data['title'] = 'Kas Keluar';
        $data['active'] = 'Kas Keluar';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['kk'] = $this->M_kas_keluar->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/kas_keluar/v_data', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }


    // Method ini berfungsi sebagai tempat menampilkan halaman tambah Kas Keluar
    public function add()
    {
        $data['title'] = 'Tambah Kas Keluar';
        $data['active'] = 'Kas Keluar';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/kas_keluar/v_add', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai proses penyimpanan data yang sudah di keluarkan pada form tambah Pasien
    public function insert()
    {
        $keluar_untuk = $this->input->post('keluar_untuk');
        $tgl_keluar = $this->input->post('tgl_keluar');
        $jam_keluar = $this->input->post('jam_keluar');
        $nominal_keluar = $this->input->post('nominal_keluar');
        $catatan_keluar = $this->input->post('catatan_keluar');

        $data = array(
            'id_kk' => 'KM'. date('ymdHis'),
            'keluar_untuk' => $keluar_untuk,
            'tgl_keluar' => $tgl_keluar,
            'jam_keluar' => $jam_keluar,
            'nominal_keluar' => $nominal_keluar,
            'catatan_keluar' => $catatan_keluar,
        );

        $this->M_kas_keluar->insert($data, 'kas_keluar');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di tambahkan</div>');
        redirect('admin/kas_keluar');
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman edit Kas Keluar
    public function edit($id_kk)
    {
        $data['title'] = 'Edit Kas Keluar';
        $data['active'] = 'Kas Keluar';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('id_kk' => $id_kk);
        $data['kk'] = $this->M_kas_keluar->data_id($where);

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/kas_keluar/v_edit', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai proses penyimpanan data yang sudah di keluarkan dan diperbarui pada form edit Pasien
    public function update()
    {
        $id_kk = $this->input->post('id_kk');
        $keluar_untuk = $this->input->post('keluar_untuk');
        $tgl_keluar = $this->input->post('tgl_keluar');
        $jam_keluar = $this->input->post('jam_keluar');
        $nominal_keluar = $this->input->post('nominal_keluar');
        $catatan_keluar = $this->input->post('catatan_keluar');

        $data = array(
            'keluar_untuk' => $keluar_untuk,
            'tgl_keluar' => $tgl_keluar,
            'jam_keluar' => $jam_keluar,
            'nominal_keluar' => $nominal_keluar,
            'catatan_keluar' => $catatan_keluar,
        );

        $where = array('id_kk' => $id_kk);
        $this->M_kas_keluar->update($where, $data, 'kas_keluar');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di perbarui</div>');
        redirect('admin/kas_keluar');
    }

    // Method ini berfungsi sebagai proses penghapusan data Pasien yang terpilih
    public function delete($id_kk)
    {
        $where = array('id_kk' => $id_kk);
        // $id = $id_kk;
        // if ($this->M_kas_keluar->restrict($id) != 0) {
        //     $this->session->set_flashdata('message', '<div class="alert alert-danger"role="alert"><i class="fas fa-times"></i><i class="fas fa-times"></i> Data Kas Keluar yang dipilih sedang digunakan di salah satu data pemeriksaan. Hapus terlebih dahulu data pemeriksaan/obat tersebut atau ganti obat nya!!!</div>');
        // } else {
            $this->M_kas_keluar->delete($where, 'kas_keluar');
            $this->session->set_flashdata('message', '<div class="alert alert-success"role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di hapus</div>');
        // }
        redirect('admin/kas_keluar');
    }


    public function printx()
    {
        $data['title'] = 'Cetak Laporan Data Kas Keluar';
        $data['active'] = 'Kas Keluar';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();
        $data['kk'] = $this->M_kas_keluar->select();


        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/kas_keluar/v_printx', $data);
        } else {
            $this->load->view('templates/main/header', $data);
            $this->load->view('templates/main/navbar', $data);
            $this->load->view('templates/main/sidebar', $data);
            $this->load->view('other/forbiden', $data);
            $this->load->view('templates/main/footer');
        }
    }
}
