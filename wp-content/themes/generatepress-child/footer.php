<?php
/**
 * The template for displaying the footer.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

	</div>
</div>

<?php
/**
 * generate_before_footer hook.
 *
 * @since 0.1
 */
do_action( 'generate_before_footer' );
?>

<div class="footer-main"> 
	
<div class="footer-flex">
	<div class="footer-logo">
	<img src="<?php echo get_stylesheet_directory_uri(); ?>/footer_logo.svg" alt="Social Icon">
	</div>
   
	
	<div class="company-support">
	<div class="both-assets">
	<div  class="Company footer-column">
		<ul>
			<!-- <h3 class="footer-head">Company</h3> -->
			 <li class="list-head">Company</li>
			<li><a href="#">Home</a></li>
			<li><a href="#">About Us</a></li>
			<li><a href="#">Services</a></li>
			<li><a href="#">Our Cars</a></li>
			<li><a href="#">Our Yachts</a></li>	
		
		</ul>	

		
		</div>
		<div class="support footer-column">
<ul>
			<!-- <h3 class="footer-head">Support</h3> -->
			 <li class="list-head">Support</li>
            <li><a href="#">Privacy Policy</a></li>
			<li><a href="#">Terms&Conditions</a></li>
			<li><a href="#">Contact Us</a></li> 
		</ul>
		</div>   
        </div>


	   
		
		<div class="connect">
       <ul >
		<!-- <h3 class="footer-head">Connct With Us</h3> -->
	   <h6 class="list-head">Connect With Us</h6>
      
	   <li>
	<a href="#" class="social-item">
    <img src="<?php echo get_stylesheet_directory_uri(); ?>/instagram.svg" alt="Instagram Icon">
    <span>Instagram</span>
  </a>
  </li>

  <li> <a href="#" class="social-item">
    <img src="<?php echo get_stylesheet_directory_uri(); ?>/facebook.svg" alt="Facebook Icon">
    <span>Facebook</span>
  </a></li>

  <li>
	<a href="#" class="social-item">
    <img class="tiktok"src="<?php echo get_stylesheet_directory_uri(); ?>/tiktok.svg" alt="TikTok Icon">
    <span>TikTok</span>
  </a>
  </li>

 <li>
	<a href="#" class="social-item">
    <img src="<?php echo get_stylesheet_directory_uri(); ?>/youtube.svg" alt="YouTube Icon">
    <span>Youtube</span>
  </a>
 </li>
 
 </ul>
 
	   </div>
</div>
</div>
	   
       <div class="footer-end">
		<p>©2025,All Rights Reserved Ghost Rentals</p>
		<p class="pixtar">Design and Developed With <a class="heart"><img src="<?php echo get_stylesheet_directory_uri(); ?>/heart.png" alt="TikTok Icon"></a>  <span class="pixtar-web"> By Pixtar</span></p>
	   </div>


</div>

<div <?php generate_do_attr( 'footer' ); ?>>
	<?php
	/**
	 * generate_before_footer_content hook.
	 *
	 * @since 0.1
	 */
	do_action( 'generate_before_footer_content' );

	/**
	 * generate_footer hook.
	 *
	 * @since 1.3.42
	 *
	 * @hooked generate_construct_footer_widgets - 5
	 * @hooked generate_construct_footer - 10
	 */
	do_action( 'generate_footer' );

	/**
	 * generate_after_footer_content hook.
	 *
	 * @since 0.1
	 */
	do_action( 'generate_after_footer_content' );
	?>
</div>

<?php
/**
 * generate_after_footer hook.
 *
 * @since 2.1
 */
do_action( 'generate_after_footer' );

wp_footer();
?>

</body>
</html>
