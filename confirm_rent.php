<?php
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';


session_start();
redirectIfNotLoggedIn();

$pdo = getPDOConnection();
displayHeader("Confirm Rent");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flat_id = (int)$_POST['flat_id'];
    $start = new DateTime($_POST['start_date']);
    $end = new DateTime($_POST['end_date']);
    $interval = $start->diff($end)->m + 1;

    $stmt = $pdo->prepare("SELECT price, owner_id FROM flats WHERE id = :id");
    $stmt->execute([':id' => $flat_id]);
    $flat = $stmt->fetch(PDO::FETCH_ASSOC);
    $total = $flat['price'] * $interval;

    $_SESSION['rental'] = [
        'flat_id' => $flat_id,
        'start' => $_POST['start_date'],
        'end' => $_POST['end_date'],
        'total' => $total,
        'owner_id' => $flat['owner_id']
    ];
}
?>

<main>
    <h2>Confirm Rent</h2>
    <p>Total rent: $<?= number_format($_SESSION['rental']['total'], 2) ?></p>
    <form method="POST" action="finalize_rent.php">
        <label class="required">Card Number: <input type="text" name="card_number" pattern="\d{9}" required></label>
        <label class="required">Expiry Date: <input type="month" name="expiry" required></label>
        <label class="required">Name on Card: <input type="text" name="card_name" required></label>
        <input type="submit" value="Confirm Rent">
    </form>
</main>

<?php
displayFooter();
?>