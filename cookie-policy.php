<?php
$page_title = 'Cookie Policy';
$meta_description = 'Cookie Policy for Peak Performance CrossFit. Learn about how we use cookies to improve your website experience.';
$meta_keywords = 'cookie policy, website cookies, tracking, analytics, user experience';
$body_id = 'cookies';
$body_class = 'page-cookies';
include 'includes/header.php';
?>

	<section class="s-page-header">
		<div class="container">
			<h1 class="page-title">Cookie Policy</h1>
		</div>
	</section>

	<section class="s-content">
		<div class="container">
			<div class="content-wrapper">
				<div class="row">
					<div class="col-lg-12">
						<div class="cookie-content">
							<h2>What Are Cookies?</h2>
							<p>Cookies are small text files that are stored on your computer or mobile device when you visit our website. They help us provide you with a better experience by remembering your preferences and understanding how you use our site.</p>

							<h2>How We Use Cookies</h2>
							<p>Peak Performance CrossFit uses cookies for the following purposes:</p>

							<h3>Essential Cookies</h3>
							<p>These cookies are necessary for the website to function properly. They include:</p>
							<ul>
								<li>Session management</li>
								<li>Security features</li>
								<li>Cookie consent preferences</li>
							</ul>

							<h3>Analytics Cookies</h3>
							<p>We use analytics services to understand how visitors interact with our website:</p>
							<ul>
								<li><strong>Swetrix:</strong> Privacy-focused analytics that helps us improve our website</li>
								<li>Visitor counts and page views</li>
								<li>Popular content identification</li>
							</ul>

							<h3>Functional Cookies</h3>
							<p>These enhance your experience by:</p>
							<ul>
								<li>Remembering your preferences</li>
								<li>Customizing content</li>
								<li>Improving site performance</li>
							</ul>

							<h2>Third-Party Cookies</h2>
							<p>Some cookies are placed by third-party services:</p>
							<ul>
								<li><strong>Social Media:</strong> Facebook, Instagram, Twitter widgets</li>
								<li><strong>Analytics:</strong> Swetrix tracking</li>
								<li><strong>Payment Processing:</strong> Secure payment handling</li>
							</ul>

							<h2>Managing Cookies</h2>
							<p>You can control cookies through:</p>

							<h3>Cookie Consent</h3>
							<p>When you first visit our site, you can choose to accept or decline optional cookies. You can change this preference at any time using the "Manage Cookies" button in our footer.</p>

							<h3>Browser Settings</h3>
							<p>Most browsers allow you to:</p>
							<ul>
								<li>View and delete cookies</li>
								<li>Block cookies from specific sites</li>
								<li>Block all cookies</li>
								<li>Delete cookies when you close your browser</li>
							</ul>

							<p><strong>Note:</strong> Disabling essential cookies may affect website functionality.</p>

							<h2>Cookie Retention</h2>
							<p>Different cookies have different lifespans:</p>
							<ul>
								<li><strong>Session cookies:</strong> Deleted when you close your browser</li>
								<li><strong>Persistent cookies:</strong> Remain for a set period (typically 1-24 months)</li>
								<li><strong>Analytics cookies:</strong> Retained for up to 2 years</li>
							</ul>

							<h2>Updates to This Policy</h2>
							<p>We may update this Cookie Policy to reflect changes in our practices or applicable laws. We will notify you of significant changes by updating the date below.</p>

							<h2>Contact Us</h2>
							<p>If you have questions about our use of cookies, please contact us:</p>
							<p>
								<strong>Peak Performance CrossFit</strong><br>
								1234 Fitness Ave<br>
								Houston, TX 77001<br>
								Email: info@peak-performance-crossfit.com<br>
								Phone: +1 (800) 555-1234
							</p>

							<div class="cookie-controls" style="margin-top: 30px; padding: 20px; border: 1px solid #ddd;">
								<h3>Your Cookie Preferences</h3>
								<button id="accept-all-cookies" class="btn" style="margin-right: 10px;">Accept All Cookies</button>
								<button id="reject-optional-cookies" class="btn-outline">Reject Optional Cookies</button>
							</div>

							<p class="last-updated"><em>Last updated: <?php echo date('F j, Y'); ?></em></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<script>
	$(document).ready(function() {
		$('#accept-all-cookies').click(function() {
			localStorage.setItem('cookie_consent', 'accepted');
			alert('All cookies accepted. Your preferences have been saved.');
		});
		
		$('#reject-optional-cookies').click(function() {
			localStorage.setItem('cookie_consent', 'declined');
			alert('Optional cookies rejected. Only essential cookies will be used.');
		});
	});
	</script>

<?php include 'includes/footer.php'; ?>