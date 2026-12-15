<!-- Footer Area -->
<footer id="footer" class="footer leafora-footer">
	<div class="footer-top py-5">
		<div class="container">

			<div class="row align-items-start">

				<!-- Logo + About -->
				<div class="col-lg-5 col-md-12 col-12 mb-4">
					<div class="footer-brand">

						<div class="d-flex align-items-center mb-3">
							<img src="<?= base_url('assets/img/logoagro.jpg') ?>"
								alt="Leafora Agro Industri"
								style="width:60px; height:auto; margin-right:15px;">

							<div>
								<h4 class="mb-1" style="color: white;">Leafora Agro Industri</h4>
								<p class="mb-0 small text-muted">
									we trade, wedeliver, we build trust
								</p>
							</div>
						</div>

						<p class="footer-desc">
							Leafora Agro Industri provides high-quality hydroponic produce,
							professional farming equipment, and trusted agricultural sourcing
							for modern farming solutions.
						</p>

						<div class="footer-social">
							<!-- <a href="#" target="_blank"><i class="icofont-facebook"></i></a> -->
							<a href="https://www.instagram.com/agrow.pacific/" target="_blank"><i class="icofont-instagram"></i></a>
							<!-- <a href="#" target="_blank"><i class="icofont-linkedin"></i></a> -->
						</div>
					</div>
				</div>

				<!-- Quick Contact -->
				<div class="col-lg-4 col-md-6 col-12 mb-4">
					<div class="single-footer">
						<h5 style="color: white;" class="footer-title">Contact Info</h5>

						<ul class="footer-contact-list">
							<li>
								<i class="fa fa-map-marker-alt"></i>
								<a target="_blank" href="https://maps.app.goo.gl/dBDH23tLEUiXaxsNA">
									View Office Location
								</a>
							</li>

							<li>
								<i class="fa fa-envelope"></i>
								<a href="mailto:agrowpacific@gmail.com">
									agrowpacific@gmail.com
								</a>
							</li>
							
							<li>
								<i class="fa fa-envelope"></i>
								<a href="mailto:marketing@leaforaagro.com">
									marketing@leaforaagro.com
								</a>
							</li>

							<li>
								<i class="fa fa-whatsapp"></i>
								<a href="https://wa.me/6281990420823" target="_blank">
									+62 819-9042-0823
								</a>
							</li>

							<li>
								<i class="fa fa-phone"></i>
								<a href="tel:+6285733149237">
									+62 819-9042-0823
								</a>
							</li>
						</ul>
					</div>
				</div>

				<!-- Quick Links -->
				<div class="col-lg-3 col-md-6 col-12 mb-4">
					<div class="single-footer">
						<h5 style="color: white;" class="footer-title">Quick Links</h5>

						<ul class="footer-links">
							<li><a href="<?= site_url('home') ?>">Home</a></li>
							<li><a href="<?= site_url('about') ?>">About Us</a></li>
							<li><a href="<?= site_url('produk') ?>">Products</a></li>
							<li><a href="<?= site_url('layanan') ?>">Services</a></li>
							<li><a href="<?= site_url('blog') ?>">Blog</a></li>
							<li><a href="<?= site_url('contact') ?>">Contact</a></li>
						</ul>
					</div>
				</div>

			</div>

		</div>
	</div>

	<!-- Copyright -->
	<div class="copyright">
		<div class="container">
			<div class="text-center">
				<p class="mb-0">
					© Copyright 2026 | Leafora Agro Industri
				</p>
			</div>
		</div>
	</div>
</footer>
<!--/ End Footer Area -->
<!--/ End Footer Area -->


<!-- jquery Min JS -->
<script defer src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<!-- jquery Migrate JS -->
<script defer src="<?= base_url('assets/js/jquery-migrate-3.0.0.js') ?>"></script>
<!-- jquery Ui JS -->
<script defer src="<?= base_url('assets/js/jquery-ui.min.js') ?>"></script>
<!-- Easing JS -->
<script defer src="<?= base_url('assets/js/easing.js') ?>"></script>
<!-- Color JS -->
<script defer src="<?= base_url('assets/js/colors.js') ?>"></script>
<!-- Popper JS -->
<script defer src="<?= base_url('assets/js/popper.min.js') ?>"></script>
<!-- Bootstrap Datepicker JS -->
<script defer src="<?= base_url('assets/js/bootstrap-datepicker.js') ?>"></script>
<!-- Jquery Nav JS -->
<script defer src="<?= base_url('assets/js/jquery.nav.js') ?>"></script>
<!-- Slicknav JS -->
<script defer src="<?= base_url('assets/js/slicknav.min.js') ?>"></script>
<!-- ScrollUp JS -->
<script defer src="<?= base_url('assets/js/jquery.scrollUp.min.js') ?>"></script>
<!-- Niceselect JS -->
<script defer src="<?= base_url('assets/js/niceselect.js') ?>"></script>
<!-- Tilt Jquery JS -->
<script defer src="<?= base_url('assets/js/tilt.jquery.min.js') ?>"></script>
<!-- Owl Carousel JS -->
<script defer src="<?= base_url('assets/js/owl-carousel.js') ?>"></script>
<!-- counterup JS -->
<script defer src="<?= base_url('assets/js/jquery.counterup.min.js') ?>"></script>
<!-- Steller JS -->
<script defer src="<?= base_url('assets/js/steller.js') ?>"></script>
<!-- Wow JS -->
<script defer src="<?= base_url('assets/js/wow.min.js') ?>"></script>
<!-- Magnific Popup JS -->
<script defer src="<?= base_url('assets/js/jquery.magnific-popup.min.js') ?>"></script>
<!-- Counter Up CDN JS -->
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js"></script>
<!-- Bootstrap JS -->
<script defer src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
<!-- Main JS -->
<script defer src="<?= base_url('assets/js/main.js') ?>"></script>





<a href="https://wa.me/6281990420823" class="wa-float-btn" target="_blank" aria-label="Chat WhatsApp">
	<i class="fab fa-whatsapp"></i>
</a>


<script>
	document.addEventListener('DOMContentLoaded', function() {
		var counters = document.querySelectorAll('.capacity-number');
		counters.forEach(function(counter) {
			counter.innerText = '0';
			var updateCounter = function() {
				var target = +counter.getAttribute('data-target');
				var count = +counter.innerText.replace(/,/g, '');
				var increment = Math.max(1, target / 100);

				if (count < target) {
					counter.innerText = Math.ceil(count + increment).toLocaleString();
					setTimeout(updateCounter, 10);
				} else {
					counter.innerText = target.toLocaleString();
				}
			};
			updateCounter();
		});

		['salary_ekspetasi', 'last_salary'].forEach(function(id) {
			var el = document.getElementById(id);
			if (!el) return;
			el.addEventListener('input', function() {
				var value = this.value.replace(/\D/g, '');
				this.value = value === '' ? '' : new Intl.NumberFormat('id-ID').format(value);
			});
		});

		if (window.jQuery && typeof jQuery.fn.tooltip === 'function') {
			jQuery('[data-toggle="tooltip"]').tooltip();
		} else if (window.bootstrap && typeof window.bootstrap.Tooltip === 'function') {
			[].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]')).map(function(el) {
				return new window.bootstrap.Tooltip(el);
			});
		}
	});
</script>

</body>

</html>