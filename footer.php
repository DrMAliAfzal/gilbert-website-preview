<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @package Gilbert_WHR
 */

?>

	<footer id="colophon" class="site-footer">
        <div class="footer-top">
            <div class="container footer-grid">
                
                <div class="footer-widget brand-widget">
                    <h2 class="footer-logo">Gilbert <span class="accent">Water Heater</span> Repair</h2>
                    <p>Providing fast, reliable, and affordable water heater repair, installation, and maintenance services to homeowners and businesses in Gilbert, AZ and surrounding areas.</p>
                    <div class="footer-badges">
                        <span class="badge">✓ Licensed</span>
                        <span class="badge">✓ Insured</span>
                        <span class="badge">✓ 24/7 Emergency</span>
                    </div>
                </div>

                <div class="footer-widget links-widget">
                    <h3 class="widget-title">Quick Links</h3>
                    <?php
                        wp_nav_menu( array(
                            'theme_location' => 'footer-1',
                            'fallback_cb'    => false,
                        ) );
                    ?>
                </div>

                <div class="footer-widget links-widget">
                    <h3 class="widget-title">Our Services</h3>
                    <?php
                        wp_nav_menu( array(
                            'theme_location' => 'footer-services',
                            'fallback_cb'    => false,
                        ) );
                    ?>
                </div>

                <div class="footer-widget contact-widget">
                    <h3 class="widget-title">Contact Us</h3>
                    <ul class="contact-list">
                        <li>
                            <strong>Phone:</strong> <a href="tel:4805551234">(480) 555-1234</a>
                        </li>
                        <li>
                            <strong>Email:</strong> <a href="mailto:service@gilbertwaterheaterrepair.com">service@gilbertwaterheaterrepair.com</a>
                        </li>
                        <li>
                            <strong>Service Area:</strong> Gilbert, Mesa, Chandler, Tempe, Queen Creek, Apache Junction
                        </li>
                        <li>
                            <strong>Hours:</strong> Mon-Sun: 24/7 Emergency Service
                        </li>
                    </ul>
                </div>

            </div>
        </div>
        
		<div class="site-info">
            <div class="container info-inner">
			    <p>&copy; <?php echo date('Y'); ?> Gilbert Water Heater Repair. All rights reserved.</p>
                <div class="legal-links">
                    <a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>">Privacy Policy</a>
                    <a href="<?php echo esc_url( home_url( '/terms-of-service' ) ); ?>">Terms of Service</a>
                </div>
            </div>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
