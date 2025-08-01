<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pemeriksaan extends CI_Model
{
    // Method yang digunakan untuk query builder select all from table pemeriksaan
    public function select()
    {
        $this->db->select('*');
        $this->db->from('pemeriksaan');
        $this->db->join('pasien', 'pasien.id_pasien = pemeriksaan.id_pasien');
        $query = $this->db->get();
        return $query->result();
    }
    // Method yang digunakan untuk query builder select all from table pemeriksaan
    public function selectx($id_pasien)
    {
        $this->db->select('*');
        $this->db->from('pemeriksaan');
        $this->db->join('pasien', 'pasien.id_pasien = pemeriksaan.id_pasien');
        $this->db->where('pemeriksaan.id_pasien = ' . $id_pasien);
        $query = $this->db->get();
        return $query->result();
    }

    // Method yang digunakan untuk insert data ke tabel pemeriksaan
    public function insert($data, $table)
    {
        $this->db->insert($table, $data);
    }

    // Method ini digunakan untuk menghapus data menggunakan query builder
    public function delete($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }

    // Method yang digunakan untuk melihat khusus data yang dipilih menggunakan query builder
    public function data_id($where)
    {
        $this->db->select('*');
        $this->db->from('pemeriksaan');
        $this->db->join('pasien', 'pasien.id_pasien = pemeriksaan.id_pasien');
        $this->db->where($where);
        $query = $this->db->get();
        return $query->result();
    }

    // Method ini digunakan untuk memperbarui data menggunakan query builder
    public function update($where, $data, $table)
    {
        $this->db->where($where);
        $this->db->update($table, $data);
    }

    //Untuk melihat jumlah pemeriksaan
    public function count()
    {
        $query = $this->db->get('pemeriksaan');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
    // Penebusan Obat
    // Method yang digunakan untuk query builder select all from table penbebusan_obat
    public function select1($id_pemeriksaan)
    {
        $this->db->select('*');
        $this->db->from('penebusan_obat');
        $this->db->join('obat', 'obat.id_obat = penebusan_obat.id_obat');
        $this->db->join('pemeriksaan', 'pemeriksaan.id_pemeriksaan = pemeriksaan.id_pemeriksaan');
        $this->db->where('penebusan_obat.id_pemeriksaan = ' . $id_pemeriksaan);
        $query = $this->db->get();
        return $query->result();
    }
}
