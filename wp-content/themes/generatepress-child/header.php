<?php
/**
 * The template for displaying the header.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php wp_head(); ?>
	<style>
		@font-face {
  font-family: 'RedHatDisplay-Bold';
  src: url('http://localhost/ghost_rentals/wp-content/themes/generatepress-child/fonts/RedHatDisplay-Bold.woff2') format('woff2'),
       url('http://localhost/ghost_rentals/wp-content/themes/generatepress-child/fonts/RedHatDisplay-Bold.woff') format('woff');
  font-weight: 700;
  font-style: normal;
}

@font-face {
  font-family: 'RedHatDisplay-Regular';
  src: url('http://localhost/ghost_rentals/wp-content/themes/generatepress-child/fonts/RedHatDisplay-Regular.woff2') format('woff2'),
       url('http://localhost/ghost_rentals/wp-content/themes/generatepress-child/fonts/RedHatDisplay-Regular.woff') format('woff');
  font-weight: 300;
  font-style: normal;
}
	
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'RedHatDisplay-Regular';
}
.nav-menu a,
.contact-btn,
.menu-cta,
.list-head {
  font-family: 'RedHatDisplay-Bold', sans-serif;
}
/* body {
  font-family: 'RedHatDisplay-Regular', sans-serif;
} */

/* =========================
   HEADER
========================= */
header#masthead {
    display: none;
}

ol, ul {
	margin:1px !important;
}


.site-header {
 background: #1d1d1d;/*linear-gradient(to bottom, rgba(0,0,0,0.9), rgba(0,0,0,0.7)); */
  position: relative;
  z-index: 1000;
}

.header-container {
  margin: auto;
 padding: 20px 80px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

/* =========================
   LOGO
========================= */
.header-logo img {
  width: 220px;
}

/* =========================
   DESKTOP MENU
========================= */
.header-right {
  display: flex;
  align-items: center;
  gap: 4.5rem;
}

.nav-menu {
  list-style: none;
  display: flex;
  gap: 4.5rem;
}

.nav-menu a {
  color: #fff;
  text-decoration: none;
  font-size: 14px;
}

.contact-btn {
  padding: 9px 40px;
  border: 1.5px solid #fff;
  border-radius: 30px;
  color: #fff;
  text-decoration: none;
  font-size: 14px;
}

/* =========================
   HAMBURGER
========================= */
button.menu-toggle {
	flex-grow:0 !important;
}

.menu-toggle {
  background: none;
  border: none;
  cursor: pointer;
  display: none;
}

.hamburger {
  width: 40px;
}

.hamburger span {
  display: block;
  height: 3px;
  background-color: #fff;
  margin: 6px 0;
  border-radius: 2px;
  transition: all 0.3s ease;
}

.hamburger span:nth-child(1) {
  width: 100%;
}

.hamburger span:nth-child(2) {
  width: 70%;
}

.hamburger span:nth-child(3) {
  width: 40%;
}


 
.menu-close img {
    width: 20px;
}
/* =========================
   OVERLAY
========================= */
.menu-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.5);
  backdrop-filter: blur(6px);
  opacity: 0;
  visibility: hidden;
  transition: 0.4s;
  z-index: 998;
}

/* =========================
   OFFCANVAS MENU
========================= */
.offcanvas-menu {
  position: fixed;
  top: 0;
  right: 0;
  width: 58%;
  height: 100vh;
  background: #f3f3f3;
  padding: 40px 30px;
  transform: translateX(100%);
  transition: transform 0.4s ease;
  z-index: 999;
  display: flex;
  flex-direction: column;
}

/* =========================
   OFFCANVAS CONTENT
========================= */
.menu-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 10%;
  margin-bottom:18%;
}

.menu-logo img {
  width: 160px;
}
ul .menu-links{
	margin:auto
}
.menu-links {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 1rem !important;
  margin-top: 3rem;
}

.menu-links a {
  color: #000;
  text-decoration: none;
  font-size: 16px;
}

.menu-cta {
  margin-top: 40px;
  text-align: center;
  position: relative;
  display: inline-block;
  padding: 8px 30px;
  border: 2px solid #000;
  border-radius: 30px;
  color: #000;
  text-decoration: none;
  font-weight: 500;
  overflow: hidden;
  transition: color 0.35s ease;
  z-index: 1;
}

/* sliding background */
.menu-cta::before {
  content: "";
  position: absolute;
  inset: 0;
  background: #000;
  transform: scaleX(0);
  transform-origin:left;
  transition: transform 0.35s ease;
  z-index: -1;
}

/* hover effect */
.menu-cta:hover::before {
  transform: scaleX(1);
   
}

