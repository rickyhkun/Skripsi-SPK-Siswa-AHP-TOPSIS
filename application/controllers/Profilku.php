<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profilku extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Model_profilku');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['judul'] = 'Profilku | Aplikasi Siswa Bermasalah';

		$this->db->join('tbl_level', 'tbl_user.id_level = tbl_level.id_level');
		$data['session'] = $this->db->get_where('tbl_user', ['username' =>
		$this->session->userdata('username')])->row_array(); //session as

		$data['datauser'] = $this->Model_profilku->tampil_data($this->session->userdata('id_user'));

		$this->load->view('templates/header', $data);
		$this->load->view('templates/topbar', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('admin/profilku/profil', $data);
		$this->load->view('templates/footer');
	}

	public function edit_profil($id = null)
	{
		$data['judul'] = 'Edit Profil | Aplikasi Siswa Bermasalah';
		$data['session'] = $this->db->get_where('tbl_user', ['username' =>
		$this->session->userdata('username')])->row_array(); //session as
		$data['level'] = $this->db->get('tbl_level')->result_array();

		$data['datauser'] = $this->db->get_where('tbl_user', ['id_user' => $id])->row();

		//set rules validasi
		$this->form_validation->set_rules('nama_user', 'Nama_user', 'required', [
			'required' => 'Nama tidak boleh kosong.'
		]);
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email', [
			'required' => 'Email tidak boleh kosong.'
		]);

		//Jika form validasi salah

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/topbar', $data);
			$this->load->view('templates/sidebar', $data);
			$this->load->view('admin/profilku/edit_profil', $data);
			$this->load->view('templates/footer');

			//jika form validasi benar
		} else {
			$id_user = $this->input->post('id');
			$this->Model_profilku->edit_profil();
			redirect('profilku');
		}
	}

	public function change_password()
	{
		$data['judul'] = 'Change Password | Aplikasi Siswa Bermasalah';
		$data['session'] = $this->db->get_where('tbl_user', ['username' =>
		$this->session->userdata('username')])->row_array();
		$data['datauser'] = $this->Model_profilku->tampil_data($this->session->userdata('id_user'));

		//set rules validasi
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[5]|matches[passconfirm]', [
			'matches' => 'Password tidak sama!',
			'min_length' => 'Password minimal 5 karakter!',
			'required' => 'Password tidak boleh kosong.'
		]);
		$this->form_validation->set_rules('passconfirm', 'Password', 'required|matches[password]', [
			'required' => 'Password tidak boleh kosong.'
		]);

		//Jika form validasi salah
		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/topbar', $data);
			$this->load->view('templates/sidebar', $data);
			$this->load->view('admin/profilku/change_password', $data);
			$this->load->view('templates/footer');

			//jika form validasi benar
		} else {
			$change_pw = $this->input->post('id');
			$this->Model_profilku->change_password($change_pw);
			$this->session->set_flashdata('message', '
        	<div class="alert alert-warning"> 
            	<i class="fas fa-lock"></i> Password telah Diubah !!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"> 
                	<span aria-hidden="true">&times;</span> 
                </button>
            </div>');
			redirect('profilku');
		}
	}
}
