<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_laporan extends CI_Model
{
    public function data_periode()
    {
        $this->db->select('*');
        $this->db->from('tbl_periode');
        $this->db->order_by('tbl_periode.tahun_akademik', 'asc');
        $this->db->order_by('tbl_periode.semester', 'asc');
        return $this->db->get();
    }

    public function alternatif($id_periode, $id_kelas)
    {
        $this->db->select('*');
        $this->db->from('tbl_alternatif');
        $this->db->join('tbl_periode', 'tbl_alternatif.id_periode = tbl_periode.id_periode');
        $this->db->join('tbl_siswa', 'tbl_alternatif.id_siswa = tbl_siswa.id_siswa');
        $this->db->join('tbl_kelas', 'tbl_siswa.id_kelas = tbl_kelas.id_kelas');
        $this->db->join('tbl_guru', 'tbl_alternatif.id_walikelas = tbl_guru.nip');
        $this->db->where('tbl_alternatif.id_periode', $id_periode);
        if ($id_kelas > 0) {
            $this->db->where('tbl_siswa.id_kelas', $id_kelas);
        }
        $this->db->where('tbl_alternatif.status_isi_nilai', 1);
        $this->db->order_by('tbl_alternatif.nilai_preferensi', 'desc');
        return $this->db->get();
    }
}
