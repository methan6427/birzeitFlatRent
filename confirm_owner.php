<?php
// confirm_owner.php
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

session_start();

// Check if we have the basic owner data from step 1
if (!isset($_SESSION['owner'])) {
    displayHeader("Owner Registration - ERROR");
    echo "<main>";
    echo "<h2>Error: No Registration Data Found</h2>";
    echo "<p>Please start the registration process from the beginning.</p>";
    echo "<p><a href='register_owner.php'>Start Owner Registration</a></p>";
    echo "</main>";
    displayFooter();
    exit;
}

// Handle form submission from register_owner_account.php (step 2)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    // Validate passwords match
    if ($_POST['password'] !== $_POST['confirm_password']) {
        displayHeader("Owner Registration - ERROR");
        echo "<main>";
        echo "<h2>Error: Passwords don't match</h2>";
        echo "<p><a href='register_owner_account.php'>Go back and try again</a></p>";
        echo "</main>";
        displayFooter();
        exit;
    }

    // Store account credentials
    $_SESSION['owner']['username'] = $_POST['username'];
    $_SESSION['owner']['password'] = $_POST['password'];
    $_SESSION['owner']['confirm_password'] = $_POST['confirm_password'];
}

displayHeader("Owner Registration - Step 3");
$pdo = getPDOConnection();

// Check if form was submitted for final confirmation
if (isset($_POST['confirm_registration'])) {
    try {
        // Check we have all required data
        $required_fields = ['national_id', 'name', 'address', 'dob', 'email', 'mobile', 'username', 'password'];
        $missing_fields = [];

        foreach ($required_fields as $field) {
            if (!isset($_SESSION['owner'][$field]) || empty($_SESSION['owner'][$field])) {
                $missing_fields[] = $field;
            }
        }

        if (!empty($missing_fields)) {
            echo "<p style='color: red;'>Missing required fields: " . implode(', ', $missing_fields) . "</p>";
            echo "<p><a href='register_owner.php'>Start Over</a></p>";
            displayFooter();
            exit;
        }

        // Insert user info
        $stmt = $pdo->prepare("INSERT INTO users (national_id, name, address, dob, email, phone, mobile, role)
                               VALUES (?, ?, ?, ?, ?, ?, ?, 'owner')");
        $stmt->execute([
            $_SESSION['owner']['national_id'],
            $_SESSION['owner']['name'],
            $_SESSION['owner']['address'],
            $_SESSION['owner']['dob'],
            $_SESSION['owner']['email'],
            isset($_SESSION['owner']['phone']) ? $_SESSION['owner']['phone'] : null,
            $_SESSION['owner']['mobile']
        ]);

        // Get new user ID
        $user_id = $pdo->lastInsertId();

        // Insert login info into accounts
        $stmt = $pdo->prepare("INSERT INTO accounts (user_id, username, password) VALUES (?, ?, ?)");
        $stmt->execute([
            $user_id,
            $_SESSION['owner']['username'],
            $_SESSION['owner']['password'] // plain text, as requested
        ]);

        echo "<main>";
        echo "<h2>Registration Successful!</h2>";
        echo "<p>Your Owner ID: <strong>$user_id</strong></p>";
        echo '<p><a href="login.php">Go to Login</a></p>';
        echo "</main>";

        // Clear session data
        unset($_SESSION['owner']);
        displayFooter();
        exit;

    } catch (PDOException $e) {
        echo "<main>";
        echo "<h2>Registration Failed</h2>";
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        echo "<p><a href='register_owner.php'>Try Again</a></p>";
        echo "</main>";
        displayFooter();
        exit;
    }
} else {
    // Show confirmation form
    ?>
    <main>
        <h2>Owner Registration - Step 3</h2>
        <p>Please confirm your information:</p>

        <?php if (!isset($_SESSION['owner']['username'])): ?>
            <p style="color: red;">Missing account credentials. Please <a href="register_owner_account.php">go back</a> and complete step 2.</p>
        <?php else: ?>
            <form method="POST" action="confirm_owner.php">
                <?php foreach ($_SESSION['owner'] as $key => $value): ?>
                    <?php if ($key !== 'password' && $key !== 'confirm_password'): ?>
                        <p><strong><?= ucfirst(str_replace('_', ' ', $key)) ?>:</strong> <?= htmlspecialchars($value) ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
                <input type="submit" name="confirm_registration" value="Confirm">
                <a href="./register_owner.php">Edit Information</a>
            </form>
        <?php endif; ?>
    </main>
    <?php
}

displayFooter();
?>