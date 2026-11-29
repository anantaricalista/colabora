<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Company_settings_model extends CI_Model {

	private $timezones = array(
		'WIB' => 'Asia/Jakarta',
		'WITA' => 'Asia/Makassar',
		'WIT' => 'Asia/Jayapura',
	);

	public function timezone_code()
	{
		$settings = $this->db
			->where('id', 1)
			->get('company_settings')
			->row();

		if ( ! $settings || ! isset($this->timezones[$settings->timezone_code]))
		{
			show_error('Pengaturan zona waktu perusahaan tidak tersedia atau tidak valid.', 500);
		}

		return $settings->timezone_code;
	}

	public function timezone_name($code = NULL)
	{
		$code = ($code === NULL) ? $this->timezone_code() : $code;
		if ( ! isset($this->timezones[$code]))
		{
			show_error('Zona waktu perusahaan tidak valid.', 500);
		}

		return $this->timezones[$code];
	}

	public function timezone_options()
	{
		return array(
			'WIB' => 'WIB (Asia/Jakarta)',
			'WITA' => 'WITA (Asia/Makassar)',
			'WIT' => 'WIT (Asia/Jayapura)',
		);
	}

	public function profile()
	{
		return $this->db->order_by('id', 'DESC')->limit(1)->get('company_profiles')->row();
	}

	public function save_profile($data, $logo, $user_id)
	{
		$this->db->trans_begin();
		$settings_table = $this->db->escape_identifiers($this->db->dbprefix('company_settings'));
		$locked = $this->db->query('SELECT id FROM '.$settings_table.' WHERE id = 1 FOR UPDATE');
		if ($locked === FALSE || $locked->num_rows() !== 1)
		{
			$this->db->trans_rollback();
			log_message('error', 'Pengaturan perusahaan tidak dapat dikunci saat menyimpan profil.');
			return FALSE;
		}

		$profile = $this->profile();
		$logo_id = $profile ? $profile->logo_id : NULL;
		$now = date('Y-m-d H:i:s');
		if ($logo !== NULL)
		{
			if ( ! $this->db->insert('company_logos', array(
				'image_blob' => $logo['data'],
				'mime_type' => $logo['mime_type'],
				'created_by' => $user_id,
				'created_at' => $now,
			)))
			{
				$this->db->trans_rollback();
				log_message('error', 'Logo perusahaan tidak dapat disimpan.');
				return FALSE;
			}
			$logo_id = $this->db->insert_id();
		}

		$saved = $this->db->insert('company_profiles', array(
			'name' => $data['name'],
			'address' => $data['address'] === '' ? NULL : $data['address'],
			'phone' => $data['phone'] === '' ? NULL : $data['phone'],
			'email' => $data['email'] === '' ? NULL : $data['email'],
			'logo_id' => $logo_id,
			'created_by' => $user_id,
			'created_at' => $now,
		));
		if ( ! $saved || ! $this->db->trans_status())
		{
			$this->db->trans_rollback();
			log_message('error', 'Profil perusahaan tidak dapat disimpan.');
			return FALSE;
		}
		return $this->db->trans_commit();
	}

	public function logo($id)
	{
		return $this->db->select('image_blob, mime_type')->where('id', $id)->get('company_logos')->row();
	}

	public function update_timezone($code, $user_id)
	{
		if ( ! isset($this->timezones[$code]))
		{
			return FALSE;
		}

		return $this->db
			->where('id', 1)
			->update('company_settings', array(
				'timezone_code' => $code,
				'updated_by' => $user_id,
				'updated_at' => date('Y-m-d H:i:s'),
			));
	}
}
