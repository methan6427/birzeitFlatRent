<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['owner'] = $_POST;
}
displayHeader("register_owner_account");
?>
    <main>
        <h2>Owner Registration - Step 2</h2>
        <form method="POST" action="confirm_owner.php">
            <label for="username">Username (Email):</label>
            <input type="email" name="username" required>

            <label for="password">Password:</label>
            <input type="password" name="password" pattern="^[0-9].{4,13}[a-z]$" required>

            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password" required>

            <input type="submit" value="Next">
        </form>
    </main>
<?php displayFooter(); ?>

