<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Access denied. User not logged in.");
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

$pdo = getPDOConnection();



// Handle approval
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['flat_id'])) {
    $flat_id = (int)$_POST['flat_id'];
    $action = $_POST['action'];

    try {
        if ($action === 'approve') {
            $stmt = $pdo->prepare("UPDATE flats SET approved = 1 WHERE id = ?");
            $stmt->execute([$flat_id]);

            // Generate reference number if approving
            $ref_number = 'FLT' . str_pad($flat_id, 3, '0', STR_PAD_LEFT);
            $stmt = $pdo->prepare("UPDATE flats SET ref_number = ? WHERE id = ?");
            $stmt->execute([$ref_number, $flat_id]);

            // Notify owner
            $stmt = $pdo->prepare("INSERT INTO messages (title, body, sender_id, receiver_id, related_flat_id) 
                                  SELECT 'Flat Approved', 'Your flat has been approved and is now visible to customers.', 
                                  ?, owner_id, ? FROM flats WHERE id = ?");
            $stmt->execute([$_SESSION['user_id'], $flat_id, $flat_id]);
        } else {
            // Reject flat
            $stmt = $pdo->prepare("DELETE FROM flats WHERE id = ?");
            $stmt->execute([$flat_id]);
        }
    } catch (PDOException $e) {
        die("Error processing approval: " . $e->getMessage());
    }
}

// Get unapproved flats
try {
    $stmt = $pdo->prepare("SELECT f.*, u.name as owner_name 
                          FROM flats f 
                          JOIN users u ON f.owner_id = u.id 
                          WHERE f.approved = 0");
    $stmt->execute();
    $flats = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching flats: " . $e->getMessage());
}

displayHeader("Approve Flats");
?>

    <main>
        <h2>Flats Pending Approval</h2>

        <?php if (empty($flats)): ?>
            <p>No flats pending approval.</p>
        <?php else: ?>
            <table class="approval-table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Address</th>
                    <th>Owner</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($flats as $flat): ?>
                    <tr>
                        <td><?= $flat['id'] ?></td>
                        <td><?= htmlspecialchars($flat['address']) ?></td>
                        <td><?= htmlspecialchars($flat['owner_name']) ?></td>
                        <td>$<?= number_format($flat['price'], 2) ?></td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="flat_id" value="<?= $flat['id'] ?>">
                                <input type="hidden" name="action" value="approve">
                                <button type="submit">Approve</button>
                            </form>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="flat_id" value="<?= $flat['id'] ?>">
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="reject">Reject</button>
                            </form>
                            <a href="flat_detail.php?id=<?= $flat['id'] ?>" target="_blank">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>

<?php
displayFooter();
?>