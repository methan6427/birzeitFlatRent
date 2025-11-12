<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';


$pdo = getPDOConnection();



$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT r.*, f.ref_number, f.address, f.city, f.price, u.name as owner_name
                          FROM rentals r
                          JOIN flats f ON r.flat_id = f.id
                          JOIN users u ON f.owner_id = u.id
                          WHERE r.customer_id = ?
                          ORDER BY r.start_date DESC");
    $stmt->execute([$user_id]);
    $rentals = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching rentals: " . $e->getMessage());
}

displayHeader("My Rentals");
?>

    <main>
        <h2>My Rented Flats</h2>

        <?php if (empty($rentals)): ?>
            <p>You haven't rented any flats yet.</p>
        <?php else: ?>
            <table class="rentals-table">
                <thead>
                <tr>
                    <th>Flat</th>
                    <th>Location</th>
                    <th>Owner</th>
                    <th>Period</th>
                    <th>Price</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rentals as $rental): ?>
                    <tr>
                        <td><?= htmlspecialchars($rental['ref_number']) ?></td>
                        <td><?= htmlspecialchars($rental['city']) ?></td>
                        <td><?= htmlspecialchars($rental['owner_name']) ?></td>
                        <td>
                            <?= date('M j, Y', strtotime($rental['start_date'])) ?> -
                            <?= date('M j, Y', strtotime($rental['end_date'])) ?>
                        </td>
                        <td>$<?= number_format($rental['price'], 2) ?>/month</td>
                        <td><?= ucfirst($rental['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>

<?php
displayFooter();
?>