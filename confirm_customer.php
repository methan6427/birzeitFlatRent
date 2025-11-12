
<?php
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Store account info from step 2
    if (isset($_POST['username'])) {
        $_SESSION['cust']['username'] = $_POST['username'];
        $_SESSION['cust']['password'] = $_POST['password'];
        $_SESSION['cust']['confirm_password'] = $_POST['confirm_password'];
    }

    // Handle final confirmation
    if (isset($_POST['confirm_registration'])) {
        $pdo = getPDOConnection();
        try {
            // Insert user info
            $stmt = $pdo->prepare("INSERT INTO users (national_id, name, address, dob, email, phone, mobile, role)
                                   VALUES (?, ?, ?, ?, ?, ?, ?, 'customer')");
            $stmt->execute([
                $_SESSION['cust']['national_id'],
                $_SESSION['cust']['name'],
                $_SESSION['cust']['address'],
                $_SESSION['cust']['dob'],
                $_SESSION['cust']['email'],
                isset($_SESSION['cust']['phone']) ? $_SESSION['cust']['phone'] : null,
                $_SESSION['cust']['mobile']
            ]);

            // Get new user ID
            $user_id = $pdo->lastInsertId();

            // Insert login info into accounts
            $stmt = $pdo->prepare("INSERT INTO accounts (user_id, username, password) VALUES (?, ?, ?)");
            $stmt->execute([
                $user_id,
                $_SESSION['cust']['username'],
                $_SESSION['cust']['password'] // plain text, as requested
            ]);

            echo "<p>Registration successful!</p>";
            echo "<p>Your Customer ID: <strong>$user_id</strong></p>";
            echo '<p><a href="login.php">Go to Login</a></p>';

            // Clear session data
            unset($_SESSION['cust']);

        } catch (PDOException $e) {
            echo "Registration failed: " . $e->getMessage();
        }

        displayFooter();
        exit;
    }
}

displayHeader("Customer Registration - Step 3");
?>

<main>
    <h2>Customer Registration - Step 3</h2>
    <p>Please confirm your information:</p>
    <form method="POST" action="confirm_customer.php">
        <?php if (isset($_SESSION['cust'])): ?>
            <?php foreach ($_SESSION['cust'] as $key => $value): ?>
                <?php if ($key !== 'password' && $key !== 'confirm_password'): ?>
                    <p><strong><?= ucfirst(str_replace('_', ' ', $key)) ?>:</strong> <?= htmlspecialchars($value) ?></p>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No registration data found. Please start over.</p>
            <a href="register_customer.php">Start Registration</a>
        <?php endif; ?>

        <?php if (isset($_SESSION['cust'])): ?>
            <input type="submit" name="confirm_registration" value="Confirm">
            <a href="./register_customer.php">Edit Information</a>
        <?php endif; ?>
    </form>
</main>

<?php
displayFooter();
?>