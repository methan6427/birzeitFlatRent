<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

$pdo = getPDOConnection();



try {
    $stmt = $pdo->prepare("SELECT r.*, f.ref_number, f.address, f.city, 
                          c.name as customer_name, o.name as owner_name
                          FROM rentals r
                          JOIN flats f ON r.flat_id = f.id
                          JOIN users c ON r.customer_id = c.id
                          JOIN users o ON f.owner_id = o.id
                          ORDER BY r.start_date DESC");
    $stmt->execute();
    $rentals = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching rentals: " . $e->getMessage());
}

displayHeader("All Rentals");
?>

    <main>
        <h2>All Rental Transactions</h2>

        <?php if (empty($rentals)): ?>
            <p>No rental transactions found.</p>
        <?php else: ?>
            <table class="rentals-table">
                <thead>
                <tr>
                    <th>Flat</th>
                    <th>Customer</th>
                    <th>Owner</th>
                    <th>Period</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rentals as $rental): ?>
                    <tr>
                        <td><?= htmlspecialchars($rental['ref_number']) ?></td>
                        <td><?= htmlspecialchars($rental['customer_name']) ?></td>
                        <td><?= htmlspecialchars($rental['owner_name']) ?></td>
                        <td>
                            <?= date('M j, Y', strtotime($rental['start_date'])) ?> -
                            <?= date('M j, Y', strtotime($rental['end_date'])) ?>
                        </td>
                        <td>$<?= number_format($rental['total_price'], 2) ?></td>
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