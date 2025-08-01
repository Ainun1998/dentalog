<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kas_masuk extends CI_Controller
{
    // Method yang berfungsi sebagai penyimpanan variabel global
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_kas_masuk');
    }

    // Method yang berfungsi sebagai function default pada class Kas Masuk
    // Bagian ini juga sebagai halaman default pada class Kas Masuk
    public function index()
    {
        $data['title'] = 'Kas Masuk';
        $data['active'] = 'Kas Masuk';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['km'] = $this->M_kas_masuk->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/kas_masuk/v_data', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }


    // Method ini berfungsi sebagai tempat menampilkan halaman tambah Kas Masuk
    public function add()
    {
        $data['title'] = 'Tambah Kas Masuk';
        $data['active'] = 'Kas Masuk';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/kas_masuk/v_add', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai proses penyimpanan data yang sudah di masukkan pada form tambah Pasien
    public function insert()
    {
        $masuk_dari = $this->input->post('masuk_dari');
        $tgl_masuk = $this->input->post('tgl_masuk');
        $jam_masuk = $this->input->post('jam_masuk');
        $nominal_masuk = $this->input->post('nominal_masuk');
        $catatan_masuk = $this->input->post('catatan_masuk');

        $data = array(
            'id_km' => 'KM'. date('ymdHis'),
            'masuk_dari' => $masuk_dari,
            'tgl_masuk' => $tgl_masuk,
            'jam_masuk' => $jam_masuk,
            'nominal_masuk' => $nominal_masuk,
            'catatan_masuk' => $catatan_masuk,
        );

        $this->M_kas_masuk->insert($data, 'kas_masuk');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di tambahkan</div>');
        redirect('admin/kas_masuk');
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman edit Kas Masuk
    public function edit($id_km)
    {
        $data['title'] = 'Edit Kas Masuk';
        $data['active'] = 'Kas Masuk';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('id_km' => $id_km);
        $data['km'] = $this->M_kas_masuk->data_id($where);

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/kas_masuk/v_edit', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai proses penyimpanan data yang sudah di masukkan dan diperbarui pada form edit Pasien
    public function update()
    {
        $id_km = $this->input->post('id_km');
        $masuk_dari = $this->input->post('masuk_dari');
        $tgl_masuk = $this->input->post('tgl_masuk');
        $jam_masuk = $this->input->post('jam_masuk');
        $nominal_masuk = $this->input->post('nominal_masuk');
        $catatan_masuk = $this->input->post('catatan_masuk');

        $data = array(
            'masuk_dari' => $masuk_dari,
            'tgl_masuk' => $tgl_masuk,
            'jam_masuk' => $jam_masuk,
            'nominal_masuk' => $nominal_masuk,
            'catatan_masuk' => $catatan_masuk,
        );

        $where = array('id_km' => $id_km);
        $this->M_kas_masuk->update($where, $data, 'kas_masuk');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di perbarui</div>');
        redirect('admin/kas_masuk');
    }

    // Method ini berfungsi sebagai proses penghapusan data Pasien yang terpilih
    public function delete($id_km)
    {
        $where = array('id_km' => $id_km);
        // $id = $id_km;
        // if ($this->M_kas_masuk->restrict($id) != 0) {
        //     $this->session->set_flashdata('message', '<div class="alert alert-danger"role="alert"><i class="fas fa-times"></i><i class="fas fa-times"></i> Data Kas Masuk yang dipilih sedang digunakan di salah satu data pemeriksaan. Hapus terlebih dahulu data pemeriksaan/obat tersebut atau ganti obat nya!!!</div>');
        // } else {
            $this->M_kas_masuk->delete($where, 'kas_masuk');
            $this->session->set_flashdata('message', '<div class="alert alert-success"role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di hapus</div>');
        // }
        redirect('admin/kas_masuk');
    }


    public function printx()
    {
        $data['title'] = 'Cetak Laporan Data Kas Masuk';
        $data['active'] = 'Kas Masuk';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();
        $data['km'] = $this->M_kas_masuk->select();


        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/kas_masuk/v_printx', $data);
        } else {
            $this->load->view('templates/main/header', $data);
            $this->load->view('templates/main/navbar', $data);
            $this->load->view('templates/main/sidebar', $data);
            $this->load->view('other/forbiden', $data);
            $this->load->view('templates/main/footer');
        }
    }
}