.menu-cta:hover {
  color: #fff;
}


.menu-footer {
  margin-top: auto;
  font-size: 13px;
  color: #444;
}

/* =========================
   ACTIVE STATES
========================= */
body.menu-open .menu-overlay {
  opacity: 1;
  visibility: visible;
}

body.menu-open .offcanvas-menu {
  transform: translateX(0);
}



@media (max-width: 1200px) {


  .site-header {
    z-index:0 !important;
  }
  .header-right {
    display: none;
  }

  .menu-toggle {
    display: block;
  }

 

  /* Hamburger button visible */
  .hamburger-btn {
    display: block;
  }

  /* Hamburger lines (NO animation, NO transform) */
  .hamburger-btn .hamburger span {
    transition: none;
  }

 

  /* Close button (X) */
  .menu-close {
    background: none;
    border: none;
    font-size: 28px;
    cursor: pointer;
    color: #000;
    line-height: 1;
  }

  /* Prevent hamburger turning into X */
  body.menu-open .hamburger span {
    transform: none !important;
    opacity: 1 !important;
    width: auto !important;
  }
}



	</style>
</head>
<header class="site-header">
  <div class="header-container">

    <!-- LOGO -->
    <div class="header-logo">
		<img src="<?php echo get_stylesheet_directory_uri(); ?>/ghostrentals-logo.png" alt="Instagram Icon">
      <!-- <img src="ghostrentals-logo.png" alt="Logo"> -->
    </div>

    <!-- DESKTOP MENU -->
    <div class="header-right">
      <nav class="header-nav">
        <ul class="nav-menu">
          <li><a href="#">Home</a></li>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Our Services</a></li>
          <li><a href="#">Our Fleet</a></li>
        </ul>
      </nav>
      <a href="#" class="contact-btn">Contact Us</a>
    </div>

    <!-- HAMBURGER -->
    <button class="menu-toggle" type="button">
      <div class="hamburger">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </button>

  </div>
</header>

<!-- OVERLAY + OFFCANVAS -->
<div class="menu-overlay">
  <div class="offcanvas-menu">

    <div class="menu-header">
      <div class="menu-logo">
		<img src="<?php echo get_stylesheet_directory_uri(); ?>/output-onlinepngtools.png" alt="Instagram Icon">
        <!-- <img src="output-onlinepngtools.png" alt="Logo"> -->
      </div>
      <button class="menu-close" type="button">
		<img src="<?php echo get_stylesheet_directory_uri(); ?>/close.png" alt="Instagram Icon">
        <img src="close.png" alt="">
      </button>
    </div>

    <ul class="menu-links">
      <li><a href="#">Home</a></li>
      <li><a href="#">About Us</a></li>
      <li><a href="#">Our Services</a></li>
      <li><a href="#">Our Fleet</a></li>
    </ul>

    <a href="#" class="menu-cta">Contact Us</a>

    <p class="menu-footer">
      2025, All Rights Reserved Ghost Rentals
    </p>

  </div>
</div>

<script >
	 const toggle = document.querySelector('.menu-toggle');
const overlay = document.querySelector('.menu-overlay');


toggle.addEventListener('click', () => {
  document.body.classList.toggle('menu-open');
});


overlay.addEventListener('click', () => {
  document.body.classList.remove('menu-open');
});

</script>
<body <?php body_class(); ?> <?php generate_do_microdata( 'body' ); ?>>
	<?php
	/**
	 * wp_body_open hook.
	 *
	 * @since 2.3
	 */
	do_action( 'wp_body_open' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core WP hook.

	/**
	 * generate_before_header hook.
	 *
	 * @since 0.1
	 *
	 * @hooked generate_do_skip_to_content_link - 2
	 * @hooked generate_top_bar - 5
	 * @hooked generate_add_navigation_before_header - 5
	 */
	do_action( 'generate_before_header' );

	/**
	 * generate_header hook.
	 *
	 * @since 1.3.42
	 *
	 * @hooked generate_construct_header - 10
	 */
	do_action( 'generate_header' );

	/**
	 * generate_after_header hook.
	 *
	 * @since 0.1
	 *
	 * @hooked generate_featured_page_header - 10
	 */
	do_action( 'generate_after_header' );
	?>

	<div <?php generate_do_attr( 'page' ); ?>>
		<?php
		/**
		 * generate_inside_site_container hook.
		 *
		 * @since 2.4
		 */
		do_action( 'generate_inside_site_container' );
		?>
		<div <?php generate_do_attr( 'site-content' ); ?>>
			<?php
			/**
			 * generate_inside_container hook.
			 *
			 * @since 0.1
			 */
			do_action( 'generate_inside_container' );
