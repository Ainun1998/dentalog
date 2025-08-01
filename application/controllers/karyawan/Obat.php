<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Obat extends CI_Controller
{
    // Method yang berfungsi sebagai penyimpanan variabel global
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_obat');
        $this->load->model('M_pemeriksaan');
    }

    // Method yang berfungsi sebagai function default pada class Obat
    // Bagian ini juga sebagai halaman default pada class Obat
    public function index()
    {
        $data['title'] = 'Obat';
        $data['active'] = 'Obat';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $data['ob'] = $this->M_obat->select();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Karyawan') {
            $this->load->view('karyawan/obat/v_data', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }



    // Method ini berfungsi sebagai tempat menampilkan halaman tambah Obat
    public function add()
    {
        $data['title'] = 'Tambah Obat';
        $data['active'] = 'Obat';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Karyawan') {
            $this->load->view('karyawan/obat/v_add', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai proses penyimpanan data yang sudah di masukkan pada form tambah Pasien
    public function insert()
    {
        $nama_obat = $this->input->post('nama_obat');
        $jenis = $this->input->post('jenis');
        $dosis = $this->input->post('dosis');
        $satuan = $this->input->post('satuan');
        $penyedia = $this->input->post('penyedia');
        $efek_samping = $this->input->post('efek_samping');
        $harga = $this->input->post('harga');
        $stok = $this->input->post('stok');
        $aturan_pakai = $this->input->post('aturan_pakai');
        $keterangan = $this->input->post('keterangan');
        $foto_obat = $_FILES['foto_obat']['name'];
        $tmp = $_FILES['foto_obat']['tmp_name'];
        move_uploaded_file($tmp, 'assets/images/foto_obat/' . $foto_obat);

        $data = array(
            'nama_obat' => $nama_obat,
            'jenis' => $jenis,
            'dosis' => $dosis,
            'satuan' => $satuan,
            'penyedia' => $penyedia,
            'efek_samping' => $efek_samping,
            'harga' => $harga,
            'stok' => $stok,
            'aturan_pakai' => $aturan_pakai,
            'keterangan' => $keterangan,
            'foto_obat' => $foto_obat,
        );

        $this->M_obat->insert($data, 'obat');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di tambahkan</div>');
        redirect('karyawan/obat');
    }

    // Method ini berfungsi sebagai tempat menampilkan halaman edit Obat
    public function edit($id_obat)
    {
        $data['title'] = 'Edit Obat';
        $data['active'] = 'Obat';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();

        $where = array('id_obat' => $id_obat);
        $data['ob'] = $this->M_obat->data_id($where);

        $this->load->view('templates/main/header', $data);
        $this->load->view('templates/main/navbar', $data);
        $this->load->view('templates/main/sidebar', $data);
        if ($this->session->userdata('level') == 'Karyawan') {
            $this->load->view('karyawan/obat/v_edit', $data);
        } else {
            $this->load->view('other/forbiden');
        }
        $this->load->view('templates/main/footer');
    }

    // Method ini berfungsi sebagai proses penyimpanan data yang sudah di masukkan dan diperbarui pada form edit Pasien
    public function update()
    {
        $id_obat = $this->input->post('id_obat');
        $nama_obat = $this->input->post('nama_obat');
        $jenis = $this->input->post('jenis');
        $dosis = $this->input->post('dosis');
        $satuan = $this->input->post('satuan');
        $penyedia = $this->input->post('penyedia');
        $efek_samping = $this->input->post('efek_samping');
        $harga = $this->input->post('harga');
        $stok = $this->input->post('stok');
        $aturan_pakai = $this->input->post('aturan_pakai');
        $keterangan = $this->input->post('keterangan');
        $foto_obat_x = $_FILES['foto_obat']['name'];
        if ($foto_obat_x == '') {
            $foto_obat = $this->input->post('foto_obatx');
        } else {
            $foto_obat = $_FILES['foto_obat']['name'];
            $tmp = $_FILES['foto_obat']['tmp_name'];
            move_uploaded_file($tmp, 'assets/images/foto_obat/' . $foto_obat);
        }

        $data = array(
            'nama_obat' => $nama_obat,
            'jenis' => $jenis,
            'dosis' => $dosis,
            'satuan' => $satuan,
            'penyedia' => $penyedia,
            'efek_samping' => $efek_samping,
            'stok' => $stok,
            'harga' => $harga,
            'aturan_pakai' => $aturan_pakai,
            'keterangan' => $keterangan,
            'foto_obat' => $foto_obat,
        );

        $where = array('id_obat' => $id_obat);
        $this->M_obat->update($where, $data, 'obat');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di perbarui</div>');
        redirect('karyawan/obat');
    }

    // Method ini berfungsi sebagai proses penghapusan data Pasien yang terpilih
    public function delete($id_obat)
    {
        $where = array('id_obat' => $id_obat);
        $id = $id_obat;
        if ($this->M_obat->restrict($id) != 0) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger"role="alert"><i class="fas fa-times"></i><i class="fas fa-times"></i> Data Obat yang dipilih sedang digunakan di salah satu data pemeriksaan. Hapus terlebih dahulu data pemeriksaan/obat tersebut atau ganti obat nya!!!</div>');
        } else {
            $this->M_obat->delete($where, 'obat');
            $this->session->set_flashdata('message', '<div class="alert alert-success"role="alert"><i class="fas fa-check"></i><i class="fas fa-check"></i> Berhasil di hapus</div>');
        }
        redirect('karyawan/obat');
    }


    public function printx()
    {
        $data['title'] = 'Cetak Laporan Data Obat';
        $data['active'] = 'Obat';
        $data['akun'] = $this->db->get_where('akun', ['email' => $this->session->userdata('email')])->row_array();
        $data['ob'] = $this->M_obat->select();


        if ($this->session->userdata('level') == 'Karyawan') {
            $this->load->view('karyawan/obat/v_printx', $data);
        } else {
            $this->load->view('templates/main/header', $data);
            $this->load->view('templates/main/navbar', $data);
            $this->load->view('templates/main/sidebar', $data);
            $this->load->view('other/forbiden', $data);
            $this->load->view('templates/main/footer');
        }
    }
}
