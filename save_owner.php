<?php
// save_owner.php
session_start();
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';
$pdo = getPDOConnection();
displayHeader("save owner");
if (!isset($_SESSION['owner'])) {
    die("No owner data in session.");
}

$owner = $_SESSION['owner'];

try {
    $pdo->beginTransaction();

    // Insert into users
    $stmt = $pdo->prepare("
        INSERT INTO users (national_id, name, address, city, dob, email, phone, mobile, role, 
                           bank_name, bank_branch, account_number)
        VALUES (:nid, :name, :address, :city, :dob, :email, :phone, :mobile, 'owner',
                :bank, :branch, :account)
    ");
    $stmt->execute([
        ':nid'     => $owner['national_id'],
        ':name'    => $owner['name'],
        ':address' => $owner['address'],
        ':city'    => isset($owner['city']) ? $owner['city'] : 'Unknown', // optional, based on your form
        ':dob'     => $owner['dob'],
        ':email'   => $owner['email'],
        ':phone'   => $owner['phone'],
        ':mobile'  => $owner['mobile'],
        ':bank'    => $owner['bank'],
        ':branch'  => $owner['branch'],
        ':account' => $owner['account_number']
    ]);

    $user_id = $pdo->lastInsertId();

    // Optionally hash password
    $hashed = password_hash($owner['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO accounts (user_id, username, password) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $owner['username'], $hashed]);

    $pdo->commit();

    echo "<main><h2>Owner Registration Complete</h2><p>Thank you, {$owner['name']}. Your account is created.</p></main>";
    unset($_SESSION['owner']);

} catch (Exception $e) {
    $pdo->rollBack();
    echo "<main><h2>Error</h2><p>Registration failed: " . htmlspecialchars($e->getMessage()) . "</p></main>";
}
?>
