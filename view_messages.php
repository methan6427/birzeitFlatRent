<?php
session_start();
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

redirectIfNotLoggedIn();
$pdo = getPDOConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role']; // Retrieve the role of the logged-in user

// Fetch messages for the logged-in user
$stmt = $pdo->prepare("
    SELECT m.id, m.title, m.body, m.is_read, m.created_at, u.name AS sender_name
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.receiver_id = :user_id
    OR (
        :user_role IN ('customer', 'owner', 'manager')
        AND m.receiver_role = :user_role
    )
    ORDER BY m.created_at DESC
");
$stmt->execute([
    ':user_id' => $user_id,
    ':user_role' => $user_role
]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

displayHeader("Messages");
?>

<main>
    <h2>My Messages</h2>
    <?php if (empty($messages)): ?>
        <p>You have no messages.</p>
    <?php else: ?>
        <table class="messages-table">
            <thead>
            <tr>
                <th>From</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($messages as $message): ?>
                <tr class="<?= $message['is_read'] ? 'read' : 'unread' ?>">
                    <td><?= htmlspecialchars($message['sender_name']) ?></td>
                    <td>
                        <a href="message_detail.php?id=<?= $message['id'] ?>">
                            <?= htmlspecialchars($message['title']) ?>
                        </a>
                    </td>
                    <td><?= date('M j, Y g:i A', strtotime($message['created_at'])) ?></td>
                    <td><?= $message['is_read'] ? 'Read' : 'Unread' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php
displayFooter();
?>
