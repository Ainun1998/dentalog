<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penebusan_obat extends CI_Controller
{
    // Method yang berfungsi sebagai penyimpanan variabel global
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_pasien');
        $this->load->model('M_pemeriksaan');
        $this->load->model('M_obat');
        $this->load->model('M_penebusan_obat');
    }

    // Method yang berfungsi sebagai function default pada class Penebusan Obat
    // Bagian ini juga sebagai halaman default pada class Penebusan Obat
    public function index()
    {
        $data['title'] = 'Penebusan Obat';
        $data['active'] = 'Penebusan Obat';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['po'] = $this->M_penebusan_obat->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Karyawan') {
            $this->load->view('karyawan/penebusan_obat/v_data', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman detail Penebusan Obat
    public function printx()
    {
        $data['title'] = 'Penebusan Obat';
        $data['active'] = 'Penebusan Obat';
        // $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['po'] = $this->M_penebusan_obat->select();

        $this->load->view('karyawan/penebusan_obat/v_printx', $data);
    }


}
