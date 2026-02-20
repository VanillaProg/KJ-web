<?php

require_once __DIR__ . '/config/db.php';



$bookingSuccess = false;

$bookingError = '';



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {

    $name = trim($_POST['name'] ?? '');

    $email = trim($_POST['email'] ?? '');

    $phone = trim($_POST['phone'] ?? '');

    $event_type = trim($_POST['event_type'] ?? '');

    $event_date = $_POST['event_date'] ?? '';

    $event_location = trim($_POST['event_location'] ?? '');

    $message = trim($_POST['message'] ?? '');



    if ($name && $email && $phone && $event_type && $event_date && $event_location) {

        try {

            $stmt = $pdo->prepare("INSERT INTO bookings (name, email, phone, event_type, event_date, event_location, message, status, created_at) VALUES (:name, :email, :phone, :event_type, :event_date, :event_location, :message, 'Pending', NOW())");

            $stmt->execute([

                ':name' => $name,

                ':email' => $email,

                ':phone' => $phone,

                ':event_type' => $event_type,

                ':event_date' => $event_date,

                ':event_location' => $event_location,

                ':message' => $message,

            ]);

            $bookingSuccess = true;

        } catch (Exception $e) {

            $bookingError = 'Sorry, there was an error submitting your booking. Please try again.';

        }

    } else {

        $bookingError = 'Please fill in all required fields.';

    }

}



require_once __DIR__ . '/includes/header.php';

?>



<!-- Hero Slider Section -->

<header class="hero-slider-section" id="home">

    <div class="hero-slider">

        <!-- Slide 1 -->

        <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=1920&h=1080&fit=crop');">

            <div class="hero-overlay"></div>

            <div class="hero-content">

                <div class="container">

                    <h1 class="hero-headline fade-in-up">Luxury Protocol Services for Unforgettable Events</h1>

                    <p class="hero-subtext fade-in-up">We deliver grace, organization, and professionalism to your special moments.</p>

                    <div class="hero-buttons fade-in-up">

                        <a href="#contact" class="btn btn-hero">Book Your Event</a>

                        <a href="#services" class="btn btn-hero-secondary">View Our Services</a>

                    </div>

                </div>

            </div>

        </div>



        <!-- Slide 2 -->

        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1511578314322-379afb476865?w=1920&h=1080&fit=crop');">

            <div class="hero-overlay"></div>

            <div class="hero-content">

                <div class="container">

                    <h1 class="hero-headline fade-in-up">Elegant Wedding Protocol Excellence</h1>

                    <p class="hero-subtext fade-in-up">Professional protocol teams ensuring your wedding day flows with flawless precision and elegance.</p>

                    <div class="hero-buttons fade-in-up">

                        <a href="#contact" class="btn btn-hero">Book Your Event</a>

                        <a href="#services" class="btn btn-hero-secondary">View Our Services</a>

                    </div>

                </div>

            </div>

        </div>



        <!-- Slide 3 -->

        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1920&h=1080&fit=crop');">

            <div class="hero-overlay"></div>

            <div class="hero-content">

                <div class="container">

                    <h1 class="hero-headline fade-in-up">VIP Reception Management</h1>

                    <p class="hero-subtext fade-in-up">Discreet VIP handling and red-carpet protocol for the most distinguished events.</p>

                    <div class="hero-buttons fade-in-up">

                        <a href="#contact" class="btn btn-hero">Book Your Event</a>

                        <a href="#services" class="btn btn-hero-secondary">View Our Services</a>

                    </div>

                </div>

            </div>

        </div>



        <!-- Slide 4 -->

        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?w=1920&h=1080&fit=crop');">

            <div class="hero-overlay"></div>

            <div class="hero-content">

                <div class="container">

                    <h1 class="hero-headline fade-in-up">Anniversary Celebrations with Style</h1>

                    <p class="hero-subtext fade-in-up">Celebrate milestones with sophisticated protocol services that honor every moment.</p>

                    <div class="hero-buttons fade-in-up">

                        <a href="#contact" class="btn btn-hero">Book Your Event</a>

                        <a href="#services" class="btn btn-hero-secondary">View Our Services</a>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- Slider Navigation Arrows -->

    <button class="slider-nav slider-prev" id="sliderPrev" aria-label="Previous slide">

        <i class="fa-solid fa-chevron-left"></i>

    </button>

    <button class="slider-nav slider-next" id="sliderNext" aria-label="Next slide">

        <i class="fa-solid fa-chevron-right"></i>

    </button>



    <!-- Slider Indicators -->

    <div class="slider-indicators" id="sliderIndicators">

        <span class="indicator active" data-slide="0"></span>

        <span class="indicator" data-slide="1"></span>

        <span class="indicator" data-slide="2"></span>

        <span class="indicator" data-slide="3"></span>

    </div>



    <!-- Scroll Indicator -->

    <div class="scroll-indicator">

        <i class="fa-solid fa-chevron-down"></i>

    </div>

