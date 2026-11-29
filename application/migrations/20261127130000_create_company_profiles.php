<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_company_profiles extends CI_Migration {

	public function up()
	{
		$this->dbforge->add_field(array(
			'id' => array('type' => 'BIGINT', 'unsigned' => TRUE, 'auto_increment' => TRUE),
			'image_blob' => array('type' => 'MEDIUMBLOB'),
			'mime_type' => array('type' => 'VARCHAR', 'constraint' => 20),
			'created_by' => array('type' => 'INT', 'unsigned' => TRUE),
			'created_at' => array('type' => 'DATETIME'),
		));
		$this->dbforge->add_key('id', TRUE);
		if ( ! $this->dbforge->create_table('company_logos', TRUE, array(
			'ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci',
		)))
		{
			show_error('Tabel logo perusahaan tidak dapat dibuat.');
		}

		$this->dbforge->add_field(array(
			'id' => array('type' => 'BIGINT', 'unsigned' => TRUE, 'auto_increment' => TRUE),
			'name' => array('type' => 'VARCHAR', 'constraint' => 150),
			'address' => array('type' => 'TEXT', 'null' => TRUE),
			'phone' => array('type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE),
			'email' => array('type' => 'VARCHAR', 'constraint' => 190, 'null' => TRUE),
			'logo_id' => array('type' => 'BIGINT', 'unsigned' => TRUE, 'null' => TRUE),
			'created_by' => array('type' => 'INT', 'unsigned' => TRUE),
			'created_at' => array('type' => 'DATETIME'),
		));
		$this->dbforge->add_key('id', TRUE);
		if ( ! $this->dbforge->create_table('company_profiles', TRUE, array(
			'ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci',
		)))
		{
			show_error('Tabel profil perusahaan tidak dapat dibuat.');
		}
	}

	public function down()
	{
		show_error('Rollback profil perusahaan tidak tersedia untuk melindungi data perusahaan.', 403);
	}
}
