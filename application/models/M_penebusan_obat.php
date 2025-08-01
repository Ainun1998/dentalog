<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_penebusan_obat extends CI_Model
{
    // Method yang digunakan untuk query builder select all from table penebusan_obat
    public function select()
    {
        $this->db->select('*');
        $this->db->from('penebusan_obat');
        $this->db->join('obat', 'obat.id_obat = penebusan_obat.id_obat');
        $this->db->join('pemeriksaan', 'pemeriksaan.id_pemeriksaan = penebusan_obat.id_pemeriksaan');
        $this->db->join('pasien', 'pasien.id_pasien = pemeriksaan.id_pasien');
        $query = $this->db->get();
        return $query->result();
    }

    // Method yang digunakan untuk insert data ke tabel penebusan_obat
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
        $this->db->from('penebusan_obat');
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

    // Method untuk mengetahui data penebusan_obat digunakan atau tidak
    public function restrict($id)
    {
        $this->db->where('id_penebusan_obat = ', $id);
        $query = $this->db->get('pemeriksaan');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }

    //Untuk melihat jumlah penebusan_obat
    public function count()
    {
        $query = $this->db->get('penebusan_obat');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
