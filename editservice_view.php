
<h2>Edit Service</h2>
<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Service Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($service['name']) ?>" required>
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="3"><?= htmlspecialchars($service['description']) ?></textarea>
    </div>
    <div class="form-group">
        <label>Price (₹)</label>
        <input type="number" step="0.01" name="price" value="<?= $service['price'] ?>" required>
    </div>
    <div class="form-group">
        <label>Duration (minutes)</label>
        <input type="number" name="duration" value="<?= $service['duration_minutes'] ?>" required>
    </div>
    <div class="form-group">
        <label>Current Image</label>
        <?php if ($service['image']): ?>
            <img src="<?= IMAGE_LINK . $service['image'] ?>" width="100" alt="Current image">
        <?php endif; ?>
        <input type="file" name="image" accept="image/*">
    </div>
    <button type="submit" class="btn-primary">Update Service</button>
    <a href="services" class="btn-secondary">Cancel</a>
</form>
