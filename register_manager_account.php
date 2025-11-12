<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';
session_start();

// Store step 1 data if coming from register_manager.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['username'])) {
    $_SESSION['manager'] = $_POST;
}

displayHeader("Manager Registration - Step 2");
?>

    <main>
        <h2>Manager Registration - Step 2</h2>

        <!-- Debug: Show what data we have -->
        <?php if (isset($_SESSION['manager'])): ?>
            <p><small>Step 1 data stored successfully</small></p>
        <?php else: ?>
            <p style="color: red;">No step 1 data found. Please <a href="register_manager.php">start over</a>.</p>
        <?php endif; ?>

        <form method="POST" action="confirm_manager.php">
            <label class="required">Username (Email): <input type="email" name="username" required></label>
            <label class="required">Password: <input type="password" name="password" pattern="^[0-9].{4,13}[a-z]$" required title="Password must start with a digit, end with a lowercase letter, and be 6-15 characters"></label>
            <label class="required">Confirm Password: <input type="password" name="confirm_password" required></label>
            <input type="submit" value="Next">
        </form>
    </main>

<?php
displayFooter();
?>