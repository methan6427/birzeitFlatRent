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
            $stmt = $pdo->prepare("SELECT * FROM accounts WHERE username = :username AND password = :password");
            $stmt->execute(['username' => $username, 'password' => $password]);
            $user = $stmt->fetch();

            if ($user) {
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
            }

        } catch (PDOException $e) {
            echo "Database error: " . $e->getMessage();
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