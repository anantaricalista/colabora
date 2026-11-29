<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$page_title = 'Pengaturan perusahaan';
$this->load->view('layouts/header', array('page_title' => $page_title));
?>
<section class="card shadow-sm">
	<div class="card-body p-4">
		<h1 class="h4 mb-3">Pengaturan perusahaan</h1>
		<p class="text-secondary">Kelola profil dan zona waktu perusahaan.</p>
		<?php if ($success !== ''): ?>
			<div class="alert alert-success" role="status"><?php echo html_escape($success); ?></div>
		<?php endif; ?>
		<?php if ($error !== ''): ?>
			<div class="alert alert-danger" role="alert"><?php echo html_escape($error); ?></div>
		<?php endif; ?>
		<?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
		<h2 class="h5 mt-4">Profil perusahaan</h2>
		<p class="small text-secondary">Nama perusahaan wajib diisi; alamat, telepon, email, dan logo dapat dilengkapi kemudian.</p>
		<?php echo form_open_multipart('settings/profile'); ?>
			<div class="mb-3">
				<label class="form-label" for="name">Nama perusahaan</label>
				<input class="form-control" id="name" name="name" maxlength="150" required value="<?php echo html_escape(set_value('name', $profile ? $profile->name : '')); ?>">
			</div>
			<div class="mb-3">
				<label class="form-label" for="address">Alamat</label>
				<textarea class="form-control" id="address" name="address" rows="3" maxlength="2000"><?php echo html_escape(set_value('address', $profile ? $profile->address : '')); ?></textarea>
			</div>
			<div class="row">
				<div class="col-md-6 mb-3">
					<label class="form-label" for="phone">Telepon</label>
					<input class="form-control" id="phone" name="phone" type="tel" maxlength="50" value="<?php echo html_escape(set_value('phone', $profile ? $profile->phone : '')); ?>">
				</div>
				<div class="col-md-6 mb-3">
					<label class="form-label" for="email">Email perusahaan</label>
					<input class="form-control" id="email" name="email" type="email" maxlength="190" value="<?php echo html_escape(set_value('email', $profile ? $profile->email : '')); ?>">
				</div>
			</div>
			<div class="mb-3">
				<label class="form-label" for="logo">Logo perusahaan</label>
				<?php if ($profile && $profile->logo_id !== NULL): ?>
					<div class="mb-2"><img src="<?php echo html_escape(site_url('settings/logo')); ?>" alt="Logo perusahaan saat ini" class="img-fluid rounded border p-2" style="max-width: 180px; max-height: 120px"></div>
				<?php endif; ?>
				<input class="form-control" id="logo" name="logo" type="file" accept="image/png,image/jpeg">
				<div class="form-text">PNG atau JPEG, maksimal 1 MB dan 2048 × 2048 piksel. Logo sebelumnya tetap disimpan.</div>
			</div>
			<button class="btn btn-primary" type="submit">Simpan profil</button>
		<?php echo form_close(); ?>
		<hr class="my-4">
		<h2 class="h5">Zona waktu</h2>
		<p class="text-secondary">Zona waktu digunakan untuk menentukan tanggal serta waktu absensi.</p>
		<?php echo form_open('settings'); ?>
			<div class="mb-3">
				<label class="form-label" for="timezone_code">Zona waktu perusahaan</label>
				<select class="form-select" id="timezone_code" name="timezone_code" required>
					<?php foreach ($timezones as $code => $label): ?>
						<option value="<?php echo html_escape($code); ?>" <?php echo set_select('timezone_code', $code, $timezone_code === $code); ?>><?php echo html_escape($label); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<button class="btn btn-primary" type="submit">Simpan pengaturan</button>
		<?php echo form_close(); ?>
	</div>
</section>
<?php $this->load->view('layouts/footer'); ?>