</header>



<!-- Navigation -->

<nav class="main-nav" id="mainNav">

    <div class="container nav-content">

        <div class="nav-logo">Protocol Agency</div>

        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">

            <span></span>

            <span></span>

            <span></span>

        </button>

        <div class="nav-links" id="navLinks">

            <a href="#home" class="nav-link">Home</a>

            <a href="#about" class="nav-link">About</a>

            <a href="#services" class="nav-link">Services</a>

            <a href="#gallery" class="nav-link">Gallery</a>

            <a href="#testimonials" class="nav-link">Testimonials</a>

            <a href="#contact" class="nav-link">Contact</a>

            <a href="login.php" class="nav-link">Login</a>

        </div>

    </div>

</nav>



<main>

    <!-- About Section -->
    <section id="about" class="section about-section">
        <div class="container">
            <div class="section-header fade-in">
                <h2 class="section-title">About Us</h2>
                <p class="section-subtitle">Exquisite protocol for unforgettable experiences</p>
            </div>

            <div class="about-layout-container fade-in">
                <!-- Left Column - Image -->
                <div class="about-image-column">
                    <div class="about-image-content">
                        <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=1200&h=800&fit=crop" alt="Professional protocol team at event" class="about-main-image">
                        <div class="about-image-overlay">
                            <div class="overlay-text">
                                <h3>Let's get to know us</h3>
                                <p>Professional protocol excellence at your service</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Content -->
                <div class="about-content-column">
                    <div class="about-content-wrapper">
                        <div class="about-intro">
                            <h3>Your Trusted Protocol Partners</h3>
                            <p class="about-tagline">Elegance. Precision. Excellence.</p>
                        </div>

                        <div class="about-description">
                            <p>We are a specialized protocol and etiquette agency providing highly trained protocol officers, ushers, and VIP liaisons for premium events. From grand weddings to high-level conferences, our team ensures seamless guest flow and flawless ceremonial order.</p>
                            <p>Our officers are carefully selected, trained in international protocol standards, and styled to match the elegance of your event. We bring unmatched expertise to every occasion.</p>
                        </div>

                        <!-- Modern Stats -->
                        <div class="about-stats-modern">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fa-solid fa-calendar-check"></i>
                                </div>
                                <div class="stat-content">
                                    <span class="stat-number">250+</span>
                                    <span class="stat-label">Events Managed</span>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                                <div class="stat-content">
                                    <span class="stat-number">100+</span>
                                    <span class="stat-label">Protocol Staff</span>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fa-solid fa-crown"></i>
                                </div>
                                <div class="stat-content">
                                    <span class="stat-number">50+</span>
                                    <span class="stat-label">VIP Clients</span>
                                </div>
                            </div>
                        </div>

                        <!-- Call to Action -->
                        <div class="about-cta">
                            <a href="#contact" class="btn btn-primary">Book Your Event</a>
                            <a href="#services" class="btn btn-secondary">View Services</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Services Section -->

    <section id="services" class="section services-section section-alt">

        <div class="container">

            <div class="section-header fade-in">

                <h2 class="section-title">Our Services</h2>

                <p class="section-subtitle">Tailored protocol solutions for every occasion</p>

            </div>

            

            <!-- Services Introduction -->

            <div class="services-intro fade-in">

                <p class="services-description">We specialize in creating flawless, elegant experiences through our comprehensive range of protocol services. Each service is meticulously designed to ensure your event runs with perfect precision and sophistication.</p>

            </div>

            

            <!-- Modern Services Grid -->

            <div class="services-modern-grid">

                <!-- Wedding Protocol -->

                <div class="service-modern-card fade-in">

                    <div class="service-header">

                        <div class="service-icon-modern">

                            <i class="fa-solid fa-champagne-glasses"></i>

                        </div>

                        <div class="service-badge">Premium</div>

                    </div>

                    <div class="service-content">

                        <h3>Wedding Protocol</h3>

                        <p>Elegant aisle management, VIP ushering, and reception protocol for premium weddings. We ensure your special day flows seamlessly with grace and precision.</p>

                        <ul class="service-features">

                            <li><i class="fa-solid fa-check"></i> Aisle Management</li>

                            <li><i class="fa-solid fa-check"></i> VIP Ushering</li>

                            <li><i class="fa-solid fa-check"></i> Reception Protocol</li>

                        </ul>

                        <a href="#contact" class="service-cta">Book This Service</a>

                    </div>

                </div>



                <!-- Anniversary Coordination -->

                <div class="service-modern-card fade-in">

                    <div class="service-header">

                        <div class="service-icon-modern">

                            <i class="fa-solid fa-heart"></i>

                        </div>

                        <div class="service-badge">Special</div>

                    </div>

                    <div class="service-content">

                        <h3>Anniversary Coordination</h3>

                        <p>Celebrate milestones with sophisticated protocol services. From intimate gatherings to grand celebrations, we handle every detail with elegance.</p>

                        <ul class="service-features">

                            <li><i class="fa-solid fa-check"></i> Milestone Planning</li>

                            <li><i class="fa-solid fa-check"></i> Intimate Gatherings</li>

                            <li><i class="fa-solid fa-check"></i> Grand Celebrations</li>

                        </ul>

                        <a href="#contact" class="service-cta">Book This Service</a>

                    </div>

                </div>



                <!-- VIP Reception Management -->

                <div class="service-modern-card fade-in">

                    <div class="service-header">

                        <div class="service-icon-modern">

                            <i class="fa-solid fa-user-tie"></i>

                        </div>

                        <div class="service-badge">Exclusive</div>

                    </div>

                    <div class="service-content">

                        <h3>VIP Reception Management</h3>

                        <p>Discreet VIP movement, media line management, and high-security coordination. We ensure dignitaries and celebrities receive the respect they deserve.</p>

                        <ul class="service-features">

                            <li><i class="fa-solid fa-check"></i> VIP Movement</li>

                            <li><i class="fa-solid fa-check"></i> Media Management</li>

                            <li><i class="fa-solid fa-check"></i> Security Coordination</li>

                        </ul>

                        <a href="#contact" class="service-cta">Book This Service</a>

                    </div>

                </div>



                <!-- Conference & Corporate Protocol -->

                <div class="service-modern-card fade-in">

                    <div class="service-header">

                        <div class="service-icon-modern">

                            <i class="fa-solid fa-briefcase"></i>

                        </div>

                        <div class="service-badge">Professional</div>

                    </div>

                    <div class="service-content">

                        <h3>Conference & Corporate Protocol</h3>

                        <p>Conference registration, seating protocol, and executive guest handling. Professional protocol services for corporate events and business gatherings.</p>

                        <ul class="service-features">

                            <li><i class="fa-solid fa-check"></i> Registration Management</li>

                            <li><i class="fa-solid fa-check"></i> Seating Protocol</li>

                            <li><i class="fa-solid fa-check"></i> Executive Handling</li>

                        </ul>

                        <a href="#contact" class="service-cta">Book This Service</a>

                    </div>

                </div>

            </div>

            

            <!-- Services CTA -->

            <div class="services-cta-section fade-in">

                <h3>Ready to Elevate Your Event?</h3>

                <p>Let our expert protocol team transform your special occasion into an unforgettable experience.</p>

                <div class="services-cta-buttons">

                    <a href="#contact" class="btn btn-primary">Get Started</a>

                    <a href="#gallery" class="btn btn-secondary">View Our Work</a>

                </div>

            </div>

        </div>

    </section>



    <!-- Gallery Section -->

    <section id="gallery" class="section gallery-section">

        <div class="container">

            <div class="section-header fade-in">

                <h2 class="section-title">Our Gallery</h2>

                <p class="section-subtitle">Capturing moments of elegance and perfection</p>

            </div>

            <div class="gallery-grid">

                <div class="gallery-item fade-in">

                    <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=600&h=400&fit=crop" alt="Wedding ceremony" loading="lazy">

                    <div class="gallery-overlay">

                        <span>Wedding Ceremony</span>

                    </div>

                </div>

                <div class="gallery-item fade-in">

                    <img src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=600&h=400&fit=crop" alt="Event decoration" loading="lazy">

                    <div class="gallery-overlay">

                        <span>Event Decoration</span>

                    </div>

                </div>

                <div class="gallery-item fade-in">

                    <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?w=600&h=400&fit=crop" alt="Protocol team in action" loading="lazy">

                    <div class="gallery-overlay">

                        <span>Protocol Team</span>

                    </div>

                </div>

                <div class="gallery-item fade-in">

                    <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=600&h=400&fit=crop" alt="Luxury event" loading="lazy">

                    <div class="gallery-overlay">

                        <span>Luxury Event</span>

                    </div>

                </div>

                <div class="gallery-item fade-in">

                    <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=600&h=400&fit=crop" alt="Wedding reception" loading="lazy">

                    <div class="gallery-overlay">

                        <span>Wedding Reception</span>

                    </div>

                </div>

                <div class="gallery-item fade-in">

                    <img src="https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?w=600&h=400&fit=crop" alt="Corporate event" loading="lazy">

                    <div class="gallery-overlay">

                        <span>Corporate Event</span>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- Testimonials Section -->

    <section id="testimonials" class="section testimonials-section">

        <div class="container">

            <div class="section-header fade-in">

                <h2 class="section-title">What Our Clients Say</h2>

                <p class="section-subtitle">Trusted by couples and event organizers</p>

            </div>

            <div class="testimonials-slider">

                <div class="testimonial-card active fade-in">

                    <div class="testimonial-stars">

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                    </div>

                    <p class="testimonial-text">"The protocol team was absolutely exceptional. They handled every detail with such grace and professionalism. Our wedding day was flawless thanks to their expertise."</p>

                    <div class="testimonial-author">

                        <strong>Sarah & Michael Johnson</strong>

                        <span>Wedding Clients</span>

                    </div>

                </div>

                <div class="testimonial-card fade-in">

                    <div class="testimonial-stars">

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                    </div>

                    <p class="testimonial-text">"Outstanding service for our corporate conference. The protocol officers ensured VIP guests were treated with the utmost respect and everything ran smoothly."</p>

                    <div class="testimonial-author">

                        <strong>David Chen</strong>

                        <span>Corporate Event Organizer</span>

                    </div>

                </div>

                <div class="testimonial-card fade-in">

                    <div class="testimonial-stars">

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                        <i class="fa-solid fa-star"></i>

                    </div>

                    <p class="testimonial-text">"Professional, elegant, and absolutely reliable. They made our anniversary celebration unforgettable. Highly recommend their services!"</p>

                    <div class="testimonial-author">

                        <strong>Emma Williams</strong>

                        <span>Anniversary Celebration</span>

                    </div>

                </div>

            </div>

            <div class="testimonial-nav">

                <button class="testimonial-btn prev" id="prevTestimonial"><i class="fa-solid fa-chevron-left"></i></button>

                <div class="testimonial-dots">

                    <span class="dot active" data-slide="0"></span>

                    <span class="dot" data-slide="1"></span>

                    <span class="dot" data-slide="2"></span>

                </div>

                <button class="testimonial-btn next" id="nextTestimonial"><i class="fa-solid fa-chevron-right"></i></button>

            </div>

        </div>

    </section>



    <!-- Contact/Booking Section -->

    <section id="contact" class="section contact-section">

        <div class="container">

            <div class="section-header fade-in">

                <h2 class="section-title">Book Your Event</h2>

                <p class="section-subtitle">Let's make your special moment unforgettable</p>

            </div>

            <div class="contact-content grid-2">

                <div class="contact-form-wrapper fade-in-left">

                    <?php if ($bookingSuccess): ?>

                        <div class="alert alert-success" style="margin-bottom: 1.5rem;">

                            <i class="fa-solid fa-check-circle"></i> Thank you! Your booking request has been submitted successfully. We'll contact you soon.

                        </div>

                    <?php elseif ($bookingError): ?>

                        <div class="alert alert-error" style="margin-bottom: 1.5rem;">

                            <i class="fa-solid fa-exclamation-circle"></i> <?php echo htmlspecialchars($bookingError); ?>

                        </div>

                    <?php endif; ?>

                    <form method="post" action="#contact" class="booking-form" id="bookingForm">

                        <div class="form-group">

                            <label for="name">Full Name *</label>

                            <input type="text" id="name" name="name" required>

                        </div>

                        <div class="form-group">

                            <label for="email">Email *</label>

                            <input type="email" id="email" name="email" required>

                        </div>

                        <div class="form-group">

                            <label for="phone">Phone *</label>

                            <input type="tel" id="phone" name="phone" required>

                        </div>

                        <div class="form-group">

                            <label for="event_type">Event Type *</label>

                            <select id="event_type" name="event_type" required>

                                <option value="">Select Event Type</option>

                                <option value="Wedding">Wedding</option>

                                <option value="Anniversary">Anniversary</option>

                                <option value="VIP Event">VIP Event</option>

                                <option value="Conference">Conference</option>

                                <option value="Corporate">Corporate</option>

                                <option value="Other">Other</option>

                            </select>

                        </div>

                        <div class="form-group">

                            <label for="event_date">Event Date *</label>

                            <input type="date" id="event_date" name="event_date" required>

                        </div>

                        <div class="form-group">

                            <label for="event_location">Event Location *</label>

                            <input type="text" id="event_location" name="event_location" required>

                        </div>

                        <div class="form-group">

                            <label for="message">Message</label>

                            <textarea id="message" name="message" rows="4" placeholder="Tell us about your event..."></textarea>

                        </div>

                        <button type="submit" class="btn btn-primary btn-submit">

                            <span>Submit Booking Request</span>

                            <i class="fa-solid fa-paper-plane"></i>

                        </button>

                    </form>

                </div>

                <div class="contact-info-wrapper fade-in-right">

                    <div class="contact-info-card">

                        <h3>Get In Touch</h3>

                        <div class="contact-item">

                            <i class="fa-solid fa-location-dot"></i>

                            <div>

                                <strong>Address</strong>

                                <p>12 Royal Avenue, Victoria Island, Lagos</p>

                            </div>

                        </div>

                        <div class="contact-item">

                            <i class="fa-solid fa-phone"></i>

                            <div>

                                <strong>Phone</strong>

                                <p>+234 800 000 0000</p>

                            </div>

                        </div>

                        <div class="contact-item">

                            <i class="fa-solid fa-envelope"></i>

                            <div>

                                <strong>Email</strong>

                                <p>info@protocolagency.com</p>

                            </div>

                        </div>

                        <div class="contact-item">

                            <i class="fa-solid fa-clock"></i>

                            <div>

                                <strong>Business Hours</strong>

                                <p>Mon – Sat, 9:00am – 7:00pm</p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>



<!-- Scroll to Top Button -->

<button class="scroll-to-top" id="scrollToTop" aria-label="Scroll to top">

    <i class="fa-solid fa-arrow-up"></i>

</button>



<?php

require_once __DIR__ . '/includes/footer.php';

?>

