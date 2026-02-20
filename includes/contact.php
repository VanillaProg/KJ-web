<!-- Contact/Booking Section -->
<section id="contact" class="section contact-section">
    <div class="container">
        <div class="section-header fade-in">
            <h2 class="section-title">Book Your Event</h2>
            <p class="section-subtitle">Let's make your special moment unforgettable</p>
        </div>

        <div class="contact-content grid-2">
            <div class="contact-form-wrapper fade-in-left">
                <?php if (isset($bookingSuccess) && $bookingSuccess): ?>
                    <div class="alert alert-success" style="margin-bottom: 1.5rem;">
                        <i class="fa-solid fa-check-circle"></i> Thank you! Your booking request has been submitted successfully. We'll contact you soon.
                    </div>
                <?php
elseif (isset($bookingError) && $bookingError): ?>
                    <div class="alert alert-error" style="margin-bottom: 1.5rem;">
                        <i class="fa-solid fa-exclamation-circle"></i> <?php echo htmlspecialchars($bookingError); ?>
                    </div>
                <?php
endif; ?>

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
                        <div class="contact-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="contact-details">
                            <strong>Address</strong>
                            <p>12 Royal Avenue, Victoria Island, Lagos</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <strong>Phone</strong>
                            <p>+234 800 000 0000</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <strong>Email</strong>
                            <p>info@protocolagency.com</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div class="contact-details">
                            <strong>Business Hours</strong>
                            <p>Mon – Sat, 9:00am – 7:00pm</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
