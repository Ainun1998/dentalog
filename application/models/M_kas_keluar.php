<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_kas_keluar extends CI_Model
{
    // Method yang digunakan untuk query builder select all from table kas_keluar
    public function select()
    {
        $this->db->select('*');
        $this->db->from('kas_keluar');
        $query = $this->db->get();
        return $query->result();
    }

    // Method yang digunakan untuk insert data ke tabel kas_keluar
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
        $this->db->from('kas_keluar');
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

    // Method untuk mengetahui data kas_keluar digunakan atau tidak
    public function restrict($id)
    {
        $this->db->where('id_kas_keluar = ', $id);
        $query = $this->db->get('penebusan_kas_keluar');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }

    //Untuk melihat jumlah kas_keluar
    public function count()
    {
        $query = $this->db->get('kas_keluar');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
