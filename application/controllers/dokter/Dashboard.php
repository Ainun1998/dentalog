<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_pasien');
        $this->load->model('M_pemeriksaan');
        $this->load->model('M_obat');
        $this->load->model('M_penebusan_obat');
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
        $this->load->view('dokter/v_dashboard', $data);
        $this->load->view('templates/main/footer');
    }
    public function pendapatan_harian()
    {
        $data['title'] = 'Pendapatan';
        $data['active'] = 'Harian';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['pem'] = $this->M_pemeriksaan->select();
        $data['po'] = $this->M_penebusan_obat->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/sidebar', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('dokter/pendapatan/v_harian', $data);
        $this->load->view('templates/main/footer');
    }
    public function pendapatan_bulanan()
    {
        $data['title'] = 'Pendapatan';
        $data['active'] = 'Bulanan';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['pem'] = $this->M_pemeriksaan->select();
        $data['po'] = $this->M_penebusan_obat->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/sidebar', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('dokter/pendapatan/v_bulanan', $data);
        $this->load->view('templates/main/footer');
    }
    public function pendapatan_tahunan()
    {
        $data['title'] = 'Pendapatan';
        $data['active'] = 'Tahunan';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['pem'] = $this->M_pemeriksaan->select();
        $data['po'] = $this->M_penebusan_obat->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/sidebar', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('dokter/pendapatan/v_tahunan', $data);
        $this->load->view('templates/main/footer');
    }

    public function print_harian()
    {
        $data['title'] = 'Cetak Laporan Data Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();
        $data['pem'] = $this->M_pemeriksaan->select();
        $data['po'] = $this->M_penebusan_obat->select();


        if ($this->session->userdata('level') == 'Dokter') {
            $this->load->view('dokter/pendapatan/v_print_harian', $data);
        } else {
            $this->load->view('templates/main/header', $data);
            $this->load->view('templates/main/navbar', $data);
            $this->load->view('templates/main/sidebar', $data);
            $this->load->view('other/forbiden', $data);
            $this->load->view('templates/main/footer');
        }
    }
    public function print_bulanan()
    {
        $data['title'] = 'Cetak Laporan Data Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();
        $data['pem'] = $this->M_pemeriksaan->select();
        $data['po'] = $this->M_penebusan_obat->select();

        if ($this->session->userdata('level') == 'Dokter') {
            $this->load->view('dokter/pendapatan/v_print_bulanan', $data);
        } else {
            $this->load->view('templates/main/header', $data);
            $this->load->view('templates/main/navbar', $data);
            $this->load->view('templates/main/sidebar', $data);
            $this->load->view('other/forbiden', $data);
            $this->load->view('templates/main/footer');
        }
    }
    public function print_tahunan()
    {
        $data['title'] = 'Cetak Laporan Data Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();
        $data['pem'] = $this->M_pemeriksaan->select();
        $data['po'] = $this->M_penebusan_obat->select();
        
        if ($this->session->userdata('level') == 'Dokter') {
            $this->load->view('dokter/pendapatan/v_print_tahunan', $data);
        } else {
            $this->load->view('templates/main/header', $data);
            $this->load->view('templates/main/navbar', $data);
            $this->load->view('templates/main/sidebar', $data);
            $this->load->view('other/forbiden', $data);
            $this->load->view('templates/main/footer');
        }
    }
}
