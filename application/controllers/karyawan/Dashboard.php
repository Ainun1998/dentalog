<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_pasien');
        $this->load->model('M_pemeriksaan');
        $this->load->model('M_akun');
    }
    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['active'] = 'Dashboard';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['pem'] = $this->M_pemeriksaan->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/sidebar', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('karyawan/v_dashboard', $data);
        $this->load->view('templates/main/footer');
    }

    public function print()
    {
        $data['title'] = 'Cetak Laporan Data Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();
        $data['pem'] = $this->M_pemeriksaan->select();


        if ($this->session->userdata('level') == 'Karyawan') {
            $this->load->view('karyawan/v_print', $data);
        } else {
            $this->load->view('templates/main/header', $data);
            $this->load->view('templates/main/navbar', $data);
            $this->load->view('templates/main/sidebar', $data);
            $this->load->view('other/forbiden', $data);
            $this->load->view('templates/main/footer');
        }
    }
}
