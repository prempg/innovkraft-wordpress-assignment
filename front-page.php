<?php
/**
 * Landing page template.
 *
 * @package Innovkraft_Assignment
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$login_url    = wp_login_url();
$register_url = wp_registration_url();
$whatsapp_url = 'https://wa.me/919999999999?text=Hi%20Innovkraft%2C%20I%20want%20to%20know%20more%20about%20your%20services.';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<nav class="nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'innovkraft-assignment' ); ?>">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="brand-mark">IK</span>
			<span>Innovkraft Inc</span>
		</a>
		<div class="nav-links">
			<a href="#services">Services</a>
			<a href="#account">Account</a>
			<a href="#contact">Contact</a>
		</div>
		<div class="nav-actions">
			<a class="button button-ghost" href="<?php echo esc_url( $login_url ); ?>">Login</a>
			<a class="button button-primary" href="<?php echo esc_url( $register_url ); ?>">Register</a>
		</div>
	</nav>
</header>

<main>
	<section class="hero" aria-label="<?php esc_attr_e( 'Carousel banner', 'innovkraft-assignment' ); ?>">
		<div class="slide slide-one is-active">
			<div class="hero-content">
				<p class="eyebrow">WordPress Landing Page Assignment</p>
				<h1>Innovkraft Inc</h1>
				<p class="hero-copy">A responsive business landing page with carousel banner, user access actions, WhatsApp chat support, and a clean WordPress-ready interface.</p>
				<div class="hero-actions">
					<a class="button button-primary" href="<?php echo esc_url( $register_url ); ?>">Create Account</a>
					<a class="button button-ghost" href="#services">Explore Services</a>
				</div>
			</div>
		</div>
		<div class="slide slide-two">
			<div class="hero-content">
				<p class="eyebrow">Digital Growth</p>
				<h1>Build sharper customer experiences</h1>
				<p class="hero-copy">Professional layouts, direct lead capture, and user-friendly navigation designed for quick business engagement.</p>
				<div class="hero-actions">
					<a class="button button-primary" href="<?php echo esc_url( $whatsapp_url ); ?>">Chat on WhatsApp</a>
					<a class="button button-ghost" href="#contact">Contact Us</a>
				</div>
			</div>
		</div>
		<div class="slide slide-three">
			<div class="hero-content">
				<p class="eyebrow">Secure Access</p>
				<h1>Register first, login anytime</h1>
				<p class="hero-copy">The landing page connects visitors to WordPress registration and login flows so users can return to the website later.</p>
				<div class="hero-actions">
					<a class="button button-primary" href="<?php echo esc_url( $register_url ); ?>">Register Now</a>
					<a class="button button-ghost" href="<?php echo esc_url( $login_url ); ?>">Login</a>
				</div>
			</div>
		</div>
		<div class="slider-controls" aria-label="<?php esc_attr_e( 'Carousel controls', 'innovkraft-assignment' ); ?>">
			<button class="slider-dot is-active" type="button" data-slide="0" aria-label="<?php esc_attr_e( 'Show slide 1', 'innovkraft-assignment' ); ?>"></button>
			<button class="slider-dot" type="button" data-slide="1" aria-label="<?php esc_attr_e( 'Show slide 2', 'innovkraft-assignment' ); ?>"></button>
			<button class="slider-dot" type="button" data-slide="2" aria-label="<?php esc_attr_e( 'Show slide 3', 'innovkraft-assignment' ); ?>"></button>
		</div>
	</section>

	<section id="services" class="section">
		<div class="section-heading">
			<h2>Services designed for modern teams</h2>
			<p>Innovkraft Inc helps businesses present services clearly, capture user interest, and guide visitors toward quick communication.</p>
		</div>
		<div class="services-grid">
			<article class="service-card">
				<div class="service-icon">01</div>
				<h3>Web Presence</h3>
				<p>Fast, responsive landing pages with structured sections, visible calls to action, and mobile-friendly layouts.</p>
			</article>
			<article class="service-card">
				<div class="service-icon">02</div>
				<h3>User Access</h3>
				<p>Registration and login entry points connected to WordPress user management for returning visitors.</p>
			</article>
			<article class="service-card">
				<div class="service-icon">03</div>
				<h3>Instant Support</h3>
				<p>WhatsApp chat integration lets visitors start a conversation directly from any page section.</p>
			</article>
		</div>
	</section>

	<section id="account" class="section">
		<div class="auth-band">
			<div>
				<h2>User registration and login</h2>
				<p>New visitors can register first and existing users can log in later using the standard WordPress account flow.</p>
			</div>
			<div class="auth-panel">
				<a class="button button-primary" href="<?php echo esc_url( $register_url ); ?>">Register as User</a>
				<a class="button button-ghost" href="<?php echo esc_url( $login_url ); ?>">Login to Website</a>
			</div>
		</div>
	</section>

	<section id="contact" class="section contact">
		<div class="section-heading">
			<h2>Contact Innovkraft</h2>
			<p>Use the form layout for lead capture and the WhatsApp button for instant chat support.</p>
			<ul class="contact-list">
				<li>Email: hello@innovkraft.example</li>
				<li>Phone: +91 99999 99999</li>
				<li>Location: India</li>
			</ul>
		</div>
		<form class="contact-form" action="#" method="post">
			<input type="text" name="name" placeholder="Your name" aria-label="<?php esc_attr_e( 'Your name', 'innovkraft-assignment' ); ?>">
			<input type="email" name="email" placeholder="Email address" aria-label="<?php esc_attr_e( 'Email address', 'innovkraft-assignment' ); ?>">
			<textarea name="message" placeholder="Message" aria-label="<?php esc_attr_e( 'Message', 'innovkraft-assignment' ); ?>"></textarea>
			<button class="button button-primary" type="submit">Send Message</button>
		</form>
	</section>
</main>

<a class="whatsapp-float" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'innovkraft-assignment' ); ?>">
	<svg viewBox="0 0 32 32" aria-hidden="true" focusable="false">
		<path fill="currentColor" d="M16.04 3.2c-7.02 0-12.72 5.64-12.72 12.6 0 2.22.6 4.4 1.72 6.3L3.2 28.8l6.9-1.8a12.9 12.9 0 0 0 5.94 1.5c7.02 0 12.72-5.64 12.72-12.6S23.06 3.2 16.04 3.2Zm0 23.16c-1.86 0-3.68-.5-5.26-1.46l-.38-.22-4.1 1.06 1.1-3.96-.26-.4a10.28 10.28 0 0 1-1.66-5.58c0-5.76 4.74-10.44 10.56-10.44S26.6 10.04 26.6 15.8s-4.74 10.56-10.56 10.56Zm5.78-7.84c-.32-.16-1.88-.92-2.18-1.02-.3-.12-.52-.16-.74.16-.22.32-.84 1.02-1.04 1.24-.18.22-.38.24-.7.08-.32-.16-1.36-.5-2.58-1.58-.96-.84-1.6-1.88-1.78-2.2-.18-.32-.02-.5.14-.66.14-.14.32-.38.48-.56.16-.2.22-.32.32-.54.1-.22.06-.4-.02-.56-.08-.16-.74-1.78-1.02-2.44-.28-.64-.54-.54-.74-.56h-.64c-.22 0-.56.08-.86.4-.3.32-1.14 1.1-1.14 2.7 0 1.58 1.16 3.12 1.32 3.34.16.22 2.28 3.46 5.52 4.86.78.34 1.38.54 1.84.68.78.24 1.48.2 2.04.12.62-.1 1.88-.76 2.14-1.5.26-.74.26-1.38.18-1.5-.08-.14-.28-.22-.6-.38Z"/>
	</svg>
</a>

<footer class="site-footer">
	<p>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> Innovkraft Inc. WordPress assignment demo.</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
