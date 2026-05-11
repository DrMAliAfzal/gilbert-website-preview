<?php
/**
 * Template Name: About Us
 *
 * @package Gilbert_WHR
 */

get_header();
?>

	<main id="primary" class="site-main">

        <!-- Page Header -->
        <section class="page-header-section" style="background-image: linear-gradient(rgba(10, 25, 47, 0.9), rgba(10, 25, 47, 0.9)), url('https://images.unsplash.com/photo-1581094288338-2314dddb7ece?auto=format&fit=crop&w=1920&q=80');">
            <div class="container text-center">
                <h1 class="page-title text-white">About Gilbert Water Heater Repair</h1>
                <p class="text-white text-lg">Dedicated to providing top-tier plumbing services to our neighbors in the East Valley.</p>
            </div>
        </section>

        <!-- Our Story -->
        <section class="section-padding">
            <div class="container story-grid">
                <div class="story-content">
                    <h2>Our Story</h2>
                    <p>Founded on the principles of honesty, integrity, and hard work, Gilbert Water Heater Repair has grown to become one of the most trusted names in local plumbing services.</p>
                    <p>We saw a need in Gilbert for a company that specializes specifically in water heating solutions. With the hard water in Arizona, water heaters take a beating. We wanted to provide a service where homeowners didn't just get a quick fix, but an expert solution tailored to their specific home and needs.</p>
                    <p>Today, we have a fleet of fully stocked trucks and a team of licensed technicians ready to handle any water heater emergency, 24/7.</p>
                    
                    <h3>Our Mission</h3>
                    <p>To deliver exceptional, reliable, and affordable water heater services while building lasting relationships with our customers based on trust and complete satisfaction.</p>
                </div>
                <div class="story-image">
                    <img src="https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=800&q=80" alt="Plumbing Team" class="rounded-img shadow-lg">
                </div>
            </div>
        </section>

        <!-- Trust Angle -->
        <section class="trust-angle-section section-padding bg-light">
            <div class="container text-center">
                <h2>Why Gilbert Residents Trust Us</h2>
                <div class="trust-features-grid mt-40">
                    <div class="trust-feature">
                        <div class="feature-icon">🛡️</div>
                        <h4>Fully Licensed & Insured</h4>
                        <p>Peace of mind knowing professionals are working on your home.</p>
                    </div>
                    <div class="trust-feature">
                        <div class="feature-icon">💧</div>
                        <h4>Hard Water Experts</h4>
                        <p>We know exactly how Arizona water affects your plumbing systems.</p>
                    </div>
                    <div class="trust-feature">
                        <div class="feature-icon">🛠️</div>
                        <h4>Experienced Technicians</h4>
                        <p>Continually trained on the latest water heating technologies.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA -->
        <section class="final-cta">
            <div class="container cta-inner text-center">
                <h2>Experience the Difference Today</h2>
                <p>Call us for reliable water heater repair and installation in Gilbert.</p>
                <a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>" class="btn btn-primary btn-lg">Contact Us</a>
            </div>
        </section>

	</main><!-- #main -->

    <style>
        .page-header-section {
            padding: 100px 0;
            background-size: cover;
            background-position: center;
        }
        .text-white { color: var(--clr-white); }
        .text-lg { font-size: 1.2rem; }
        
        .section-padding { padding: 80px 0; }
        .text-center { text-align: center; }
        .bg-light { background-color: var(--clr-background); }
        .mt-40 { margin-top: 40px; }
        .rounded-img { border-radius: 12px; }
        .shadow-lg { box-shadow: var(--shadow-lg); }

        .story-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .trust-features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        .trust-feature {
            background: var(--clr-white);
            padding: 30px;
            border-radius: 8px;
            box-shadow: var(--shadow-sm);
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .final-cta { background-color: var(--clr-primary-blue); color: var(--clr-white); padding: 80px 0; }
        .final-cta h2 { color: var(--clr-white); font-size: 2.5rem; }
        .final-cta p { font-size: 1.2rem; margin-bottom: 30px; }

        @media (max-width: 991px) {
            .story-grid { grid-template-columns: 1fr; }
            .trust-features-grid { grid-template-columns: 1fr; }
        }
    </style>

<?php
get_footer();
