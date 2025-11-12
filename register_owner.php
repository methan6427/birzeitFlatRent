<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';

session_start();
displayHeader("Owner Registration - Step 1");
?>

    <main>
        <h2>Owner Registration - Step 1</h2>
        <form method="POST" action="register_owner_account.php">
            <label class="required">National ID: <input type="text" name="national_id" required></label>
            <label class="required">Name: <input type="text" name="name" required pattern="[A-Za-z ]+"></label>
            <label class="required">Address: <textarea name="address" required></textarea></label>
            <label class="required">Date of Birth: <input type="date" name="dob" required></label>
            <label class="required">Email: <input type="email" name="email" required></label>
            <label class="required">Mobile: <input type="text" name="mobile" required></label>
            <label>Telephone: <input type="text" name="phone"></label>
            <input type="submit" value="Next">
        </form>
    </main>

<?php
include('includes/footer.php');
?>