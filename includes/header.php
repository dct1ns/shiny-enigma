<?php
// Page configuration variables - set these in each page before including this header
$site_name = isset($site_name) ? $site_name : 'Peak Performance CrossFit';
$page_title = isset($page_title) ? $page_title : 'CrossFit Training Center';
$meta_description = isset($meta_description) ? $meta_description : 'Transform your fitness with our elite CrossFit training programs. Expert trainers, proven results, supportive community.';
$meta_keywords = isset($meta_keywords) ? $meta_keywords : 'crossfit, fitness, gym, training, workout, strength, conditioning, athletic performance';
$body_id = isset($body_id) ? $body_id : 'home';
$body_class = isset($body_class) ? $body_class : '';
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title><?php echo htmlspecialchars($page_title . ' - ' . $site_name); ?></title>
	<!-- =================== META =================== -->
	<meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords); ?>">
	<meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
	<meta name="format-detection" content="telephone=no">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="shortcut icon" href="assets/img/favicon.png">
	
	<!-- Open Graph Meta Tags -->
	<meta property="og:title" content="<?php echo htmlspecialchars($page_title . ' - ' . $site_name); ?>">
	<meta property="og:description" content="<?php echo htmlspecialchars($meta_description); ?>">
	<meta property="og:type" content="website">
	<meta property="og:url" content="https://peak-performance-crossfit.com<?php echo $_SERVER['REQUEST_URI']; ?>">
	<meta property="og:image" content="https://peak-performance-crossfit.com/assets/img/slide-1.jpg">
	
	<!-- =================== STYLE =================== -->
	<link rel="stylesheet" href="assets/css/slick.min.css">
	<link rel="stylesheet" href="assets/css/bootstrap-grid.css">
	<link rel="stylesheet" href="assets/css/font-awesome.min.css">
	<link rel="stylesheet" href="assets/css/style.css">
</head>

<body id="<?php echo htmlspecialchars($body_id); ?>"<?php echo $body_class ? ' class="' . htmlspecialchars($body_class) . '"' : ''; ?>>
	<!--================ PRELOADER ================-->
	<div class="preloader-cover">
		<div id="cube-loader">
			<div class="caption">
				<div class="cube-loader">
					<div class="cube loader-1"></div>
					<div class="cube loader-2"></div>
					<div class="cube loader-4"></div>
					<div class="cube loader-3"></div>
				</div>
			</div>
		</div>
	</div>
	<!--============== PRELOADER END ==============-->
	
	<!-- ================= HEADER ================= -->
	<header class="header">
		<a href="#" class="nav-btn">
			<span></span>
			<span></span>
			<span></span>
		</a>
		<div class="top-panel">
			<div class="container">
				<div class="header-left">
					<ul class="header-cont">
						<li><i class="fa fa-phone" aria-hidden="true"></i><a href="tel:+18005551234">+1 (800) 555-1234</a></li>
						<li><i class="fa fa-clock-o" aria-hidden="true"></i>Mon - Fri: 5:00AM - 10:00PM | Sat - Sun: 7:00AM - 8:00PM</li>
					</ul>
				</div>
				<div class="header-right">
					<form class="search-form" action="blog.php" method="GET">
						<input type="search" class="search-form__field" placeholder="Search" value="" name="s">
						<button type="submit" class="search-form__submit"><i class="fa fa-search" aria-hidden="true"></i></button>
					</form>
					<ul class="social-list">
						<li><a target="_blank" href="https://www.facebook.com/peakperformancecrossfit"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
						<li><a target="_blank" href="https://twitter.com/peakperformance"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
						<li><a target="_blank" href="https://www.youtube.com/peakperformance"><i class="fa fa-youtube" aria-hidden="true"></i></a></li>
						<li><a target="_blank" href="https://www.instagram.com/peakperformancecrossfit"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
					</ul>
				</div>
			</div>
		</div>
		<div class="header-menu">
			<div class="container">
				<div class="header-logo">
					<a href="index.php" class="logo"><img src="assets/img/logo.svg" alt="<?php echo htmlspecialchars($site_name); ?>"></a>
				</div>
				<nav class="nav-menu">
					<ul class="nav-list">
						<li><a href="index.php">Home</a></li>
						<li><a href="about.php">About</a></li>
						<li><a href="services.php">Services</a></li>
						<li class="dropdown">
							<a href="#">Programs <i class="fa fa-caret-down"></i></a>
							<ul>
								<li><a href="programs.php">Training Programs</a></li>
								<li><a href="trainers.php">Our Trainers</a></li>
							</ul>
						</li>
						<li><a href="blog.php">News</a></li>
						<li><a href="contact.php">Contact</a></li>
					</ul>
				</nav>
			</div>
		</div>
	</header>
	<!-- =============== HEADER END =============== -->