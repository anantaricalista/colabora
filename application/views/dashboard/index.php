<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$page_title = 'Beranda';
$this->load->view('layouts/header', array('page_title' => $page_title));
$role_labels = array(
	'company_admin' => 'Administrator Perusahaan',
	'hr_payroll' => 'HRD / Payroll',
	'finance' => 'Finance',
	'employee' => 'Karyawan',
);
$display_roles = array();
foreach ($user_roles as $role)
{
	if (isset($role_labels[$role]))
	{
		$display_roles[] = $role_labels[$role];
	}
}
?>
<section class="card shadow-sm">
	<div class="card-body p-4">
		<p class="cl-eyebrow">RUANG KERJA CO-LABORA</p>
		<h1 class="h4">Selamat datang, <?php echo html_escape($user_name); ?></h1>
		<p class="text-secondary mb-0">Peran: <?php echo html_escape(implode(', ', $display_roles)); ?></p>
	</div>
</section>
<section class="mt-4">
	<h2 class="h5 mb-3">Akses cepat</h2>
	<div class="cl-shortcuts">
	<?php if (in_array('company_admin', $user_roles, TRUE) || in_array('employee', $user_roles, TRUE)): ?>
		<a class="cl-shortcut" href="<?php echo html_escape(site_url('projects')); ?>"><strong>Proyek</strong><span>Lihat proyek dan tugas</span></a>
	<?php endif; ?>
	<?php if (in_array('hr_payroll', $user_roles, TRUE)): ?>
		<a class="cl-shortcut" href="<?php echo html_escape(site_url('employees')); ?>"><strong>Karyawan</strong><span>Kelola profil karyawan</span></a>
	<?php endif; ?>
	<?php if (in_array('employee', $user_roles, TRUE) || in_array('hr_payroll', $user_roles, TRUE)): ?>
		<a class="cl-shortcut" href="<?php echo html_escape(site_url('attendance')); ?>"><strong>Absensi</strong><span>Lihat dan catat absensi</span></a>
	<?php endif; ?>
	<?php if (in_array('company_admin', $user_roles, TRUE)): ?>
		<a class="cl-shortcut" href="<?php echo html_escape(site_url('users')); ?>"><strong>Pengguna</strong><span>Kelola akun dan peran</span></a>
	<?php endif; ?>
	</div>
</section>
<?php $this->load->view('layouts/footer'); ?>
