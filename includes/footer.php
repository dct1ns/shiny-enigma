	<!-- ================== FOOTER ================== -->
	<footer>
		<div class="container">
			<div class="row">
				<div class="col-sm-6 col-lg-3 footer-item-logo">
					<a href="index.php" class="logo-footer"><img src="assets/img/footer-logo2.svg" alt="Peak Performance CrossFit"></a>
					<p>Transform your fitness journey with our elite CrossFit training programs. Join a community of champions.</p>
					<ul class="social-list">
						<li><a target="_blank" href="https://www.facebook.com/peakperformancecrossfit"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
						<li><a target="_blank" href="https://twitter.com/peakperformance"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
						<li><a target="_blank" href="https://www.youtube.com/peakperformance"><i class="fa fa-youtube" aria-hidden="true"></i></a></li>
						<li><a target="_blank" href="https://www.instagram.com/peakperformancecrossfit"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
					</ul>
				</div>
				<div class="col-sm-6 col-lg-3 footer-item footer-item-list">
					<h3>Quick Links</h3>
					<ul class="footer-link">
						<li><a href="programs.php">Training Programs</a></li>
						<li><a href="services.php">Membership Plans</a></li>
						<li><a href="trainers.php">Our Trainers</a></li>
						<li><a href="blog.php">Fitness Tips</a></li>
					</ul>
				</div>
				<div class="col-sm-6 col-lg-3 footer-item">
					<h3>Contact Info</h3>
					<ul class="footer-cont">
						<li><i class="fa fa-phone" aria-hidden="true"></i><a href="tel:+18005551234">+1 (800) 555-1234</a></li>
						<li><i class="fa fa-envelope" aria-hidden="true"></i><a href="mailto:info@peak-performance-crossfit.com">info@peak-performance-crossfit.com</a></li>
						<li><i class="fa fa-map-marker" aria-hidden="true"></i><a href="contact.php">1234 Fitness Ave, Houston, TX 77001</a></li>
					</ul>
				</div>
				<div class="col-sm-6 col-lg-3 footer-item">
					<h3>Legal</h3>
					<ul class="footer-link">
						<li><a href="terms-of-use.php">Terms of Use</a></li>
						<li><a href="privacy-policy.php">Privacy Policy</a></li>
						<li><a href="cookie-policy.php">Cookie Policy</a></li>
					</ul>
					<div style="margin-top: 20px;">
						<button id="manage-cookies" class="btn-link" style="color: #ccc; background: none; border: none; text-decoration: underline;">Manage Cookies</button>
					</div>
				</div>
			</div>
			<div class="footer-bottom">
				<div class="copyright">&copy; <?php echo date('Y'); ?>. Peak Performance CrossFit. All Rights Reserved.</div>
				<ul class="footer-menu">
					<li><a href="index.php">Home</a></li>
					<li><a href="about.php">About</a></li>
					<li><a href="services.php">Services</a></li>
					<li><a href="blog.php">News</a></li>
					<li><a href="contact.php">Contact</a></li>
				</ul>
			</div>
		</div>
	</footer>
	<!-- ================ FOOTER END ================ -->

	<!--=================== TO TOP ===================-->
	<a class="to-top" href="#home">
		<i class="fa fa-chevron-up" aria-hidden="true"></i>
	</a>
	<!--================= TO TOP END =================-->

	<!-- Cookie Consent Banner -->
	<div id="cookie-banner" style="display: none; position: fixed; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.9); color: white; padding: 15px; text-align: center; z-index: 10000;">
		<p style="margin: 0 0 10px 0;">We use cookies to enhance your experience. By continuing to visit this site you agree to our use of cookies. 
		<a href="cookie-policy.php" style="color: #ff6b35;">Learn more</a></p>
		<button id="accept-cookies" class="btn" style="margin-right: 10px;">Accept</button>
		<button id="decline-cookies" class="btn-outline">Decline</button>
	</div>

	<!--=================== SCRIPT	===================-->
	<script src="assets/js/jquery-2.2.4.min.js"></script>
	<script src="assets/js/slick.min.js"></script>
	<script src="assets/js/rx-lazy.js"></script>
	<script src="assets/js/parallax.min.js"></script>
	<script src="assets/js/scripts.js"></script>

	<!-- Cookie Consent Script -->
	<script>
	$(document).ready(function() {
		// Check if consent already given
		if (!localStorage.getItem('cookie_consent')) {
			$('#cookie-banner').show();
		}
		
		// Accept cookies
		$('#accept-cookies').click(function() {
			localStorage.setItem('cookie_consent', 'accepted');
			$('#cookie-banner').hide();
			initTracking();
		});
		
		// Decline cookies
		$('#decline-cookies').click(function() {
			localStorage.setItem('cookie_consent', 'declined');
			$('#cookie-banner').hide();
		});
		
		// Manage cookies button
		$('#manage-cookies').click(function() {
			$('#cookie-banner').show();
		});
		
		// Initialize tracking if already consented
		if (localStorage.getItem('cookie_consent') === 'accepted') {
			initTracking();
		}
		
		function initTracking() {
			// Swetrix tracking initialization
			if (typeof swetrix !== 'undefined') {
				swetrix.init('jLHhggQUaKiv');
				swetrix.trackViews();
			}
		}
	});
	</script>

	<!-- Swetrix Tracking Script (only loads after consent) -->
	<script src="https://swetrix.org/swetrix.js" defer></script>
	<script>
	document.addEventListener('DOMContentLoaded', function() {
		if (localStorage.getItem('cookie_consent') === 'accepted') {
			swetrix.init('jLHhggQUaKiv');
			swetrix.trackViews();
		}
	});
	</script>
	<noscript>
		<img src="https://api.swetrix.com/log/noscript?pid=jLHhggQUaKiv" alt="" referrerpolicy="no-referrer-when-downgrade" />
	</noscript>

</body>
</html>