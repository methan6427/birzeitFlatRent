<?php
session_start();
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

redirectIfNotLoggedIn();
$pdo = getPDOConnection();
displayHeader("Message Details");

// Get the message ID from the URL
$messageId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch the message details and mark it as read
$stmt = $pdo->prepare("
    SELECT m.*, u.name AS sender_name, r.title AS related_flat_title
    FROM messages m
    LEFT JOIN users u ON m.sender_id = u.id
    LEFT JOIN flats r ON m.related_flat_id = r.id
    WHERE m.id = :messageId
");
$stmt->execute([':messageId' => $messageId]);
$message = $stmt->fetch(PDO::FETCH_ASSOC);

// If the message does not exist, show an error
if (!$message) {
    echo "<main><h2>Message Not Found</h2><p>The requested message does not exist or has been deleted.</p></main>";
    displayFooter();
    exit();
}

// Mark the message as read
$updateStmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = :messageId");
$updateStmt->execute([':messageId' => $messageId]);

?>

<main>
    <h2>Message Details</h2>
    <p><strong>From:</strong> <?= htmlspecialchars($message['sender_name']) ?></p>
    <p><strong>Title:</strong> <?= htmlspecialchars($message['title']) ?></p>
    <p><strong>Body:</strong> <?= nl2br(htmlspecialchars($message['body'])) ?></p>
    <p><strong>Received On:</strong> <?= date('M j, Y g:i A', strtotime($message['created_at'])) ?></p>
    <?php if (!empty($message['related_flat_title'])): ?>
        <p><strong>Related Flat:</strong> <?= htmlspecialchars($message['related_flat_title']) ?></p>
    <?php endif; ?>
    <a href="view_messages.php" class="btn">Back to Messages</a>
</main>

<?php
displayFooter();
?>
