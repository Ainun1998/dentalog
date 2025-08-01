<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pemeriksaan extends CI_Controller
{
    // Method yang berfungsi sebagai penyimpanan variabel global
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_pasien');
        $this->load->model('M_pemeriksaan');
        $this->load->model('M_obat');
    }

    // Method yang berfungsi sebagai function default pada class Pemeriksaan
    // Bagian ini juga sebagai halaman default pada class Pemeriksaan
    public function index()
    {
        $data['title'] = 'Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['pem'] = $this->M_pemeriksaan->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/pemeriksaan/v_data', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }


    // Method ini berfungsi sebagai tempat menampilkan halaman tambah Pemeriksaan
    public function add()
    {
        $data['title'] = 'Tambah Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['pas'] = $this->M_pasien->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/pemeriksaan/v_add', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai proses penyimpanan data yang sudah di masukkan pada form tambah Pemeriksaan
    public function insert()
    {
        $id_pasien = $this->input->post('id_pasien');
        $tgl_periksa = $this->input->post('tgl_periksa');
        $keluhan = $this->input->post('keluhan');
        $diagnosa = $this->input->post('diagnosa');
        $terapi = $this->input->post('terapi');
        $lainnya = $this->input->post('lainnya');
        $pendata = $this->input->post('pendata');

        $data = array(
            'id_pemeriksaan' => date('YmdHis'),
            'id_pasien' => $id_pasien,
            'tgl_periksa' => $tgl_periksa,
            'keluhan' => $keluhan,
            'diagnosa' => $diagnosa,
            'terapi' => $terapi,
            'lainnya' => $lainnya,
            'ditambahkan_oleh' => $pendata,
            'ditambahkan_pada' => date('Y-m-d'),
            'diperbarui_oleh' => $pendata,
            'diperbarui_pada' => date('Y-m-d')
        );

        $this->M_pemeriksaan->insert($data, 'pemeriksaan');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di tambahkan</div>');
        redirect('admin/pemeriksaan');
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman edit Pemeriksaan
    public function edit($id_pemeriksaan)
    {
        $data['title'] = 'Edit Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['pas'] = $this->M_pasien->select();
        $data['ob'] = $this->M_obat->select();
        $where = array('id_pemeriksaan' => $id_pemeriksaan);
        $data['pem'] = $this->M_pemeriksaan->data_id($where);
        $data['po'] = $this->M_pemeriksaan->select1($id_pemeriksaan);

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/pemeriksaan/v_edit', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai proses penyimpanan data yang sudah di masukkan dan diperbarui pada form edit Pemeriksaan
    public function update()
    {
        $id_pemeriksaan = $this->input->post('id_pemeriksaan');
        $id_pasien = $this->input->post('id_pasien');
        $tgl_periksa = $this->input->post('tgl_periksa');
        $keluhan = $this->input->post('keluhan');
        $diagnosa = $this->input->post('diagnosa');
        $terapi = $this->input->post('terapi');
        $lainnya = $this->input->post('lainnya');
        $biaya_periksa = $this->input->post('biaya_periksa');
        $pendata = $this->input->post('pendata');

        $data = array(
            'id_pasien' => $id_pasien,
            'tgl_periksa' => $tgl_periksa,
            'keluhan' => $keluhan,
            'diagnosa' => $diagnosa,
            'terapi' => $terapi,
            'lainnya' => $lainnya,
            'biaya_periksa' => $biaya_periksa,
            'diperbarui_oleh' => $pendata,
            'diperbarui_pada' => date('Y-m-d')
        );

        $where = array('id_pemeriksaan' => $id_pemeriksaan);
        $this->M_pemeriksaan->update($where, $data, 'pemeriksaan');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di perbarui</div>');
        redirect('admin/pemeriksaan');
    }

    // Method ini berfungsi sebagai proses penghapusan data Pemeriksaan yang terpilih
    public function delete($id_pemeriksaan)
    {
        $where = array('id_pemeriksaan' => $id_pemeriksaan);
        $this->M_pemeriksaan->delete($where, 'pemeriksaan');
        $this->session->set_flashdata('message', '<div class="alert alert-success"role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di hapus</div>');
        redirect('admin/pemeriksaan');
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman detail Pemeriksaan
    public function detail($id_pemeriksaan)
    {
        $data['title'] = 'Detail Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('id_pemeriksaan' => $id_pemeriksaan);
        $data['pem'] = $this->M_pemeriksaan->data_id($where);
        $data['po'] = $this->M_pemeriksaan->select1($id_pemeriksaan);

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/pemeriksaan/v_detail', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    public function print()
    {
        $data['title'] = 'Cetak Laporan Data Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();
        $data['pem'] = $this->M_pemeriksaan->select();


        if ($this->session->userdata('level') == 'Administrator') {
            $this->load->view('admin/pemeriksaan/v_print', $data);
        } else {
            $this->load->view('templates/main/header', $data);
            $this->load->view('templates/main/navbar', $data);
            $this->load->view('templates/main/sidebar', $data);
            $this->load->view('other/forbiden', $data);
            $this->load->view('templates/main/footer');
        }
    }
    public function printx($id_pemeriksaan)
    {
        $data['title'] = 'Laporan Pemeriksaan';
        $data['active'] = 'Pemeriksaan';
        // $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('id_pemeriksaan' => $id_pemeriksaan);
        $data['pem'] = $this->M_pemeriksaan->data_id($where);
        $data['po'] = $this->M_pemeriksaan->select1($id_pemeriksaan);

        $this->load->view('admin/pemeriksaan/v_printx', $data);
    }

    // Tabel Penebusan Obat
    // Method ini berfungsi sebagai proses penyimpanan data yang sudah di masukkan pada form tambah Pemeriksaan
    public function insertx()
    {
        $id_pemeriksaan = $this->input->post('id_pemeriksaan');
        $id_obat = $this->input->post('id_obat');
        $jumlah_keluar = $this->input->post('jumlah_keluar');
        $tgl_keluar = $this->input->post('tgl_keluar');

        $data = array(
            'id_pemeriksaan' => $id_pemeriksaan,
            'id_obat' => $id_obat,
            'jumlah_keluar' => $jumlah_keluar,
            'tgl_keluar' => $tgl_keluar,

        );

        $this->M_pemeriksaan->insert($data, 'penebusan_obat');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di tambahkan</div>');
        redirect('admin/pemeriksaan/edit/' . $id_pemeriksaan);
    }

    // Method ini berfungsi sebagai proses penghapusan data penebusan_obat yang terpilih
    public function deletex()
    {
        $id_po = $this->input->post('id_po');
        $id_pemeriksaan = $this->input->post('id_pemeriksaan');

        $where = array('id_po' => $id_po);
        $this->M_pemeriksaan->delete($where, 'penebusan_obat');
        $this->session->set_flashdata('message', '<div class="alert alert-success"role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di hapus</div>');
        redirect('admin/pemeriksaan/edit/' . $id_pemeriksaan);
    }
}
