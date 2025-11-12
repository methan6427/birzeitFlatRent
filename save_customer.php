<?php
// save_customer.php
session_start();
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';
$pdo = getPDOConnection();
displayHeader("save customer");
if (!isset($_SESSION['cust'])) {
    die("No customer data in session.");
}

$cust = $_SESSION['cust'];

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO users (national_id, name, address, city, dob, email, phone, mobile, role)
        VALUES (:nid, :name, :address, :city, :dob, :email, :phone, :mobile, 'customer')");

    $stmt->execute([
        ':nid'     => $cust['national_id'],
        ':name'    => $cust['name'],
        ':address' => $cust['address'],
        ':city'    => isset($cust['city']) ? $cust['city'] : 'Unknown',
        ':dob'     => $cust['dob'],
        ':email'   => $cust['email'],
        ':phone'   => $cust['phone'],
        ':mobile'  => $cust['mobile']
    ]);

    $user_id = $pdo->lastInsertId();
    $hashed = password_hash($cust['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO accounts (user_id, username, password) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $cust['username'], $hashed]);

    $pdo->commit();

    echo "<main><h2>Customer Registration Complete</h2><p>Thank you, {$cust['name']}. Your account is created.</p></main>";
    unset($_SESSION['cust']);

} catch (Exception $e) {
    $pdo->rollBack();
    echo "<main><h2>Error</h2><p>" . htmlspecialchars($e->getMessage()) . "</p></main>";
}
