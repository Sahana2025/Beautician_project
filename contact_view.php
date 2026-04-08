
<link rel="stylesheet" href="/Beautician/public/css/contact.css">

<div class="contact-page">
    <div class="contact-hero">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you! Reach out for bookings, inquiries, or just to say hello.</p>
    </div>

    <div class="contact-container">
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h3>Visit Us</h3>
                    <p>123 Glow Street, Beauty City<br>Near Central Park, Pin code: 600001</p>
                </div>
            </div>
            <div class="info-item">
                <i class="fas fa-phone-alt"></i>
                <div>
                    <h3>Call Us</h3>
                    <p>+91 98765 43210<br>+91 98765 43211 (WhatsApp)</p>
                </div>
            </div>
            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <h3>Email Us</h3>
                    <p>hello@glowsalon.com<br>support@glowsalon.com</p>
                </div>
            </div>
            <div class="info-item">
                <i class="fas fa-clock"></i>
                <div>
                    <h3>Opening Hours</h3>
                    <p>Mon - Fri: 9:00 AM – 8:00 PM<br>Saturday: 10:00 AM – 6:00 PM<br>Sunday: Closed</p>
                </div>
            </div>
        </div>

        <div class="contact-form">
            <h2>Send a Message</h2>
            <form method="POST" action="send-message" id="contactForm">
                <div class="form-group">
                    <label for="name">Your Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <input type="text" id="subject" name="subject" required>
                </div>
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn-submit">Send Message</button>
            </form>
            <p class="form-note">We'll get back to you within 24 hours.</p>
        </div>
    </div>

   
</div>