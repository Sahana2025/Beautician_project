<?php require_once 'header.php'; ?>

<?php if (isset($_SESSION['booking_success'])): ?>
    <div class="success-message"><?= htmlspecialchars($_SESSION['booking_success']) ?></div>
    <?php unset($_SESSION['booking_success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['info_message'])): ?>
    <div class="info-message"><?= htmlspecialchars($_SESSION['info_message']) ?></div>
    <?php unset($_SESSION['info_message']); ?>
<?php endif; ?>

<h2>My Appointments</h2>

<?php if(empty($appointments)): ?>
    <p>No appointments found. <a href="book">Book now</a></p>
<?php else: ?>
    <table class="appointments-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Service</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($appointments as $a): ?>
            <tr>
                <td><?= date('d M Y', strtotime($a['appointment_date'])) ?></td>
                <td><?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
                <td><?= htmlspecialchars($a['service_name']) ?></td>
                <td>$<?= $a['price'] ?></td>
                <td class="status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></td>
                <td>
                    <?php if($a['status'] == 'pending' || $a['status'] == 'confirmed'): ?>
                        <a href="cancelappointment?id=<?= $a['id'] ?>" onclick="return confirm('Cancel this appointment?')" class="btn-cancel">Cancel</a>
                    <?php endif; ?>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <form method="post" action="updateappointment" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $a['id'] ?>">
                            <select name="status" onchange="this.form.submit()">
                                <option value="pending" <?= $a['status']=='pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="confirmed" <?= $a['status']=='confirmed' ? 'selected' : '' ?>>Confirm</option>
                                <option value="completed" <?= $a['status']=='completed' ? 'selected' : '' ?>>Complete</option>
                                <option value="cancelled" <?= $a['status']=='cancelled' ? 'selected' : '' ?>>Cancel</option>
                            </select>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require_once 'footer.php'; ?>