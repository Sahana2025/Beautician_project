
<link rel="stylesheet" href="/Beautician/public/css/home.css">


<div class="hero">
  <h1>Welcome to Glow Beauty Salon</h1>
  <div class="tagline">Experience the best beauty treatments in town.</div>
  <div class="beauty-salon-badge">✨ Beauty Salon ✨</div>
  <a href="services" class="btn-primary"><i class="fas fa-calendar-alt"></i> View Our Services</a>
</div>

<div id="services-section">
  <div class="section-title">Signature Treatments</div>
  <div class="services-grid">
    <?php if (!empty($featured_services)): ?>
      <?php foreach ($featured_services as $service): ?>
        <div class="service-card">
          <?php if (!empty($service['image'])): ?>
            <img src="<?= IMAGE_LINK . $service['image'] ?>" alt="<?= htmlspecialchars($service['name']) ?>" class="service-img" loading="lazy" width="300" height="200">
          <?php else: ?>
            <i class="fas fa-spa"></i>
          <?php endif; ?>
          <h3><?= htmlspecialchars($service['name']) ?></h3>
          <p><?= htmlspecialchars($service['description']) ?></p>
          <div class="service-meta">
            <span class="price">₹<?= number_format($service['price'], 2) ?></span>
            <span class="duration"><?= $service['duration_minutes'] ?> mins</span>
          </div>
          <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'customer'): ?>
            <a href="book?service_id=<?= $service['id'] ?>" class="btn-book">Book Now</a>
          <?php else: ?>
            <a href="login" class="btn-book">Login to Book</a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>No services available at the moment. Please check back later.</p>
    <?php endif; ?>
  </div>
</div>


<!---<div class="offer-banner">
  <div class="offer-text">
    <h4><i class="fas fa-gift"></i> Summer Radiance Offer</h4>
    <p>Get 20% off on your first facial + free express mani</p>
  </div>
  <button class="btn-primary" style="background:#c2846f; padding: 10px 24px;">Claim Deal →</button>
</div>--->


<div class="offer-banner">
  <div class="offer-text">
    <h4><i class="fas fa-gift"></i> Summer Radiance Offer</h4>
    <p>Get 20% off on your first facial + free express mani</p>
  </div>
  <a href="/Beautician/claim-deal" class="btn-primary" style="background:#c2846f; padding: 10px 24px; text-decoration: none; display: inline-block;">Claim Deal →</a>
</div>


<div class="section-title">Our Happy Glow</div>
<div class="testimonials">
  <div class="testimonial-card"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><p>"Absolutely stunning makeover! The staff is so warm."</p><h4>- Riya S.</h4></div>
  <div class="testimonial-card"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><p>"Best salon in town. My hair has never looked healthier!"</p><h4>- Anjali M.</h4></div>
  <div class="testimonial-card"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><p>"The facial was heavenly. 10/10 experience."</p><h4>- Priya K.</h4></div>
</div>

<!--<div class="section-title">Insta-Worthy Glance</div>
<div class="gallery">
  <div class="gallery-item"><i class="fas fa-spa fa-2x"></i></div>
  <div class="gallery-item"><i class="fas fa-palette fa-2x"></i></div>
  <div class="gallery-item"><i class="fas fa-leaf fa-2x"></i></div>
  <div class="gallery-item"><i class="fas fa-smile fa-2x"></i></div>
</div>--->

<div class="newsletter">
  <h3><i class="fas fa-envelope-open-text"></i> Get 10% off your next visit</h3>
  <p>Subscribe for beauty tips & exclusive offers</p>
  <div><input type="email" placeholder="Your email address"> <button class="btn-primary" style="background:#b07563;">Subscribe</button></div>
</div>