<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pasien extends CI_Controller
{
    // Method yang berfungsi sebagai penyimpanan variabel global
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_pasien');
        $this->load->model('M_pemeriksaan');
        $this->load->model('M_obat');
    }

    // Method yang berfungsi sebagai function default pada class Pasien
    // Bagian ini juga sebagai halaman default pada class Pasien
    public function index()
    {
        $data['title'] = 'Pasien';
        $data['active'] = 'Pasien';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['pas'] = $this->M_pasien->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/pasien/v_data', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman detail Pasien
    public function detail($id)
    {
        $data['title'] = 'Detail Pasien';
        $data['active'] = 'Pasien';
        // $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('nik' => $id);
        $data['pas'] = $this->M_pasien->data_id($where);
        $data['pem'] = $this->M_pemeriksaan->select();

        $this->load->view('templates/sec/header', $data);
        $this->load->view('templates/sec/navbar', $data);
        $this->load->view('templates/sec/sidebar', $data);
        $this->load->view('pasien/v_detail', $data);
        $this->load->view('templates/sec/footer');
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman detail Pemeriksaan
    public function detail_pemeriksaan($id_pemeriksaan)
    {
        $data['title'] = 'Detail Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        // $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('id_pemeriksaan' => $id_pemeriksaan);
        $data['pem'] = $this->M_pemeriksaan->data_id($where);
        $data['po'] = $this->M_pemeriksaan->select1($id_pemeriksaan);

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        $this->load->view('pasien/v_detail_pemeriksaan', $data);
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman detail Pasien
    public function print($nik)
    {
        $data['title'] = 'Detail Pasien';
        $data['active'] = 'Pasien';
        // $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('nik' => $nik);
        $data['pas'] = $this->M_pasien->data_id($where);
        $data['pem'] = $this->M_pemeriksaan->select();

        $this->load->view('pasien/v_print', $data);
    }

    public function printx($id_pemeriksaan)
    {
        $data['title'] = 'Laporan Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        // $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('id_pemeriksaan' => $id_pemeriksaan);
        $data['pem'] = $this->M_pemeriksaan->data_id($where);
        $data['po'] = $this->M_pemeriksaan->select1($id_pemeriksaan);

        $this->load->view('pasien/v_printx', $data);
    }
}
