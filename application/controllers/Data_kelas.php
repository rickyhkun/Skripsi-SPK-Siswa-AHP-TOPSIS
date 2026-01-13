<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Data_kelas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_kelas');
        $this->load->library('form_validation');
        if ($this->session->userdata('id_level') != "1") {
            $this->session->set_flashdata('message', '<div align="center">Silahkan Login Terlebih Dahulu !! </div>');
            redirect('login');
        }
    }

    public function index()
    {
        $data['judul'] = 'Data Kelas | Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array(); //session as
        $data['datakelas'] = $this->Model_kelas->tampil_kelas()->result(); //menampilkan semua data

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/data_kelas/daftar', $data);
        $this->load->view('templates/footer');
    }

    public function tambah_kelas()
    {
        $data['judul'] = 'Tambah Kelas | Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array(); //session as

        //set rules validasi
        $this->form_validation->set_rules('kelas', 'Kelas', 'required', [
            'required' => 'Nama Kelas tidak boleh kosong.'
        ]);

        //Jika form validasi salah 
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/data_kelas/tambah_kelas', $data);
            $this->load->view('templates/footer');

            //jika form validasi benar
        } else {
            $this->Model_kelas->tambah_kelas();
            $this->session->set_flashdata('flash', 'Data Kelas Baru Berhasil ditambahkan !!');
            redirect('data_kelas');
        }
    }

    public function edit_kelas($id_kelas = null)
    {
        $data['judul'] = 'Edit Kelas | Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array(); //session as
        $data['datakelas'] = $this->Model_kelas->data_id($id_kelas);

        //set rules validasi
        $this->form_validation->set_rules('kelas', 'Kelas', 'required', [
            'required' => 'Nama Kelas tidak boleh kosong.'
        ]);

        //Jika form validasi salah
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/data_kelas/edit_kelas', $data);
            $this->load->view('templates/footer');

            //jika form validasi benar
        } else {
            $this->Model_kelas->edit_kelas();
            $this->session->set_flashdata('flash', 'Data Kelas Berhasil diupdate !!');
            redirect('data_kelas');
        }
    }

    public function hapus_kelas($id_kelas)
    {
        $this->Model_kelas->hapus_kelas($id_kelas);

        $this->session->set_flashdata('flash', 'Data Kelas Berhasil dihapus !!');
        redirect('data_kelas');
    }
}
