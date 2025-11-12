<?php
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

session_start();
redirectIfNotLoggedIn();

$pdo = getPDOConnection();
displayHeader("Request Preview");

$flat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM appointments WHERE flat_id = :id AND date >= NOW()");
$stmt->execute([':id' => $flat_id]);
$slots = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['slot'];
    $pdo->prepare("INSERT INTO appointments (flat_id, customer_id, date) VALUES (?, ?, ?)")
        ->execute([$flat_id, $_SESSION['user_id'], $date]);
    echo "<p>Appointment request sent. Awaiting confirmation.</p>";
}
?>

<main>
    <h2>Request Preview</h2>
    <form method="POST">
        <table>
            <thead>
                <tr><th>Slot</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($slots as $s): ?>
                <tr>
                    <td><?= $s['date'] ?></td>
                    <td>
                        <?php if ($s['confirmed']): ?>
                            <button disabled>Booked</button>
                        <?php else: ?>
                            <button name="slot" value="<?= $s['date'] ?>">Book</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </form>
</main>

<?php
displayFooter();
?>