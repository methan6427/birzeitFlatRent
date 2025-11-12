<?php
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';
$pdo=getPDOConnection();
session_start();
displayHeader("Dashboard");
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}


$username = $_SESSION['username'];
$role = '';

// Get user role
try {
    $stmt = $pdo->prepare("SELECT u.name, u.role FROM users u
                           JOIN accounts a ON u.id = a.user_id
                           WHERE a.username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        $name = $user['name'];
        $role = $user['role'];
    } else {
        echo "User not found.";
        exit();
    }
} catch (PDOException $e) {
    echo "Error fetching user: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - <?php echo ucfirst($role); ?></title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 20px; }
        .card {
            background: white;
            border: 1px solid #ccc;
            padding: 15px;
            max-width: 600px;
            margin: 20px auto;
            border-radius: 8px;
        }
    </style>
</head>
<body>
<div class="card">
    <h2>Welcome, <?php echo htmlspecialchars($name); ?>!</h2>
    <p>Your role is: <strong><?php echo htmlspecialchars($role); ?></strong></p>

    <?php if ($role === 'manager'): ?>
        <ul>
            <li><a href="approve_flats.php">Approve Flats</a></li>
            <li><a href="view_all_rentals.php">View All Rentals</a></li>
        </ul>
    <?php elseif ($role === 'owner'): ?>
        <ul>
            <li><a href="offer_flat.php">Offer a Flat</a></li>
            <li><a href="./view_messages.php">View Messages</a></li>
        </ul>
    <?php elseif ($role === 'customer'): ?>
        <ul>
            <li><a href="search.php">Search Flats</a></li>
            <li><a href="view_rented_flats.php">My Rentals</a></li>
        </ul>
    <?php endif; ?>

    <p><a href="logout.php">Logout</a></p>
</div>
</body>
</html>
<?php
displayFooter();
?>