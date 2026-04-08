<?php require_once 'header.php'; ?>
<div class="services-section">
    <h2 class="section-title">Our Services</h2>
    <div class="services-grid">
        <?php foreach ($services as $s): ?>
            <div class="service-card">
                <?php if ($s['image']): ?>
                    <img src="<?= IMAGE_LINK . $s['image'] ?>" alt="<?= htmlspecialchars($s['name']) ?>" class="service-img" loading="lazy" width="300" height="200">
                <?php else: ?>
                    <img src="public/images/default-service.jpg" alt="Service" class="service-img" loading="lazy" width="300" height="200">
                <?php endif; ?>
                <div class="service-info">
                    <h3><?= htmlspecialchars($s['name']) ?></h3>
                    <p class="service-desc"><?= htmlspecialchars($s['description']) ?></p>
                    <div class="service-meta">
                        <span class="price">₹<?= number_format($s['price'], 2) ?></span>
                        <span class="duration"><?= $s['duration_minutes'] ?> mins</span>
                    </div>
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'customer'): ?>
                        <a href="book?service_id=<?= $s['id'] ?>" class="btn-book">Book Now</a>
                    <?php else: ?>
                        <a href="login" class="btn-book">Login to Book</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
<div class="admin-actions">
    <a href="addservice" class="btn-add">➕ Add New Service</a>
</div>
<?php endif; ?>
<?php require_once 'footer.php'; ?>