<?php
/**
 * Template Name: Single Service (Reusable)
 *
 * @package Gilbert_WHR
 */

get_header();
?>

	<main id="primary" class="site-main">

        <!-- SEO Hero Section -->
        <section class="service-hero-section" style="background-image: linear-gradient(rgba(10, 25, 47, 0.85), rgba(10, 25, 47, 0.85)), url('https://images.unsplash.com/photo-1585704032915-c3400ca199e7?auto=format&fit=crop&w=1920&q=80');">
            <div class="container hero-inner text-center">
                <h1 class="hero-title text-white"><?php the_title(); ?> in Gilbert, AZ</h1>
                <p class="hero-desc text-white mt-15">Professional, licensed, and affordable service for your home or business.</p>
                <div class="mt-30">
                    <a href="tel:4805551234" class="btn btn-primary">Call Now: (480) 555-1234</a>
                </div>
            </div>
        </section>

        <section class="section-padding">
            <div class="container service-content-grid">
                
                <!-- Main Content Area -->
                <div class="main-content">
                    <?php
                    if ( have_posts() ) :
                        while ( have_posts() ) :
                            the_post();
                            the_content();
                        endwhile;
                    else:
                    ?>
                        <h2>Expert <?php the_title(); ?></h2>
                        <p>At Gilbert Water Heater Repair, we provide top-notch <?php echo strtolower(get_the_title()); ?>. Whether you're dealing with a lack of hot water, strange noises from your tank, or visible leaks, our team has the experience to resolve the issue promptly.</p>
                        
                        <h3>Common Signs You Need This Service</h3>
                        <ul>
                            <li>Inconsistent water temperatures</li>
                            <li>Discolored or rusty water coming from the hot tap</li>
                            <li>Popping or rumbling noises from the tank</li>
                            <li>Puddles forming around the base of the unit</li>
                        </ul>

                        <h3>Our Process</h3>
                        <p>We start with a comprehensive inspection to accurately diagnose the problem. Once identified, we explain the issue and provide a transparent, upfront quote. Upon your approval, we complete the work efficiently and clean up the work area before leaving.</p>
                    <?php endif; ?>
                </div>

                <!-- Sidebar Area -->
                <div class="sidebar">
                    <div class="sidebar-widget cta-widget">
                        <h3>Need Help Now?</h3>
                        <p>Our technicians are ready to assist you.</p>
                        <a href="tel:4805551234" class="btn btn-primary w-100">Call (480) 555-1234</a>
                    </div>
                    <div class="sidebar-widget guarantee-widget">
                        <h3>Our Guarantee</h3>
                        <ul class="check-list">
                            <li>Upfront Pricing</li>
                            <li>Licensed Professionals</li>
                            <li>100% Satisfaction</li>
                        </ul>
                    </div>
                </div>

            </div>
        </section>

        <!-- Final CTA Banner -->
        <section class="final-cta text-center">
            <div class="container">
                <h2>Don't Wait - Get Your Hot Water Back!</h2>
                <p>Contact Gilbert's trusted plumbing experts today.</p>
                <a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>" class="btn btn-primary btn-lg mt-20">Book Service Online</a>
            </div>
        </section>

	</main><!-- #main -->

    <style>
        .service-hero-section { padding: 80px 0; background-size: cover; background-position: center; }
        .text-white { color: var(--clr-white); }
        .text-center { text-align: center; }
        .mt-15 { margin-top: 15px; }
        .mt-20 { margin-top: 20px; }
        .mt-30 { margin-top: 30px; }
        .w-100 { width: 100%; display: block; }
        .section-padding { padding: 80px 0; }

        .service-content-grid { display: grid; grid-template-columns: 2.5fr 1fr; gap: 50px; }
        .main-content h2, .main-content h3 { color: var(--clr-primary-dark); margin-top: 30px; }
        .main-content ul { padding-left: 20px; margin-bottom: 20px; }
        .main-content li { margin-bottom: 10px; }

        .sidebar-widget { background: var(--clr-background); padding: 30px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #e2e8f0; }
        .cta-widget { background: var(--clr-primary-blue); color: var(--clr-white); border: none; }
        .cta-widget h3 { color: var(--clr-white); margin-top: 0; }
        .guarantee-widget h3 { margin-top: 0; }
        .check-list { list-style: none; padding: 0; margin: 0; }
        .check-list li { position: relative; padding-left: 25px; margin-bottom: 10px; }
        .check-list li::before { content: '✓'; position: absolute; left: 0; color: var(--clr-accent-orange); font-weight: bold; }

        .final-cta { background-color: var(--clr-primary-dark); color: var(--clr-white); padding: 60px 0; }
        .final-cta h2 { color: var(--clr-white); font-size: 2rem; margin-bottom: 10px; }

        @media (max-width: 991px) {
            .service-content-grid { grid-template-columns: 1fr; }
        }
    </style>

<?php
get_footer();
