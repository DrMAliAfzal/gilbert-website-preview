<?php
/**
 * Template Name: Front Page
 *
 * @package Gilbert_WHR
 */

get_header();
?>

	<main id="primary" class="site-main">

        <!-- HERO SECTION -->
        <section class="hero-section" style="background-image: linear-gradient(rgba(10, 25, 47, 0.8), rgba(10, 25, 47, 0.8)), url('https://images.unsplash.com/photo-1585704032915-c3400ca199e7?auto=format&fit=crop&w=1920&q=80');">
            <div class="container hero-inner">
                <div class="hero-content">
                    <span class="hero-subtitle">Gilbert's Trusted Plumbers</span>
                    <h1 class="hero-title">Fast & Reliable Water Heater Repair in Gilbert</h1>
                    <p class="hero-desc">Same-Day Service • Licensed Technicians • Affordable Pricing</p>
                    <div class="hero-actions">
                        <a href="tel:4805551234" class="btn btn-primary">Call Now: (480) 555-1234</a>
                        <a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>" class="btn btn-outline">Get Free Estimate</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- TRUST SECTION -->
        <section class="trust-section">
            <div class="container trust-grid">
                <div class="trust-item">
                    <div class="trust-icon">⏱️</div>
                    <h3>Same-Day Service</h3>
                    <p>We arrive fast to get your hot water back on.</p>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">🛡️</div>
                    <h3>Licensed & Insured</h3>
                    <p>Professional, background-checked technicians.</p>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">💰</div>
                    <h3>Upfront Pricing</h3>
                    <p>No hidden fees, ever. Know the price before we start.</p>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">⭐</div>
                    <h3>5-Star Rated</h3>
                    <p>Hundreds of happy customers in the East Valley.</p>
                </div>
            </div>
        </section>

        <!-- SERVICES OVERVIEW -->
        <section class="services-overview section-padding">
            <div class="container">
                <div class="section-header text-center">
                    <h2>Expert Water Heater Services in Gilbert</h2>
                    <p>From quick repairs to complete replacements, our licensed technicians handle it all.</p>
                </div>
                
                <div class="services-grid">
                    <!-- Service Card -->
                    <div class="service-card">
                        <div class="service-card-img" style="background-image: url('https://images.unsplash.com/photo-1505798577917-a65157d3320a?auto=format&fit=crop&w=600&q=80');"></div>
                        <div class="service-card-content">
                            <h3>Water Heater Repair</h3>
                            <p>No hot water? Leaking tank? We diagnose and fix issues fast.</p>
                            <a href="<?php echo esc_url( home_url( '/water-heater-repair' ) ); ?>" class="service-link">Learn More &rarr;</a>
                        </div>
                    </div>
                    <!-- Service Card -->
                    <div class="service-card">
                        <div class="service-card-img" style="background-image: url('https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=600&q=80');"></div>
                        <div class="service-card-content">
                            <h3>Water Heater Replacement</h3>
                            <p>Upgrade to a modern, energy-efficient system with our seamless installation.</p>
                            <a href="<?php echo esc_url( home_url( '/water-heater-replacement' ) ); ?>" class="service-link">Learn More &rarr;</a>
                        </div>
                    </div>
                    <!-- Service Card -->
                    <div class="service-card">
                        <div class="service-card-img" style="background-image: url('https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80');"></div>
                        <div class="service-card-content">
                            <h3>Tankless Water Heaters</h3>
                            <p>Enjoy endless hot water and lower energy bills with a tankless system.</p>
                            <a href="<?php echo esc_url( home_url( '/tankless-water-heater-repair' ) ); ?>" class="service-link">Learn More &rarr;</a>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-40">
                    <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="btn btn-secondary">View All Services</a>
                </div>
            </div>
        </section>

        <!-- WHY CHOOSE US -->
        <section class="why-choose-us section-padding bg-light">
            <div class="container why-grid">
                <div class="why-content">
                    <h2>Why Choose Gilbert Water Heater Repair?</h2>
                    <p>We are a locally owned and operated business dedicated to providing the highest quality plumbing services to our neighbors in Gilbert, AZ.</p>
                    <ul class="check-list">
                        <li><strong>Local Experts:</strong> We know Gilbert's hard water issues.</li>
                        <li><strong>Emergency Service:</strong> Available 24/7 when you need us most.</li>
                        <li><strong>Guaranteed Work:</strong> We stand behind our repairs and installations.</li>
                        <li><strong>Clean & Respectful:</strong> We leave your home cleaner than we found it.</li>
                    </ul>
                    <a href="<?php echo esc_url( home_url( '/about-us' ) ); ?>" class="btn btn-primary mt-20">More About Us</a>
                </div>
                <div class="why-image">
                    <img src="https://images.unsplash.com/photo-1605810230434-7631ac76ec81?auto=format&fit=crop&w=800&q=80" alt="Professional Plumber in Gilbert" class="rounded-img shadow-lg">
                </div>
            </div>
        </section>

        <!-- HOW IT WORKS -->
        <section class="how-it-works section-padding">
            <div class="container">
                <div class="section-header text-center">
                    <h2>How It Works</h2>
                    <p>Getting your hot water back is easy as 1-2-3.</p>
                </div>
                <div class="steps-grid">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h3>Contact Us</h3>
                        <p>Call or book online. We'll schedule a time that works for you.</p>
                    </div>
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h3>Get an Estimate</h3>
                        <p>Our technician inspects the issue and provides a clear, upfront quote.</p>
                    </div>
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h3>Job Completed</h3>
                        <p>We fix the problem right the first time, restoring your hot water fast.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ SECTION -->
        <section class="faq-section section-padding bg-light">
            <div class="container">
                <div class="section-header text-center">
                    <h2>Frequently Asked Questions</h2>
                </div>
                <div class="faq-accordion">
                    <div class="faq-item">
                        <button class="faq-question">How long does a water heater last in Gilbert? <span class="faq-icon">+</span></button>
                        <div class="faq-answer">
                            <p>Due to the hard water in Gilbert, traditional tank water heaters typically last 8 to 12 years. Regular maintenance like flushing the tank can extend its lifespan.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">Why is my water heater leaking? <span class="faq-icon">+</span></button>
                        <div class="faq-answer">
                            <p>Leaks can be caused by a faulty temperature and pressure (T&P) relief valve, loose connections, or internal corrosion. If the tank itself is rusted and leaking, it usually requires replacement.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">Do you offer emergency water heater repair? <span class="faq-icon">+</span></button>
                        <div class="faq-answer">
                            <p>Yes, we offer emergency repair services in Gilbert and surrounding areas to get your hot water restored as quickly as possible.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FINAL CTA -->
        <section class="final-cta">
            <div class="container cta-inner text-center">
                <h2>Need Water Heater Service in Gilbert?</h2>
                <p>Don't wait! Contact our experts today for fast, affordable service.</p>
                <a href="tel:4805551234" class="btn btn-primary btn-lg">Call Now: (480) 555-1234</a>
            </div>
        </section>

	</main><!-- #main -->

    <!-- Add Front Page specific styles dynamically -->
    <style>
        .hero-section {
            background-size: cover;
            background-position: center;
            color: var(--clr-white);
            padding: 120px 0;
            text-align: center;
        }
        .hero-subtitle { font-weight: 600; text-transform: uppercase; letter-spacing: 2px; color: var(--clr-accent-orange); }
        .hero-title { font-size: 3.5rem; color: var(--clr-white); margin: 20px 0; }
        .hero-desc { font-size: 1.2rem; margin-bottom: 30px; }
        .hero-actions { display: flex; gap: 20px; justify-content: center; }
        
        .trust-section { background: var(--clr-white); padding: 40px 0; border-bottom: 1px solid #eee; }
        .trust-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; text-align: center; }
        .trust-icon { font-size: 2.5rem; margin-bottom: 10px; }
        .trust-item h3 { font-size: 1.2rem; margin-bottom: 5px; }
        
        .section-padding { padding: 80px 0; }
        .section-header { margin-bottom: 50px; }
        .text-center { text-align: center; }
        .bg-light { background-color: var(--clr-background); }
        
        .services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .service-card { background: var(--clr-white); border-radius: 8px; overflow: hidden; box-shadow: var(--shadow-md); transition: var(--transition-smooth); }
        .service-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
        .service-card-img { height: 200px; background-size: cover; background-position: center; }
        .service-card-content { padding: 25px; }
        .service-link { font-weight: 600; }
        .mt-40 { margin-top: 40px; }
        
        .why-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center; }
        .check-list { list-style: none; padding: 0; }
        .check-list li { position: relative; padding-left: 30px; margin-bottom: 15px; }
        .check-list li::before { content: '✓'; position: absolute; left: 0; color: var(--clr-accent-orange); font-weight: bold; }
        .rounded-img { border-radius: 12px; }
        .shadow-lg { box-shadow: var(--shadow-lg); }
        .mt-20 { margin-top: 20px; }
        
        .steps-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; text-align: center; }
        .step-card { padding: 30px; background: var(--clr-white); border-radius: 8px; box-shadow: var(--shadow-sm); position: relative; }
        .step-number { width: 50px; height: 50px; background: var(--clr-accent-orange); color: var(--clr-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 20px; }
        
        .faq-accordion { max-width: 800px; margin: 0 auto; }
        .faq-item { background: var(--clr-white); margin-bottom: 15px; border-radius: 6px; box-shadow: var(--shadow-sm); overflow: hidden; }
        .faq-question { width: 100%; text-align: left; padding: 20px; background: none; border: none; font-size: 1.1rem; font-weight: 600; cursor: pointer; display: flex; justify-content: space-between; align-items: center; color: var(--clr-primary-dark); font-family: var(--font-heading); }
        .faq-answer { padding: 0 20px; max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out; }
        .faq-item.active .faq-answer { padding-bottom: 20px; max-height: 500px; }
        .faq-item.active .faq-icon { transform: rotate(45deg); }
        .faq-icon { transition: transform 0.3s; font-size: 1.5rem; }

        .final-cta { background-color: var(--clr-primary-blue); color: var(--clr-white); padding: 80px 0; }
        .final-cta h2 { color: var(--clr-white); font-size: 2.5rem; }
        .final-cta p { font-size: 1.2rem; margin-bottom: 30px; }

        @media (max-width: 991px) {
            .trust-grid { grid-template-columns: 1fr 1fr; }
            .services-grid { grid-template-columns: 1fr 1fr; }
            .why-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-actions { flex-direction: column; }
            .services-grid { grid-template-columns: 1fr; }
            .steps-grid { grid-template-columns: 1fr; }
            .trust-grid { grid-template-columns: 1fr; }
        }
    </style>

<?php
get_footer();
