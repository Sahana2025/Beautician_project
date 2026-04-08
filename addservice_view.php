<?php require_once 'header.php'; ?>
<h2>Add New Service</h2>
<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Service Name</label>
        <input type="text" name="name" required>
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="3"></textarea>
    </div>
    <div class="form-group">
        <label>Price (₹)</label>
        <input type="number" step="0.01" name="price" required>
    </div>
    <div class="form-group">
        <label>Duration (minutes)</label>
        <input type="number" name="duration" required>
    </div>
    <div class="form-group">
        <label>Image</label>
        <input type="file" name="image" accept="image/*">
    </div>
    <button type="submit" class="btn-primary">Add Service</button>
    <a href="services" class="btn-secondary">Cancel</a>
</form>
<?php require_once 'footer.php'; ?>