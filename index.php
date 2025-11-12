<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';


session_start();
displayHeader("Home");
?>

<main>

       
    <h2>Welcome to Birzeit Flat Rent</h2>
    <p>Explore newly added flats and promotions!</p>
    
    <?php if (!isLoggedIn()): ?>
    <div class="cta-buttons">
        <a href="./register_customer.php" class="button">Register as Customer</a>
        <a href="./register_owner.php" class="button">Register as Owner</a>
        <a href="./register_manager.php" class="button">Register as Manager</a>
    </div>

    <?php endif; ?>
</main>

<?php
displayFooter();
?>