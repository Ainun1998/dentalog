<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_restock_obat extends CI_Model
{
    // Method yang digunakan untuk query builder select all from table obat
    public function select()
    {
        $this->db->select('*');
        $this->db->from('restock_obat');
        $this->db->join('obat', 'obat.id_obat = restock_obat.id_obat');
        $query = $this->db->get();
        return $query->result();
    }

    // Method yang digunakan untuk insert data ke tabel obat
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
        $this->db->from('restock_obat');
        $this->db->join('obat', 'obat.id_obat = restock_obat.id_obat');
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

    // Method yang digunakan untuk melihat khusus data yang dipilih menggunakan query builder
    public function select_date($tgl_awal, $tgl_akhir)
    {
        $this->db->select('*');
        $this->db->from('restock_obat');
        $this->db->join('obat', 'obat.id_obat = restock_obat.id_obat');
        $this->db->where('tgl_masuk >= ', $tgl_awal);
        $this->db->where('tgl_masuk <= ', $tgl_akhir);
        $this->db->order_by('tgl_masuk', 'ASCENDING');
        $query = $this->db->get();
        return $query->result();
    }

    // Total semua obat masuk
    public function count()
    {
        $this->db->where('status_bm = ', 'Konfirmasi');
        $query = $this->db->get('restock_obat');
        if (
            $query->num_rows() > 0
        ) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
