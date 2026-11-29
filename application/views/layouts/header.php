<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$nav_roles = (array) $this->session->userdata('user_roles');
$nav_items = array(
	array('route' => 'dashboard', 'label' => 'Beranda', 'icon' => 'B', 'roles' => array()),
	array('route' => 'projects', 'label' => 'Proyek', 'icon' => 'P', 'roles' => array('company_admin', 'employee')),
	array('route' => 'employees', 'label' => 'Karyawan', 'icon' => 'K', 'roles' => array('hr_payroll')),
	array('route' => 'attendance', 'label' => 'Absensi', 'icon' => 'A', 'roles' => array('employee', 'hr_payroll')),
	array('route' => 'users', 'label' => 'Pengguna', 'icon' => 'U', 'roles' => array('company_admin')),
	array('route' => 'settings', 'label' => 'Pengaturan', 'icon' => 'S', 'roles' => array('company_admin')),
);
$nav_current = $this->router->fetch_class();
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo html_escape(isset($page_title) ? $page_title : 'Beranda'); ?> | Co-Labora</title>
	<link rel="stylesheet" href="<?php echo html_escape(base_url('assets/adminlte/css/adminlte.min.css')); ?>">
	<link rel="stylesheet" href="<?php echo html_escape(base_url('assets/css/colabora.css')); ?>">
	<script defer src="<?php echo html_escape(base_url('assets/js/colabora-layout.js')); ?>"></script>
</head>
<body class="cl-layout">
	<aside class="cl-sidebar" id="cl-sidebar" aria-label="Navigasi utama">
		<a class="cl-brand" href="<?php echo html_escape(site_url('dashboard')); ?>">
			<span class="cl-brand-mark" aria-hidden="true">C</span>
			<span>Co-Labora<small>Ruang kerja perusahaan</small></span>
		</a>
		<nav class="cl-navigation" aria-label="Menu utama">
			<p class="cl-navigation-label">MENU UTAMA</p>
			<?php foreach ($nav_items as $nav_item): ?>
				<?php if (empty($nav_item['roles']) || array_intersect($nav_roles, $nav_item['roles'])): ?>
					<a class="cl-nav-link<?php echo $nav_current === $nav_item['route'] ? ' is-active' : ''; ?>"
						href="<?php echo html_escape(site_url($nav_item['route'])); ?>"<?php echo $nav_current === $nav_item['route'] ? ' aria-current="page"' : ''; ?>>
						<span class="cl-nav-icon" aria-hidden="true"><?php echo html_escape($nav_item['icon']); ?></span>
						<?php echo html_escape($nav_item['label']); ?>
					</a>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
	</aside>
	<div class="cl-backdrop" hidden></div>
	<div class="cl-page">
		<header class="cl-topbar">
			<button class="cl-menu-toggle" type="button" aria-controls="cl-sidebar" aria-expanded="true" aria-label="Tampilkan atau sembunyikan menu">
				<span aria-hidden="true">&#9776;</span>
			</button>
			<div class="cl-topbar-title"><span>Co-Labora</span><strong><?php echo html_escape(isset($page_title) ? $page_title : 'Beranda'); ?></strong></div>
			<div class="cl-topbar-account">
				<span class="cl-account-name"><?php echo html_escape($this->session->userdata('user_name')); ?></span>
				<?php echo form_open('logout', array('class' => 'm-0')); ?>
					<button class="cl-logout" type="submit">Keluar</button>
				<?php echo form_close(); ?>
			</div>
		</header>
		<main class="cl-content">
