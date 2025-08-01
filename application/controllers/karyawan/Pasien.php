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
        if ($this->session->userdata('level') == 'Karyawan') {
            $this->load->view('karyawan/pasien/v_data', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }



    // Method ini berfungsi sebagai tempat menampilkan halaman tambah Pasien
    public function add()
    {
        $data['title'] = 'Tambah Pasien';
        $data['active'] = 'Pasien';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Karyawan') {
            $this->load->view('karyawan/pasien/v_add', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai proses penyimpanan data yang sudah di masukkan pada form tambah Pasien
    public function insert()
    {
        $no_register = $this->input->post('no_register');
        $nik = $this->input->post('nik');
        $nama = $this->input->post('nama');
        $alamat = $this->input->post('alamat');
        $nik = $this->input->post('nik');
        $tempat_lahir = $this->input->post('tempat_lahir');
        $tgl_lahir = $this->input->post('tgl_lahir');
        $kontak = $this->input->post('kontak');
        $catatan = $this->input->post('catatan');
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp, 'assets/images/foto/' . $foto);

        $data = array(
            'id_pasien' => '6303' . date('YmdHis'),
            'no_register' => $no_register,
            'nik' => $nik,
            'nama' => $nama,
            'alamat' => $alamat,
            'foto' => $foto,
            'nik' => $nik,
            'tempat_lahir' => $tempat_lahir,
            'tgl_lahir' => $tgl_lahir,
            'kontak' => $kontak,
            'catatan' => $catatan,
        );

        $this->M_pasien->insert($data, 'pasien');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di tambahkan</div>');
        redirect('karyawan/pasien');
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman edit Pasien
    public function edit($id_pasien)
    {
        $data['title'] = 'Edit Pasien';
        $data['active'] = 'Pasien';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('id_pasien' => $id_pasien);
        $data['pas'] = $this->M_pasien->data_id($where);

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Karyawan') {
            $this->load->view('karyawan/pasien/v_edit', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai proses penyimpanan data yang sudah di masukkan dan diperbarui pada form edit Pasien
    public function update()
    {
        $id_pasien = $this->input->post('id_pasien');
        $no_register = $this->input->post('no_register');
        $nik = $this->input->post('nik');
        $nama = $this->input->post('nama');
        $alamat = $this->input->post('alamat');
        $nik = $this->input->post('nik');
        $tempat_lahir = $this->input->post('tempat_lahir');
        $tgl_lahir = $this->input->post('tgl_lahir');
        $kontak = $this->input->post('kontak');
        $catatan = $this->input->post('catatan');
        $foto_x = $_FILES['foto']['name'];
        if ($foto_x == '') {
            $foto = $this->input->post('fotox');
        } else {
            $foto = $_FILES['foto']['name'];
            $tmp = $_FILES['foto']['tmp_name'];
            move_uploaded_file($tmp, 'assets/images/foto/' . $foto);
        }

        $data = array(
            'no_register' => $no_register,
            'nik' => $nik,
            'nama' => $nama,
            'alamat' => $alamat,
            'foto' => $foto,
            'nik' => $nik,
            'tempat_lahir' => $tempat_lahir,
            'tgl_lahir' => $tgl_lahir,
            'kontak' => $kontak,
            'catatan' => $catatan,
        );

        $where = array('id_pasien' => $id_pasien);
        $this->M_pasien->update($where, $data, 'pasien');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di perbarui</div>');
        redirect('karyawan/pasien');
    }

    // Method ini berfungsi sebagai proses penghapusan data Pasien yang terpilih
    public function delete($id_pasien)
    {
        $where = array('id_pasien' => $id_pasien);
        $id = $id_pasien;
        if ($this->M_pasien->restrict($id) != 0) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger"role="alert"><i class="fas fa-times"></i><i class="fas fa-times"></i> Data Pasien yang dipilih sedang digunakan di salah satu data pemeriksaan. Hapus terlebih dahulu data pemeriksaan tersebut atau ganti pasien nya!!!</div>');
        } else {
            $this->M_pasien->delete($where, 'pasien');
            $this->session->set_flashdata('message', '<div class="alert alert-success"role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di hapus</div>');
        }
        redirect('karyawan/pasien');
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman detail Pasien
    public function detail($id_pasien)
    {
        $data['title'] = 'Detail Pasien';
        $data['active'] = 'Pasien';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('id_pasien' => $id_pasien);
        $data['pas'] = $this->M_pasien->data_id($where);

        $data['pem'] = $this->M_pemeriksaan->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Karyawan') {
            $this->load->view('karyawan/pasien/v_detail', $data);
        } else {
            $this->load->view('other/forbiden');
        }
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

        $this->load->view('karyawan/pasien/v_print', $data);
    }


    public function printx()
    {
        $data['title'] = 'Cetak Laporan Data Pasien';
        $data['active'] = 'Pasien';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();
        $data['pas'] = $this->M_pasien->select();


        if ($this->session->userdata('level') == 'Karyawan') {
            $this->load->view('karyawan/pasien/v_printx', $data);
        } else {
            $this->load->view('templates/main/header', $data);
            $this->load->view('templates/main/navbar', $data);
            $this->load->view('templates/main/sidebar', $data);
            $this->load->view('other/forbiden', $data);
            $this->load->view('templates/main/footer');
        }
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman detail Pasien
    public function printy($id_pasien)
    {
        $data['title'] = 'Detail Pasien';
        $data['active'] = 'Pasien';
        // $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        // $where = array('id_pasien' => $id_pasien);
        // $data['pas'] = $this->M_pasien->data_id($where);
        $data['pem'] = $this->M_pemeriksaan->selectx($id_pasien);

        $this->load->view('karyawan/pasien/v_printy', $data);
    }
}
