<?php
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

session_start();
$pdo = getPDOConnection();
displayHeader("Login");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        try {
            $stmt = $pdo->prepare("SELECT * FROM accounts WHERE username = :username");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            // Sign-ups store a password_hash(); the seeded demo accounts in mainDB.sql
            // are plain text, so accept those once and upgrade them to a hash.
            $valid = false;
            if ($user) {
                if (password_verify($password, $user['password'])) {
                    $valid = true;
                } elseif (hash_equals((string) $user['password'], (string) $password)) {
                    $valid = true;
                    $upgrade = $pdo->prepare("UPDATE accounts SET password = :hash WHERE username = :username");
                    $upgrade->execute(['hash' => password_hash($password, PASSWORD_DEFAULT), 'username' => $username]);
                }
            }

            if ($valid) {
                // Fetch additional user info (id, role, etc.)
                $stmt2 = $pdo->prepare("SELECT id, role FROM users WHERE email = :email");
                $stmt2->execute(['email' => $username]);
                $user_data = $stmt2->fetch();

                if ($user_data) {
                    $_SESSION['username'] = $username;
                    $_SESSION['user_id'] = $user_data['id'];
                    $_SESSION['role'] = $user_data['role'];
                    header("Location: dashboard.php");
                    exit();
                } else {
                    echo "User record not found.";
                }
            } else {
                $error = "Wrong email or password.";
            }

        } catch (PDOException $e) {
            error_log('Login failed: ' . $e->getMessage());
            $error = "Something went wrong. Please try again.";
        }
    } else {
        echo "Both fields are required.";
    }
}

?>

<main>
    <h2>Login</h2>
    <?php if (isset($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="username">Email:</label>
        <input type="email" name="username" required>

        <label for="password">Password:</label>
        <input type="password" name="password" required>

        <input type="submit" value="Login" >
    </form>

    <p>Don't have an account? <a href="index.php">Register here</a></p>
</main>

<?php
displayFooter();
?>