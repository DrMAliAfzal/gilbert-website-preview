<?php
/**
 * Template Name: Service Areas
 *
 * @package Gilbert_WHR
 */

get_header();
?>

	<main id="primary" class="site-main">

        <!-- Page Header -->
        <section class="page-header-section" style="background-image: linear-gradient(rgba(10, 25, 47, 0.9), rgba(10, 25, 47, 0.9)), url('https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&w=1920&q=80');">
            <div class="container text-center">
                <h1 class="page-title text-white">Areas We Serve</h1>
                <p class="text-white text-lg">Proudly providing top-rated water heater services across the East Valley.</p>
            </div>
        </section>

        <!-- Areas List -->
        <section class="section-padding">
            <div class="container text-center">
                <div class="max-w-800 mx-auto">
                    <h2>Gilbert's Premier Water Heater Experts</h2>
                    <p>While our home base is in Gilbert, AZ, our fleet of fully stocked service vehicles allows us to quickly reach homeowners and businesses throughout the surrounding communities.</p>
                </div>
                
                <div class="areas-grid mt-50">
                    <div class="area-card">
                        <h3>Gilbert, AZ</h3>
                        <p>Our primary service area. Fast, same-day response times.</p>
                    </div>
                    <div class="area-card">
                        <h3>Mesa, AZ</h3>
                        <p>Comprehensive repair and installation across all of Mesa.</p>
                    </div>
                    <div class="area-card">
                        <h3>Chandler, AZ</h3>
                        <p>Expert water heating solutions for Chandler residents.</p>
                    </div>
                    <div class="area-card">
                        <h3>Tempe, AZ</h3>
                        <p>Serving Tempe homes with reliable plumbing services.</p>
                    </div>
                    <div class="area-card">
                        <h3>Queen Creek, AZ</h3>
                        <p>Quality service for growing Queen Creek neighborhoods.</p>
                    </div>
                    <div class="area-card">
                        <h3>Apache Junction, AZ</h3>
                        <p>Dependable water heater repairs in Apache Junction.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA -->
        <section class="final-cta">
            <div class="container cta-inner text-center">
                <h2>Not sure if we cover your area?</h2>
                <p>Give us a call! We often accommodate requests in the broader Phoenix metro area.</p>
                <a href="tel:4805551234" class="btn btn-primary btn-lg mt-20">Call (480) 555-1234</a>
            </div>
        </section>

	</main><!-- #main -->

    <style>
        .page-header-section { padding: 100px 0; background-size: cover; background-position: center; }
        .text-white { color: var(--clr-white); }
        .text-lg { font-size: 1.2rem; }
        .section-padding { padding: 80px 0; }
        .text-center { text-align: center; }
        .mx-auto { margin-left: auto; margin-right: auto; }
        .max-w-800 { max-width: 800px; }
        .mt-50 { margin-top: 50px; }
        .mt-20 { margin-top: 20px; }

        .areas-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .area-card { background: var(--clr-background); padding: 40px 20px; border-radius: 8px; border: 1px solid #e2e8f0; transition: var(--transition-fast); }
        .area-card:hover { border-color: var(--clr-accent-orange); box-shadow: var(--shadow-md); transform: translateY(-3px); }
        .area-card h3 { color: var(--clr-primary-dark); margin-bottom: 10px; font-size: 1.5rem; }

        .final-cta { background-color: var(--clr-primary-blue); color: var(--clr-white); padding: 80px 0; }
        .final-cta h2 { color: var(--clr-white); font-size: 2.5rem; }

        @media (max-width: 991px) {
            .areas-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .areas-grid { grid-template-columns: 1fr; }
        }
    </style>

<?php
get_footer();
