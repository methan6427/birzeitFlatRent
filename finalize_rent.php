<?php
// finalize_rent.php
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';
session_start();
require_once 'includes/database.inc.php';
include('includes/header.php');
$pdo = getPDOConnection();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['rental'])) {
    echo "<main><h2>Error</h2><p>Rental session not found.</p></main>";
    exit();
}

$rental = $_SESSION['rental'];

try {
    $stmt = $pdo->prepare("INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price, payment_status, card_number, card_name, card_expiry, status)
        VALUES (:flat_id, :customer_id, :start_date, :end_date, :total_price, 'paid', :card_number, :card_name, :card_expiry, 'confirmed')");
    $stmt->execute([
        ':flat_id'      => $rental['flat_id'],
        ':customer_id'  => $_SESSION['user_id'],
        ':start_date'   => $rental['start'],
        ':end_date'     => $rental['end'],
        ':total_price'  => $rental['total'],
        ':card_number'  => '************' . substr($_POST['card_number'], -4),
        ':card_name'    => $_POST['card_name'],
        ':card_expiry'  => $_POST['expiry']
    ]);
    unset($_SESSION['rental']);
    echo "<main><h2>Success</h2><p>Thank you for your payment. Your rental is confirmed.</p></main>";
} catch (PDOException $e) {
    echo "<main><h2>Error</h2><p>" . $e->getMessage() . "</p></main>";
}

include('includes/footer.php');
