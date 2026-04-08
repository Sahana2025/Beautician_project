<?php require_once 'header.php'; ?>
<div class="booking-container">
    <h2>Book an Appointment</h2>
    <form method="post" id="bookingForm">
        <div class="form-group">
            <label for="service">Select Service</label>
            <select name="service_id" id="service" required>
                <option value="">-- Choose a service --</option>
                <?php foreach ($services as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= ($selected_service == $s['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['name']) ?> (₹<?= number_format($s['price'], 2) ?>, <?= $s['duration_minutes'] ?> mins)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" name="date" id="date" required min="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <label for="time">Time</label>
                <select name="time" id="time" required>
                    <option value="">-- Select time --</option>
                    <option value="09:00:00">09:00 AM</option>
                    <option value="10:00:00">10:00 AM</option>
                    <option value="11:00:00">11:00 AM</option>
                    <option value="12:00:00">12:00 PM</option>
                    <option value="13:00:00">01:00 PM</option>
                    <option value="14:00:00">02:00 PM</option>
                    <option value="15:00:00">03:00 PM</option>
                    <option value="16:00:00">04:00 PM</option>
                    <option value="17:00:00">05:00 PM</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="notes">Notes (optional)</label>
            <textarea name="notes" id="notes" rows="3" placeholder="Any special requests?"></textarea>
        </div>
        <button type="submit" class="btn-submit">Confirm Booking</button>
    </form>
</div>
<?php require_once 'footer.php'; ?>