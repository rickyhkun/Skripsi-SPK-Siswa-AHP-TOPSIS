<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_kelas extends CI_Model
{
    public function tampil_kelas()
    {
        $this->db->select('*');
        $this->db->from('tbl_kelas');
        $this->db->order_by('tbl_kelas.kelas', 'asc');
        return $this->db->get();
    }

    public function data_id($id)
    {
        $this->db->select('*');
        $this->db->from('tbl_kelas');
        $this->db->where(['id_kelas' => $id]);
        return $this->db->get('')->row();
    }

    public function tambah_kelas()
    {
        $data = [
            "kelas" => $this->input->post('kelas', true),
        ];
        $this->db->insert('tbl_kelas', $data);
    }

    public function edit_kelas()
    {
        $id_kelas = $this->input->post('id');

        $data = [
            "kelas" => $this->input->post('kelas', true),
        ];
        $this->db->where(['id_kelas' => $id_kelas]);
        $this->db->update('tbl_kelas', $data);
    }

    public function hapus_kelas($id_kelas)
    {
        $this->db->where('id_kelas', $id_kelas);
        $this->db->delete('tbl_kelas');
    }
}
