
<div class="login-wrapper">
    <div class="login-container">
        <div class="login-box">
            <h2>Register</h2>
            <?php if (!empty($error)): ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="success-message"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <form method="POST" action="register">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" placeholder="Enter your phone number">
                </div>
                <!--- <div class="form-group">
                    <label>Role</label>
                   <select name="role" required>
                        <option value="">-- Select Role --</option>
                        <option value="customer">Customer</option>
                    </select>---->
                </div>
                <button type="submit" class="btn-register">Register</button>
            </form>
            <p class="login-link">
                Already have an account? <a href="login">Login here</a>
            </p>
        </div>
    </div>
</div>
