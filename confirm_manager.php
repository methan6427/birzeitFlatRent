<?php
// confirm_manager.php
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

session_start();

// Debug: Check what we have
if (!isset($_SESSION['manager'])) {
    displayHeader("Manager Registration - ERROR");
    echo "<main>";
    echo "<h2>Error: No Registration Data Found</h2>";
    echo "<p>Please start the registration process from the beginning.</p>";
    echo "<p><a href='register_manager.php'>Start Manager Registration</a></p>";
    echo "</main>";
    displayFooter();
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Store account info from step 2
    if (isset($_POST['username'])) {
        $_SESSION['manager']['username'] = $_POST['username'];
        $_SESSION['manager']['password'] = $_POST['password'];
        $_SESSION['manager']['confirm_password'] = $_POST['confirm_password'];
    }

    // Handle final confirmation
    if (isset($_POST['confirm_registration'])) {
        // Check if we have all required data
        $required_fields = ['national_id', 'name', 'address', 'dob', 'email', 'mobile', 'username', 'password'];
        $missing_fields = [];

        foreach ($required_fields as $field) {
            if (!isset($_SESSION['manager'][$field]) || empty($_SESSION['manager'][$field])) {
                $missing_fields[] = $field;
            }
        }

        if (!empty($missing_fields)) {
            echo "<p style='color: red;'>Missing required fields: " . implode(', ', $missing_fields) . "</p>";
            echo "<p><a href='register_manager.php'>Start Over</a></p>";
            displayFooter();
            exit;
        }

        $pdo = getPDOConnection();
        try {
            // Insert user info
            $stmt = $pdo->prepare("INSERT INTO users (national_id, name, address, dob, email, phone, mobile, role)
                                   VALUES (?, ?, ?, ?, ?, ?, ?, 'manager')");
            $stmt->execute([
                $_SESSION['manager']['national_id'],
                $_SESSION['manager']['name'],
                $_SESSION['manager']['address'],
                $_SESSION['manager']['dob'],
                $_SESSION['manager']['email'],
                isset($_SESSION['manager']['phone']) ? $_SESSION['manager']['phone'] : null,
                $_SESSION['manager']['mobile']
            ]);

            // Get new user ID
            $user_id = $pdo->lastInsertId();

            // Insert login info into accounts
            $stmt = $pdo->prepare("INSERT INTO accounts (user_id, username, password) VALUES (?, ?, ?)");
            $stmt->execute([
                $user_id,
                $_SESSION['manager']['username'],
                password_hash($_SESSION['manager']['password'], PASSWORD_DEFAULT)
            ]);

            displayHeader("Manager Registration - SUCCESS");
            echo "<main>";
            echo "<h2>Registration Successful!</h2>";
            echo "<p>Your Manager ID: <strong>$user_id</strong></p>";
            echo '<p><a href="login.php">Go to Login</a></p>';
            echo "</main>";

            // Clear session data
            unset($_SESSION['manager']);
            displayFooter();
            exit;

        } catch (PDOException $e) {
            echo "<p style='color: red;'>Registration failed: " . $e->getMessage() . "</p>";
        }
    }
}

displayHeader("Manager Registration - Step 3");
?>

    <main>
        <h2>Manager Registration - Step 3</h2>
        <p>Please confirm your information:</p>

        <!-- Debug: Show session data -->
        <details>
            <summary>Debug: Session Data</summary>
            <pre><?php print_r(isset($_SESSION['manager']) ? $_SESSION['manager'] : 'No manager data'); ?></pre>
        </details>

        <form method="POST" action="confirm_manager.php">
            <?php if (isset($_SESSION['manager'])): ?>
                <?php foreach ($_SESSION['manager'] as $key => $value): ?>
                    <?php if ($key !== 'password' && $key !== 'confirm_password'): ?>
                        <p><strong><?= ucfirst(str_replace('_', ' ', $key)) ?>:</strong> <?= htmlspecialchars($value) ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>

                <input type="submit" name="confirm_registration" value="Confirm">
                <a href="./register_manager.php">Edit Information</a>
            <?php else: ?>
                <p style="color: red;">No registration data found. Please start over.</p>
                <a href="register_manager.php">Start Registration</a>
            <?php endif; ?>
        </form>
    </main>

<?php
displayFooter();
?>