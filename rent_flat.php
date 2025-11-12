<?php
session_start();
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';
if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$customer_id = $_SESSION['user_id'];
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';


redirectIfNotLoggedIn();

$pdo = getPDOConnection();
displayHeader("Rent Flat");

$flat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT f.*, u.name AS owner_name FROM flats f JOIN users u ON f.owner_id = u.id WHERE f.id = :id");
$stmt->execute([':id' => $flat_id]);
$flat = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$flat) {
    header("Location: search.php");
    exit();
}
?>

<main>
    <h2>Rent Flat</h2>
    <form method="POST" action="confirm_rent.php">
        <input type="hidden" name="flat_id" value="<?= $flat_id ?>">
        <p><strong>Flat #:</strong> <?= $flat['ref_number'] ?></p>
        <p><strong>Location:</strong> <?= $flat['city'] ?>, <?= $flat['address'] ?></p>
        <p><strong>Owner:</strong> <?= $flat['owner_name'] ?></p>

        <label class="required">Start Date: <input type="date" name="start_date" required></label>
        <label class="required">End Date: <input type="date" name="end_date" required></label>

        <input type="submit" value="Continue to Payment">
    </form>
</main>

<?php
displayFooter();
?>