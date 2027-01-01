(function () {
	var nav = document.getElementById('site-navigation'), button = document.querySelector('.menu-toggle');
	if (!nav || !button) return;
	function set(open) { nav.classList.toggle('toggled', open); button.setAttribute('aria-expanded', open ? 'true' : 'false'); }
	button.addEventListener('click', function (e) { e.stopPropagation(); set(!nav.classList.contains('toggled')); });
	nav.addEventListener('click', function (e) { if (e.target.tagName === 'A') set(false); });
	document.addEventListener('click', function (e) { if (!nav.contains(e.target)) set(false); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && nav.classList.contains('toggled')) { set(false); button.focus(); } });
}());
