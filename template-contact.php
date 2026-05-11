<?php
/**
 * Template Name: Contact Us
 *
 * @package Gilbert_WHR
 */

get_header();
?>

	<main id="primary" class="site-main">

        <!-- Page Header -->
        <section class="page-header-section" style="background-color: var(--clr-primary-dark);">
            <div class="container text-center">
                <h1 class="page-title text-white">Contact Us</h1>
                <p class="text-white text-lg">We're here to help. Reach out for service, estimates, or questions.</p>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="section-padding">
            <div class="container contact-grid">
                
                <!-- Contact Info -->
                <div class="contact-info">
                    <h2>Get In Touch</h2>
                    <p>Whether you have a midnight emergency or want to schedule a routine flush, our team is ready.</p>
                    
                    <div class="info-block">
                        <div class="info-icon">📍</div>
                        <div>
                            <h4>Service Area Base</h4>
                            <p>Gilbert, AZ (Serving the East Valley)</p>
                        </div>
                    </div>
                    
                    <div class="info-block">
                        <div class="info-icon">📞</div>
                        <div>
                            <h4>Phone</h4>
                            <p><a href="tel:4805551234">(480) 555-1234</a><br><em>Available 24/7 for Emergencies</em></p>
                        </div>
                    </div>
                    
                    <div class="info-block">
                        <div class="info-icon">✉️</div>
                        <div>
                            <h4>Email</h4>
                            <p><a href="mailto:service@gilbertwaterheaterrepair.com">service@gilbertwaterheaterrepair.com</a></p>
                        </div>
                    </div>

                    <div class="info-block">
                        <div class="info-icon">🕒</div>
                        <div>
                            <h4>Business Hours</h4>
                            <p>Monday - Sunday: 24/7</p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form Placeholder -->
                <div class="contact-form-wrapper">
                    <h3>Request an Estimate</h3>
                    <form class="custom-form">
                        <div class="form-group">
                            <label>Name *</label>
                            <input type="text" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <label>Phone *</label>
                            <input type="tel" placeholder="Your Phone Number" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" placeholder="Your Email">
                        </div>
                        <div class="form-group">
                            <label>Service Needed</label>
                            <select>
                                <option>Repair</option>
                                <option>Replacement</option>
                                <option>Maintenance</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Message</label>
                            <textarea rows="4" placeholder="How can we help you?"></textarea>
                        </div>
                        <button type="button" class="btn btn-primary w-100" onclick="alert('Demo Form Submitted')">Send Message</button>
                    </form>
                </div>

            </div>
        </section>

        <!-- Map Placeholder -->
        <section class="map-section">
            <div class="map-placeholder">
                <p>Google Maps Embed Placeholder (Gilbert, AZ)</p>
            </div>
        </section>

	</main><!-- #main -->

    <style>
        .page-header-section { padding: 80px 0; }
        .text-white { color: var(--clr-white); }
        .text-lg { font-size: 1.2rem; }
        .section-padding { padding: 80px 0; }
        .text-center { text-align: center; }
        .w-100 { width: 100%; }

        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: start; }
        
        .contact-info h2 { margin-bottom: 20px; }
        .info-block { display: flex; gap: 20px; margin-top: 30px; }
        .info-icon { font-size: 2rem; }
        .info-block h4 { margin: 0 0 5px 0; font-size: 1.1rem; }
        .info-block p { margin: 0; color: var(--clr-text-main); }
        .info-block a { color: var(--clr-primary-dark); font-weight: 600; text-decoration: underline; }

        .contact-form-wrapper { background: var(--clr-white); padding: 40px; border-radius: 8px; box-shadow: var(--shadow-lg); border-top: 4px solid var(--clr-accent-orange); }
        .contact-form-wrapper h3 { margin-top: 0; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 0.9rem; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-family: var(--font-primary); font-size: 1rem; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: var(--clr-accent-orange); }

        .map-section { background: #e2e8f0; height: 400px; display: flex; align-items: center; justify-content: center; }
        .map-placeholder { font-size: 1.2rem; color: #64748b; font-weight: 600; }

        @media (max-width: 991px) {
            .contact-grid { grid-template-columns: 1fr; }
        }
    </style>

<?php
get_footer();
