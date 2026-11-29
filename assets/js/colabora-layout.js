(function () {
	'use strict';

	var layout = document.querySelector('.cl-layout');
	var toggle = document.querySelector('.cl-menu-toggle');
	var backdrop = document.querySelector('.cl-backdrop');
	var sidebar = document.getElementById('cl-sidebar');
	var mobile = window.matchMedia('(max-width: 767px)');

	if (!layout || !toggle || !backdrop || !sidebar) return;

	function update() {
		var open = mobile.matches ? layout.classList.contains('is-open') : !layout.classList.contains('is-collapsed');
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		backdrop.hidden = !mobile.matches || !open;
		sidebar.inert = !open;
	}

	toggle.addEventListener('click', function () {
		if (mobile.matches) {
			layout.classList.toggle('is-open');
		} else {
			layout.classList.toggle('is-collapsed');
		}
		update();
	});

	backdrop.addEventListener('click', function () {
		layout.classList.remove('is-open');
		update();
		toggle.focus();
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && mobile.matches && layout.classList.contains('is-open')) {
			layout.classList.remove('is-open');
			update();
			toggle.focus();
		}
	});

	window.addEventListener('resize', function () {
		layout.classList.remove('is-open', 'is-collapsed');
		update();
	});
	update();
}());
