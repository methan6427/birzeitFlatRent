<?php
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['cust'] = $_POST;
}

displayHeader("Customer Registration - Step 2");
?>

<main>
    <h2>Customer Registration - Step 2</h2>
    <form method="POST" action="confirm_customer.php">
        <label class="required">Username (Email): <input type="email" name="username" required></label>
        <label class="required">Password: <input type="password" name="password" pattern="^[0-9].{4,13}[a-z]$" required title="Password must start with a digit, end with a lowercase letter, and be 6-15 characters"></label>
        <label class="required">Confirm Password: <input type="password" name="confirm_password" required></label>
        <input type="submit" value="Next">
    </form>
</main>

<?php
displayFooter();
?>