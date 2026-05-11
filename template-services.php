<?php
/**
 * Template Name: Services Overview
 *
 * @package Gilbert_WHR
 */

get_header();
?>

	<main id="primary" class="site-main">

        <!-- Page Header -->
        <section class="page-header-section" style="background-image: linear-gradient(rgba(10, 25, 47, 0.9), rgba(10, 25, 47, 0.9)), url('https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1920&q=80');">
            <div class="container text-center">
                <h1 class="page-title text-white">Our Water Heater Services in Gilbert</h1>
                <p class="text-white text-lg">Comprehensive solutions for all your water heating needs.</p>
            </div>
        </section>

        <!-- Services List -->
        <section class="section-padding bg-light">
            <div class="container">
                <div class="services-list-grid">
                    
                    <div class="service-list-card">
                        <div class="sl-icon">🔧</div>
                        <h3>Water Heater Repair</h3>
                        <p>Fast diagnostics and repair for gas and electric traditional tank water heaters.</p>
                        <a href="<?php echo esc_url( home_url( '/water-heater-repair' ) ); ?>" class="btn btn-outline-dark mt-15">View Details</a>
                    </div>

                    <div class="service-list-card">
                        <div class="sl-icon">⚙️</div>
                        <h3>Water Heater Installation</h3>
                        <p>Professional installation of new units ensuring compliance with all local codes.</p>
                        <a href="<?php echo esc_url( home_url( '/water-heater-installation' ) ); ?>" class="btn btn-outline-dark mt-15">View Details</a>
                    </div>

                    <div class="service-list-card">
                        <div class="sl-icon">🔄</div>
                        <h3>Water Heater Replacement</h3>
                        <p>Seamless removal of old units and replacement with high-efficiency modern systems.</p>
                        <a href="<?php echo esc_url( home_url( '/water-heater-replacement' ) ); ?>" class="btn btn-outline-dark mt-15">View Details</a>
                    </div>

                    <div class="service-list-card">
                        <div class="sl-icon">🛡️</div>
                        <h3>Water Heater Maintenance</h3>
                        <p>Annual flushes and anode rod checks to extend the life of your heater in hard water areas.</p>
                        <a href="<?php echo esc_url( home_url( '/water-heater-maintenance' ) ); ?>" class="btn btn-outline-dark mt-15">View Details</a>
                    </div>

                    <div class="service-list-card">
                        <div class="sl-icon">⚡</div>
                        <h3>Tankless Water Heaters</h3>
                        <p>Expert repair and installation of energy-saving, endless-hot-water tankless units.</p>
                        <a href="<?php echo esc_url( home_url( '/tankless-water-heater-repair' ) ); ?>" class="btn btn-outline-dark mt-15">View Details</a>
                    </div>

                    <div class="service-list-card">
                        <div class="sl-icon">🚨</div>
                        <h3>Emergency Service</h3>
                        <p>24/7 availability for burst tanks, major leaks, and complete loss of hot water.</p>
                        <a href="<?php echo esc_url( home_url( '/emergency-water-heater-service' ) ); ?>" class="btn btn-outline-dark mt-15">View Details</a>
                    </div>

                </div>
            </div>
        </section>

        <!-- Final CTA -->
        <section class="final-cta">
            <div class="container cta-inner text-center">
                <h2>Ready to Restore Your Hot Water?</h2>
                <a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>" class="btn btn-primary btn-lg mt-20">Book an Appointment</a>
            </div>
        </section>

	</main><!-- #main -->

    <style>
        .page-header-section { padding: 100px 0; background-size: cover; background-position: center; }
        .text-white { color: var(--clr-white); }
        .text-lg { font-size: 1.2rem; }
        .section-padding { padding: 80px 0; }
        .text-center { text-align: center; }
        .bg-light { background-color: var(--clr-background); }
        .mt-15 { margin-top: 15px; }
        .mt-20 { margin-top: 20px; }

        .services-list-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .service-list-card { background: var(--clr-white); padding: 40px 30px; border-radius: 8px; box-shadow: var(--shadow-md); text-align: center; transition: var(--transition-smooth); border-top: 4px solid var(--clr-accent-orange); }
        .service-list-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
        .sl-icon { font-size: 3rem; margin-bottom: 20px; }
        .btn-outline-dark { display: inline-block; border: 2px solid var(--clr-primary-dark); color: var(--clr-primary-dark); padding: 8px 20px; border-radius: 4px; font-weight: 600; text-decoration: none; transition: var(--transition-fast); }
        .btn-outline-dark:hover { background: var(--clr-primary-dark); color: var(--clr-white); }

        .final-cta { background-color: var(--clr-primary-blue); color: var(--clr-white); padding: 80px 0; }
        .final-cta h2 { color: var(--clr-white); font-size: 2.5rem; }

        @media (max-width: 991px) {
            .services-list-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .services-list-grid { grid-template-columns: 1fr; }
        }
    </style>

<?php
get_footer();
