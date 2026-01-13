<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Data_walikelas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_walikelas');
        $this->load->library('form_validation');
        if ($this->session->userdata('id_level') != "1") {
            $this->session->set_flashdata('message', '<div align="center">Silahkan Login Terlebih Dahulu !! </div>');
            redirect('login');
        }
    }

    public function index()
    {
        $data['judul'] = 'Data Walikelas | Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array(); //session as
        $data['datawalikelas'] = $this->Model_walikelas->tampil_data()->result(); //menampilkan semua data

        $data['guru'] = $this->db->get('tbl_guru')->result_array();
        $data['kelas'] = $this->db->get('tbl_kelas')->result_array();
        $data['periode'] = $this->db->get('tbl_periode')->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/data_walikelas/daftar', $data);
        $this->load->view('templates/footer');
    }

    public function tambah_walikelas()
    {
        $this->Model_walikelas->tambah_walikelas();
        $this->session->set_flashdata('flash', 'Data Walikelas Baru Berhasil ditambahkan !!');
        redirect('data_walikelas');
    }

    public function detail_walikelas($nip = null)
    {
        $data['judul'] = 'Detail Walikelas | Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array(); //session as
        $data['datawalikelas'] = $this->Model_walikelas->data_id($nip);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/data_walikelas/detail_walikelas', $data);
        $this->load->view('templates/footer');
    }

    public function edit_walikelas($id_walikelas = null)
    {
        $data['judul'] = 'Edit Walikelas | Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array(); //session as
        $data['datawalikelas'] = $this->Model_walikelas->data_id($id_walikelas);

        $data['guru'] = $this->db->get('tbl_guru')->result_array();
        $data['kelas'] = $this->db->get('tbl_kelas')->result_array();
        $data['periode'] = $this->db->get('tbl_periode')->result_array();

        //set rules validasi
        $this->form_validation->set_rules('id_guru', 'Guru', 'required', [
            'required' => 'Guru tidak boleh kosong.'
        ]);
        $this->form_validation->set_rules('id_kelas', 'Kelas', 'required', [
            'required' => 'Kelas tidak boleh kosong.'
        ]);
        $this->form_validation->set_rules('id_periode', 'Periode', 'required', [
            'required' => 'Periode tidak boleh kosong.'
        ]);

        //Jika form validasi salah
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/data_walikelas/edit_walikelas', $data);
            $this->load->view('templates/footer');

            //jika form validasi benar
        } else {
            $this->Model_walikelas->edit_walikelas();
            $this->session->set_flashdata('flash', 'Data Walikelas Berhasil diupdate !!');
            redirect('data_walikelas');
        }
    }

    public function hapus_walikelas($id)
    {
        $this->Model_walikelas->hapus_walikelas($id);
        $this->session->set_flashdata('flash', 'Data Guru Berhasil dihapus !!');
        redirect('data_walikelas');
    }
}
