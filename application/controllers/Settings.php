<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(array('company_admin'));
		$this->load->model('Company_settings_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$this->form_validation->set_rules('timezone_code', 'Zona waktu', 'required|in_list[WIB,WITA,WIT]');

		$error = '';
		$success = '';
		$is_post = $this->input->method(TRUE) === 'POST';
		$post_shape_valid = $this->post_fields_are_strings(array('timezone_code'));
		if ($is_post && ! $post_shape_valid)
		{
			$error = 'Data pengaturan tidak valid.';
		}
		elseif ($is_post && $this->form_validation->run() === TRUE)
		{
			$updated = $this->Company_settings_model->update_timezone(
				$this->input->post('timezone_code', TRUE),
				(int) $this->session->userdata('user_id')
			);

			if ($updated)
			{
				$success = 'Pengaturan zona waktu berhasil diperbarui.';
			}
			else
			{
				$error = 'Pengaturan tidak dapat disimpan. Silakan coba lagi.';
			}
		}

		$this->load->view('settings/index', array(
			'profile' => $this->Company_settings_model->profile(),
			'timezone_code' => $this->Company_settings_model->timezone_code(),
			'timezones' => $this->Company_settings_model->timezone_options(),
			'error' => $error,
			'success' => $success ?: ($this->session->flashdata('success') ?: ''),
		));
	}

	public function profile()
	{
		if ($this->input->method(TRUE) !== 'POST')
		{
			show_404();
		}

		$this->form_validation->set_rules('name', 'Nama perusahaan', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('address', 'Alamat', 'trim|max_length[2000]');
		$this->form_validation->set_rules('phone', 'Telepon', 'trim|max_length[50]');
		$this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[190]');
		$error = '';
		$logo = NULL;
		if ( ! $this->post_fields_are_strings(array('name', 'address', 'phone', 'email')))
		{
			$error = 'Data profil perusahaan tidak valid.';
		}
		elseif ($this->form_validation->run() === TRUE)
		{
			$file = isset($_FILES['logo']) ? $_FILES['logo'] : NULL;
			if ( ! is_array($file) || ! isset($file['error']) || ! is_int($file['error']))
			{
				$error = 'Data unggahan logo tidak valid.';
			}
			elseif ($file['error'] !== UPLOAD_ERR_NO_FILE)
			{
				if ($file['error'] !== UPLOAD_ERR_OK || ! isset($file['tmp_name'], $file['size'])
					|| ! is_string($file['tmp_name']) || ! is_uploaded_file($file['tmp_name'])
					|| ! is_int($file['size']) || $file['size'] <= 0 || $file['size'] > 1048576)
				{
					$error = 'Logo gagal diunggah atau melebihi 1 MB.';
				}
				else
				{
					$image = @file_get_contents($file['tmp_name']);
					if ($image === FALSE)
					{
						log_message('error', 'Berkas logo perusahaan yang diunggah tidak dapat dibaca.');
					}
					$info = $image === FALSE ? FALSE : @getimagesizefromstring($image);
					if ( ! $info || ! in_array($info[2], array(IMAGETYPE_PNG, IMAGETYPE_JPEG), TRUE)
						|| $info[0] > 2048 || $info[1] > 2048)
					{
						$error = 'Logo harus berupa PNG atau JPEG dengan ukuran maksimal 2048 × 2048 piksel.';
					}
					else
					{
						$logo = array('data' => $image, 'mime_type' => $info[2] === IMAGETYPE_PNG ? 'image/png' : 'image/jpeg');
					}
				}
			}

			if ($error === '')
			{
				$saved = $this->Company_settings_model->save_profile(array(
					'name' => trim($this->input->post('name', FALSE)),
					'address' => trim($this->input->post('address', FALSE)),
					'phone' => trim($this->input->post('phone', FALSE)),
					'email' => trim($this->input->post('email', FALSE)),
				), $logo, (int) $this->session->userdata('user_id'));
				if ($saved)
				{
					$this->session->set_flashdata('success', 'Profil perusahaan berhasil disimpan.');
					redirect('settings');
				}
				$error = 'Profil perusahaan tidak dapat disimpan. Silakan coba lagi.';
			}
		}

		$this->load->view('settings/index', array(
			'profile' => $this->Company_settings_model->profile(),
			'timezone_code' => $this->Company_settings_model->timezone_code(),
			'timezones' => $this->Company_settings_model->timezone_options(),
			'error' => $error,
			'success' => '',
		));
	}

	public function logo()
	{
		$profile = $this->Company_settings_model->profile();
		if ( ! $profile || $profile->logo_id === NULL)
		{
			show_404();
		}
		$logo = $this->Company_settings_model->logo($profile->logo_id);
		if ( ! $logo || (int) $logo->is_encrypted !== 0 || ! in_array($logo->mime_type, array('image/png', 'image/jpeg'), TRUE))
		{
			log_message('error', 'Logo profil perusahaan tidak tersedia atau tidak valid.');
			show_error('Logo perusahaan tidak dapat ditampilkan.', 500);
		}
		$this->output
			->set_content_type($logo->mime_type)
			->set_header('Cache-Control: no-store, private, max-age=0')
			->set_header('X-Content-Type-Options: nosniff')
			->set_output($logo->file_blob);
	}
}
