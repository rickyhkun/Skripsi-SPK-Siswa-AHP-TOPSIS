<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Guru_bk extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_sekolah');
        $this->load->model('Model_laporan');
        $this->load->library('session');
        if ($this->session->userdata('id_level') != "3") {
            $this->session->set_flashdata('message', '<div align="center">Silahkan Login Terlebih Dahulu !! </div>');
            redirect('login');
        }
    }

    public function index()
    {
        $data['judul'] = 'Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array();
        $data['sekolah'] = $this->Model_sekolah->tampil_data()->row_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('guru_bk/dashboard', $data);
        $this->load->view('templates/footer');
    }

    public function ranking()
    {

        $this->db->select('*');
        $this->db->join('tbl_prioritas', 'tbl_prioritas.id_prioritas = tbl_kriteria.id_prioritas');
        $this->db->where('tbl_kriteria.id_kriteria', 1);
        $this->db->from('tbl_kriteria');
        $c1 = $this->db->get();

        $this->db->select('*');
        $this->db->join('tbl_prioritas', 'tbl_prioritas.id_prioritas = tbl_kriteria.id_prioritas');
        $this->db->where('tbl_kriteria.id_kriteria', 2);
        $this->db->from('tbl_kriteria');
        $c2 = $this->db->get();

        $this->db->select('*');
        $this->db->join('tbl_prioritas', 'tbl_prioritas.id_prioritas = tbl_kriteria.id_prioritas');
        $this->db->where('tbl_kriteria.id_kriteria', 3);
        $this->db->from('tbl_kriteria');
        $c3 = $this->db->get();

        $this->db->select('*');
        $this->db->join('tbl_prioritas', 'tbl_prioritas.id_prioritas = tbl_kriteria.id_prioritas');
        $this->db->where('tbl_kriteria.id_kriteria', 4);
        $this->db->from('tbl_kriteria');
        $c4 = $this->db->get();

        $query = $this->db->query("SELECT * FROM tbl_nilai_kriteria INNER JOIN tbl_alternatif ON tbl_alternatif.id_alternatif = tbl_nilai_kriteria.id_alternatif INNER JOIN tbl_siswa ON tbl_siswa.id_siswa = tbl_alternatif.id_siswa INNER JOIN tbl_periode ON tbl_periode.id_periode = tbl_alternatif.id_periode WHERE tbl_periode.status=1");

        $data = array(
            "c1" => $c1->row(),
            "c2" => $c2->row(),
            "c3" => $c3->row(),
            "c4" => $c4->row(),
            "alternatif" => $query->result(),
            "periodeAktif" => $this->db->get_where('tbl_periode', ['status' => 1])->row(),
            "judul" => 'Perankingan | Aplikasi Siswa Bermasalah',
            "session" => $this->db->get_where('tbl_user', ['username' =>
            $this->session->userdata('username')])->row_array()
        );

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('guru_bk/ranking', $data);
        $this->load->view('templates/footer');
    }

    public function laporan()
    {
        $data['judul'] = 'Laporan | Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array(); //session as
        $data['periode'] = $this->Model_laporan->data_periode()->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('guru_bk/laporan/list', $data);
        $this->load->view('templates/footer');
    }

    public function detail_ranking($id_periode = null)
    {
        $id_kelas = $this->input->post('id_kelas') ?? 0;
        $data = array(
            "kelas" => $this->db->order_by('kelas')->get('tbl_kelas')->result(),
            "periode" => $this->db->get('tbl_periode')->result(),
            "id_periode" => $id_periode,
            "id_kelas" => $id_kelas,
            "alternatif" => $this->Model_laporan->alternatif($id_periode, $id_kelas)->result(),
            "judul" => 'Detail Ranking | Aplikasi Siswa Bermasalah',
            "session" => $this->db->get_where('tbl_user', ['username' =>
            $this->session->userdata('username')])->row_array(),
        );

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('guru_bk/laporan/detail_ranking', $data);
        $this->load->view('templates/footer');
    }

    public function print($id_periode = null, $id_kelas)
    {
        $data['judul'] = 'Laporan | Aplikasi Siswa Bermasalah';
        $data['id_periode'] = $id_periode;
        $data['id_kelas'] = $id_kelas;
        $data['alternatif'] = $this->Model_laporan->alternatif($id_periode, $id_kelas)->result();
        $data['sekolah'] = $this->db->get('tbl_sekolah')->result_array();
        $data['periode'] = $this->db->get_where('tbl_periode', array('id_periode' => $id_periode))->row();

        $this->load->view('templates/header', $data);
        $this->load->view('guru_bk/laporan/print', $data);
    }
}
