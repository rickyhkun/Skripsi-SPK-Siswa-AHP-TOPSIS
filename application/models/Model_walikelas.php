<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_walikelas extends CI_Model
{
    public function tampil_data()
    {
        $this->db->select('*');
        $this->db->from('tbl_walikelas');
        $this->db->join('tbl_kelas', 'tbl_walikelas.id_kelas = tbl_kelas.id_kelas');
        $this->db->join('tbl_guru', 'tbl_walikelas.id_guru = tbl_guru.id_guru');
        $this->db->join('tbl_periode', 'tbl_walikelas.id_periode = tbl_periode.id_periode');
        $this->db->join('tbl_user', 'tbl_guru.nip = tbl_user.username');
        $this->db->order_by('tbl_guru.nama_guru', 'asc');
        return $this->db->get();
    }

    public function data_id($id)
    {
        $this->db->select('*');
        $this->db->from('tbl_walikelas');
        $this->db->join('tbl_kelas', 'tbl_walikelas.id_kelas = tbl_kelas.id_kelas');
        $this->db->join('tbl_guru', 'tbl_walikelas.id_guru = tbl_guru.id_guru');
        $this->db->join('tbl_periode', 'tbl_walikelas.id_periode = tbl_periode.id_periode');
        $this->db->join('tbl_user', 'tbl_guru.nip = tbl_user.username');
        $this->db->where(['id_walikelas' => $id]);
        return $this->db->get('')->row();
    }

    public function tambah_walikelas()
    {
        $data = [
            "id_kelas" => $this->input->post('id_kelas', true),
            "id_guru" => $this->input->post('id_guru', true),
            "id_periode" => $this->input->post('id_periode', true),
        ];
        $this->db->insert('tbl_walikelas', $data);
    }

    public function edit_walikelas()
    {
        $id_walikelas = $this->input->post('id');

        $data = [
            "id_kelas" => $this->input->post('id_kelas', true),
            "id_guru" => $this->input->post('id_guru', true),
            "id_periode" => $this->input->post('id_periode', true),
        ];
        $this->db->where(['id_walikelas' => $id_walikelas]);
        $this->db->update('tbl_walikelas', $data);
    }

    public function hapus_walikelas($id)
    {
        $this->db->where('id_walikelas', $id);
        $this->db->delete('tbl_walikelas');
    }
}
