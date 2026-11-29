<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Media_model extends CI_Model {

	public function create($contents, $mime_type, $encrypted, $user_id, $created_at)
	{
		if ( ! $this->db->insert('media', array(
			'file_blob' => $contents,
			'mime_type' => $mime_type,
			'is_encrypted' => $encrypted ? 1 : 0,
			'created_by' => $user_id,
			'created_at' => $created_at,
		)))
		{
			log_message('error', 'Media tidak dapat disimpan.');
			return FALSE;
		}

		return (int) $this->db->insert_id();
	}

	public function find($id)
	{
		return $this->db->select('file_blob, mime_type, is_encrypted')->where('id', $id)->get('media')->row();
	}
}
