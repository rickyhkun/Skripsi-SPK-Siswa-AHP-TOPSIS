<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Laporan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_laporan');
        $this->load->library(['form_validation']);
        $this->load->library('session');
        if ($this->session->userdata('id_level') != "1") {
            $this->session->set_flashdata('message', '<div align="center">Silahkan Login Terlebih Dahulu !! </div>');
            redirect('login');
        }
    }

    public function index()
    {
        $data['judul'] = 'Laporan | Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array(); //session as
        $data['periode'] = $this->Model_laporan->data_periode()->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/laporan/list', $data);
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
        $this->load->view('admin/laporan/detail_ranking', $data);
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
        $this->load->view('admin/laporan/print', $data);
    }
}
