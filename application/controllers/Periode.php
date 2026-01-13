<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Periode extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_periode');
        $this->load->model('Model_siswa');
        $this->load->library('form_validation');
        if ($this->session->userdata('id_level') != "1") {
            $this->session->set_flashdata('swal', 'Silakan Login terlebih dahulu !!');
            redirect('login');
        }
    }

    public function index()
    {
        $data['judul'] = 'Periode | Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array(); //session as
        $data['periode'] = $this->Model_periode->tampil_data()->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/periode/daftar', $data);
        $this->load->view('templates/footer');
    }

    public function tambah_periode()
    {
        $data['judul'] = 'Tambah Periode | Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array(); //session as

        //set rules validasi
        $this->form_validation->set_rules('tahun_akademik', 'Tahun_akademik', 'required', [
            'required' => 'Tahun Akademik tidak boleh kosong.'
        ]);
        $this->form_validation->set_rules('semester', 'Semester', 'required', [
            'required' => 'Semester tidak boleh kosong.'
        ]);

        //Jika form validasi salah
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/periode/tambah_periode', $data);
            $this->load->view('templates/footer');

            //jika form validasi benar
        } else {
            $this->Model_periode->tambah_periode();
            $this->session->set_flashdata('flash', 'Data Periode Baru Berhasil ditambahkan !!');
            redirect('periode');
        }
    }

    public function edit_periode($id = null)
    {
        $data['judul'] = 'Edit Periode | Aplikasi Siswa Bermasalah';
        $data['session'] = $this->db->get_where('tbl_user', ['username' =>
        $this->session->userdata('username')])->row_array(); //session as

        $data['periode'] = $this->Model_periode->data_id($id);

        //set rules validasi
        $this->form_validation->set_rules('tahun_akademik', 'Tahun_akademik', 'required', [
            'required' => 'Tahun Periode tidak boleh kosong.'
        ]);
        $this->form_validation->set_rules('semester', 'Semester', 'required', [
            'required' => 'Semester tidak boleh kosong.'
        ]);

        //Jika form validasi salah
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/periode/edit_periode', $data);
            $this->load->view('templates/footer');

            //jika form validasi benar
        } else {
            $this->Model_periode->edit_periode();
            $this->session->set_flashdata('flash', 'Data Periode Berhasil diupdate !!');
            redirect('periode');
        }
    }

    public function hapus_periode($id)
    {
        $this->Model_periode->hapus_periode($id);
        // $this->Model_periode->hapus_alternatif($id);
        $this->session->set_flashdata('flash', 'Data Periode Berhasil dihapus !!');
        redirect('periode');
    }

    public function aktif_status_periode($id = null)
    {
        $this->Model_periode->aktif_status($id);
        echo '<script>window.history.back();</script>';
    }

    public function nonaktif_status_periode($id = null)
    {
        $this->Model_periode->nonaktif_status($id);
        echo '<script>window.history.back();</script>';
    }

    // ======================DATA ALTERNATIF======================

    public function daftar_alternatif($id_periode = null)
    {
        $query = $this->db->query("SELECT * FROM tbl_walikelas INNER JOIN tbl_kelas ON tbl_kelas.id_kelas=tbl_walikelas.id_kelas
        INNER JOIN tbl_guru ON tbl_guru.id_guru = tbl_walikelas.id_guru
        INNER JOIN tbl_siswa ON tbl_siswa.id_kelas = tbl_walikelas.id_walikelas
        INNER JOIN tbl_periode ON tbl_periode.id_periode = tbl_walikelas.id_periode
        ORDER BY tbl_siswa.id_kelas ASC");
        $data = array(
            "periode" => $this->db->get('tbl_periode')->result(),
            "id_periode" => $id_periode,
            "alt" => $query->result(),
            "alternatif" => $this->Model_periode->alternatif($id_periode)->result(),
            "judul" => 'Daftar Alternatif | Aplikasi Siswa Bermasalah',
            "session" => $this->db->get_where('tbl_user', ['username' =>
            $this->session->userdata('username')])->row_array(),
        );

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/periode/daftar_alternatif', $data);
        $this->load->view('templates/footer');
    }

    public function tambah_alternatif()
    {
        $check = $this->input->post('pilihanku');
        $walikelas = $this->db->query("SELECT id_walikelas FROM tbl_walikelas INNER JOIN tbl_kelas ON tbl_kelas.id_kelas = tbl_walikelas.id_kelas
        INNER JOIN tbl_siswa ON tbl_siswa.id_kelas = tbl_walikelas.id_walikelas WHERE tbl_siswa.id_siswa LIMIT 1 ");
        for ($i = 0; $i < sizeof($check); $i++) {
            $data = array(
                'id_periode' => $_POST['id_periode'],
                'id_siswa' => $check[$i],
                'id_walikelas' => $walikelas,
                'status_isi_nilai' => 2
            );
            $this->db->insert('tbl_alternatif', $data);
        }

        $this->session->set_flashdata('sukses', "Alternatif berhasil ditambahkan!");
        redirect('periode/daftar_alternatif');
    }

    public function hapus_alternatif($id_periode, $id_alternatif)
    {
        $this->Model_periode->hapus_alternatif($id_periode, $id_alternatif);
        $this->Model_periode->hapus_alternatif_nilai($id_alternatif);
        $this->session->set_flashdata('flash', 'Data Alternatif Berhasil dihapus !!');
        redirect('periode/daftar_alternatif/' . $id_periode);
    }
}
